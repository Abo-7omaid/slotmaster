<?php
require_once 'config/config.php';
require_once 'includes/classes/Database.php';
require_once 'includes/classes/Business.php';
require_once 'includes/classes/Service.php';
require_once 'includes/classes/Booking.php';

$database = new Database();
$db = $database->connect();
$businessObj = new Business($db);
$serviceObj = new Service($db);
$bookingObj = new Booking($db);

$slug = $_GET['shop'] ?? '';
if (empty($slug)) {
    die("المتجر غير موجود.");
}

// Get Shop Details by Slug
$query = "SELECT * FROM business_profiles WHERE slug = :slug LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bindParam(':slug', $slug);
$stmt->execute();
$shop = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$shop) {
    die("المتجر غير موجود.");
}

$services = $serviceObj->getAll($shop['user_id']);

// Handle AJAX Request for Slots
if (isset($_GET['action']) && $_GET['action'] == 'get_slots') {
    header('Content-Type: application/json');
    $date = $_GET['date'];
    $service_id = $_GET['service_id'];
    
    // Get service duration
    $query = "SELECT duration_minutes FROM services WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $service_id);
    $stmt->execute();
    $srv = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $slots = $bookingObj->getAvailableSlots($shop['user_id'], $date, $srv['duration_minutes']);
    echo json_encode($slots);
    exit;
}

// Handle Booking Submission
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Calculate end time based on service duration
    $service_id = $_POST['service_id'];
    $start_time = $_POST['time_slot'];
    
    $query = "SELECT duration_minutes FROM services WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $service_id);
    $stmt->execute();
    $srv = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $end_time = date('H:i:s', strtotime($start_time) + ($srv['duration_minutes'] * 60));

    $data = [
        'service_id' => $service_id,
        'business_id' => $shop['user_id'],
        'customer_name' => $_POST['name'],
        'customer_email' => $_POST['email'],
        'customer_phone' => $_POST['phone'],
        'date' => $_POST['date'],
        'start_time' => $start_time,
        'end_time' => $end_time
    ];

    $result = $bookingObj->create($data);
    if ($result['status']) {
        $success = "تم تأكيد الحجز! يرجى التحقق من بريدك الإلكتروني.";
    } else {
        $error = "حدث خطأ ما.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجز موعد مع <?php echo htmlspecialchars($shop['business_name']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Cairo Font for Arabic -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            background: #F3F4F6; 
            font-family: 'Cairo', sans-serif !important;
        }
/* Booking Page Redesign */
.booking-body {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.booking-container {
    width: 100%;
    max-width: 900px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    min-height: 600px;
}

.booking-header {
    background: var(--primary);
    color: white;
    padding: 3rem 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.booking-header::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
}

.booking-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
    position: relative;
}

.booking-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    position: relative;
}

.booking-content {
    padding: 3rem;
    flex: 1;
}

.step-indicator {
    display: flex;
    justify-content: center;
    margin-bottom: 3rem;
}

.step-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #e2e8f0;
    margin: 0 8px;
    transition: all 0.3s ease;
}

.step-dot.active {
    background: var(--primary);
    transform: scale(1.2);
}

.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 1.5rem;
    text-align: center;
}

/* Modern Service Cards */
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.service-card {
    background: white;
    border: 2px solid #f1f5f9;
    border-radius: 16px;
    padding: 1.5rem;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.service-card:hover {
    border-color: var(--primary);
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(79, 70, 229, 0.1);
}

.service-card.selected {
    border-color: var(--primary);
    background: #eef2ff;
}

.service-card.selected::after {
    content: '✓';
    position: absolute;
    top: 1rem;
    left: 1rem; /* RTL Change */
    right: auto; /* RTL Change */
    background: var(--primary);
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: bold;
}

.service-name {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 0.5rem;
}

.service-meta {
    display: flex;
    align-items: center;
    color: var(--text-muted);
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.service-meta i {
    margin-left: 6px; /* RTL Change */
    margin-right: 0; /* RTL Change */
    color: var(--primary);
}

.service-price {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--primary);
}

/* Calendar & Slots */
.calendar-wrapper {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 16px;
    margin-bottom: 2rem;
}

.slots-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 1rem;
}

.time-slot {
    background: white;
    border: 1px solid #e2e8f0;
    padding: 0.75rem;
    border-radius: 12px;
    text-align: center;
    font-weight: 600;
    color: var(--text-main);
    cursor: pointer;
    transition: all 0.2s;
}

