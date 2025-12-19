<?php
require_once '../../config/config.php';
require_once '../../includes/classes/Database.php';
require_once '../../includes/classes/Booking.php';

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();
$bookingObj = new Booking($db);
$user_id = $_SESSION['user_id'];

// Get Stats & Recent Bookings
$stats = $bookingObj->getStats($user_id);
$recent_bookings = $bookingObj->getRecent($user_id);

require_once 'layout/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Dashboard Overview</h1>
</div>

<div class="grid-3">
    <div class="stat-card">
        <div class="stat-label">Total Bookings</div>
        <div class="stat-value"><?php echo $stats['total_bookings']; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Today's Appointments</div>
        <div class="stat-value"><?php echo $stats['today_bookings']; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value">$<?php echo number_format($stats['revenue'], 2); ?></div>
    </div>
</div>

<!-- Analytics Chart -->
<div class="card" style="margin-top: 2rem;">
    <div class="card-header">
        <h3 class="card-title">Booking Analytics (Last 7 Days)</h3>
    </div>
    <div style="height: 300px;">
        <canvas id="bookingChart"></canvas>
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <div class="card-header">
        <h3 class="card-title">Recent Bookings</h3>
    </div>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($recent_bookings)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-muted);">No bookings found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($recent_bookings as $booking): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 500;"><?php echo htmlspecialchars($booking['customer_name']); ?></div>
                        </td>
                        <td><?php echo htmlspecialchars($booking['service_name']); ?></td>
                        <td>
                            <?php echo date('M d', strtotime($booking['booking_date'])); ?> 
                            <span style="color: var(--text-muted); font-size: 0.85em;">
                                <?php echo date('g:i A', strtotime($booking['start_time'])); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo $booking['status'] == 'confirmed' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
// Get Chart Data
$daily_stats = $bookingObj->getDailyStats($user_id);
$chart_labels = json_encode(array_column($daily_stats, 'date'));
$chart_data = json_encode(array_column($daily_stats, 'count'));

require_once 'layout/footer.php'; 
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo $chart_labels; ?>,
            datasets: [{
                label: 'Bookings',
                data: <?php echo $chart_data; ?>,
                borderColor: '#4F46E5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>
