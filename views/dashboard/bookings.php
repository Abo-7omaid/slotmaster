<?php
require_once '../../config/config.php';
require_once '../../includes/classes/Database.php';
require_once '../../includes/classes/Booking.php';

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();
$bookingObj = new Booking($db); // Initialize Booking Object
$user_id = $_SESSION['user_id'];

// Handle Status Update
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id']) && isset($_POST['status'])) {
    $result = $bookingObj->updateStatus($_POST['booking_id'], $_POST['status'], $user_id);
    if ($result['status']) {
        $message = $result['message'];
    }
}

// Fetch Bookings
// We need to join with services to get service name
$query = "SELECT b.*, s.name as service_name 
          FROM bookings b 
          JOIN services s ON b.service_id = s.id 
          WHERE b.business_id = :uid 
          ORDER BY b.booking_date DESC, b.start_time ASC";
$stmt = $db->prepare($query);
$stmt->bindParam(':uid', $user_id);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'layout/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Bookings</h1>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Appointments</h3>
    </div>
    
    <?php if(isset($message) && $message): ?>
        <div class="alert alert-success" style="margin: 1rem;"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($bookings)): ?>
                    <tr><td colspan="6" style="text-align: center;">No bookings found.</td></tr>
                <?php else: ?>
                    <?php foreach($bookings as $booking): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                        <td>
                            <?php 
                                echo date('g:i A', strtotime($booking['start_time'])) . ' - ' . 
                                     date('g:i A', strtotime($booking['end_time'])); 
                            ?>
                        </td>
                        <td>
                            <div style="font-weight: 500;"><?php echo htmlspecialchars($booking['customer_name']); ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($booking['customer_phone']); ?></div>
                        </td>
                        <td><?php echo htmlspecialchars($booking['service_name']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $booking['status'] == 'confirmed' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <?php if($booking['status'] !== 'completed' && $booking['status'] !== 'cancelled'): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn" style="background: #10B981; color: white; padding: 0.25rem 0.5rem; font-size: 0.75rem;" title="Mark as Completed">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn" style="background: #EF4444; color: white; padding: 0.25rem 0.5rem; font-size: 0.75rem;" title="Cancel" onclick="return confirm('Cancel this booking?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 0.8rem;">No actions</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