.time-slot:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.time-slot.selected {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

/* Form Inputs Redesign */
.modern-input {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s;
    background: #f8fafc;
    margin-bottom: 1rem;
}

.modern-input:focus {
    border-color: var(--primary);
    background: white;
    outline: none;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
}

.btn-lg {
    padding: 1rem 2rem;
    font-size: 1.1rem;
    border-radius: 12px;
    width: 100%;
    margin-top: 1rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

@media (max-width: 768px) {
    .booking-body {
        padding: 1rem;
        align-items: flex-start;
    }
    
    .booking-container {
        min-height: auto;
        border-radius: 16px;
    }

    .booking-header {
        padding: 2rem 1.5rem;
    }

    .booking-title {
        font-size: 1.75rem;
    }

    .booking-content {
        padding: 1.5rem;
    }

    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .step-indicator {
        margin-bottom: 2rem;
    }
}
    </style>
</head>
<body class="booking-body">
    <div class="booking-container">
        <div class="booking-header">
            <h1 class="booking-title"><?php echo htmlspecialchars($shop['business_name']); ?></h1>
            <p class="booking-subtitle"><?php echo htmlspecialchars($shop['description']); ?></p>
        </div>

        <div class="booking-content">
            <?php if($success): ?>
                <div style="text-align: center; padding: 2rem;">
                    <div style="font-size: 4rem; color: var(--secondary); margin-bottom: 1rem;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 style="margin-bottom: 1rem; font-size: 2rem;">تم تأكيد الحجز!</h2>
                    <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 2rem;">
                        لقد قمنا بإرسال بريد إلكتروني للتأكيد إلى <b><?php echo htmlspecialchars($_POST['email']); ?></b>.
                    </p>
                    <a href="?shop=<?php echo $slug; ?>" class="btn btn-primary btn-lg" style="max-width: 300px;">حجز موعد آخر</a>
                </div>
            <?php else: ?>

            <form method="POST" id="bookingForm">
                <input type="hidden" name="service_id" id="service_id" required>
                <input type="hidden" name="date" id="date_input" required>
                <input type="hidden" name="time_slot" id="time_slot" required>

                <!-- Step Indicators -->
                <div class="step-indicator">
                    <div class="step-dot active" id="dot1"></div>
                    <div class="step-dot" id="dot2"></div>
                    <div class="step-dot" id="dot3"></div>
                </div>

                <!-- Step 1: Select Service -->
                <div id="step1" class="step-section">
                    <h3 class="section-title">اختر الخدمة</h3>
                    
                    <?php if(empty($services)): ?>
                        <div style="text-align: center; padding: 3rem; background: #f8fafc; border-radius: 16px;">
                            <i class="fas fa-box-open" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                            <p style="color: var(--text-muted);">لا توجد خدمات متاحة حالياً.</p>
                        </div>
                    <?php else: ?>
                        <div class="services-grid">
                            <?php foreach($services as $service): ?>
                            <div class="service-card" onclick="selectService(this, <?php echo $service['id']; ?>)">
                                <div class="service-name"><?php echo htmlspecialchars($service['name']); ?></div>
                                <div class="service-meta">
                                    <i class="far fa-clock"></i> <?php echo $service['duration_minutes']; ?> دقيقة
                                </div>
                                <div class="service-price">$<?php echo $service['price']; ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Step 2: Select Date & Time -->
                <div id="step2" class="step-section" style="display: none; animation: fadeIn 0.5s;">
                    <h3 class="section-title">اختر التاريخ والوقت</h3>
                    
                    <div class="calendar-wrapper">
                        <input type="text" id="calendar" class="modern-input" placeholder="اختر التاريخ" style="text-align: center; cursor: pointer;">
                    </div>
                    
                    <div id="slotsContainer" style="display: none;">
                        <div class="slots-grid" id="slotsGrid"></div>
                    </div>
                    
                    <button type="button" class="btn" onclick="showStep(1)" style="margin-top: 2rem; color: var(--text-muted);">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </button>
                </div>

                <!-- Step 3: Your Details -->
                <div id="step3" class="step-section" style="display: none; animation: fadeIn 0.5s;">
                    <h3 class="section-title">بياناتك الشخصية</h3>
                    
                    <div style="max-width: 500px; margin: 0 auto;">
                        <div class="form-group">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text" name="name" class="modern-input" placeholder="الاسم" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="modern-input" placeholder="name@example.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="tel" name="phone" class="modern-input" placeholder="05xxxxxxxx" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">تأكيد الحجز</button>
                        
                        <button type="button" class="btn" onclick="showStep(2)" style="width: 100%; margin-top: 1rem; color: var(--text-muted); background: none;">
                            إلغاء
                        </button>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        let selectedService = null;
        let selectedDate = null;

        function showStep(step) {
            document.querySelectorAll('.step-section').forEach(el => el.style.display = 'none');
            document.getElementById('step' + step).style.display = 'block';
            
            // Update dots
            document.querySelectorAll('.step-dot').forEach(d => d.classList.remove('active'));
            for(let i=1; i<=step; i++) {
                document.getElementById('dot' + i).classList.add('active');
            }
        }

        function selectService(el, id) {
            document.querySelectorAll('.service-card').forEach(c => c.classList.remove('selected'));
            el.classList.add('selected');
            
            selectedService = id;
            document.getElementById('service_id').value = id;
            
            showStep(2);
            if(selectedDate) fetchSlots();
        }

        const fp = flatpickr("#calendar", {
            minDate: "today",
            dateFormat: "Y-m-d",
            inline: true, // Show calendar inline
            onChange: function(selectedDates, dateStr, instance) {
                selectedDate = dateStr;
                document.getElementById('date_input').value = dateStr;
                fetchSlots();
            }
        });

        function fetchSlots() {
            if(!selectedService || !selectedDate) return;

            const grid = document.getElementById('slotsGrid');
            grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center;"><i class="fas fa-spinner fa-spin"></i> جاري تحميل المواعيد...</div>';
            document.getElementById('slotsContainer').style.display = 'block';

            fetch(`?shop=<?php echo $slug; ?>&action=get_slots&date=${selectedDate}&service_id=${selectedService}`)
                .then(response => response.json())
                .then(slots => {
                    grid.innerHTML = '';
                    if(slots.length === 0) {
                        grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">لا توجد مواعيد متاحة في هذا التاريخ.</div>';
                        return;
                    }

                    slots.forEach(time => {
                        const div = document.createElement('div');
                        div.className = 'time-slot';
                        div.textContent = time;
                        div.onclick = () => selectSlot(div, time);
                        grid.appendChild(div);
                    });
                });
        }

        function selectSlot(el, time) {
            document.querySelectorAll('.time-slot').forEach(c => c.classList.remove('selected'));
            el.classList.add('selected');
            document.getElementById('time_slot').value = time;
            showStep(3);
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .flatpickr-calendar {
            margin: 0 auto;
            box-shadow: none;
            background: transparent;
        }
    </style>
</body>
</html>
