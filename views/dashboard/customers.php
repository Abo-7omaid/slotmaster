<?php
require_once '../../config/config.php';
require_once '../../includes/classes/Database.php';
require_once '../../includes/classes/Booking.php';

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

$customers = $bookingObj->getCustomers($user_id);

require_once 'layout/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Customers</h1>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Customer List</h3>
    </div>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Contact Info</th>
                    <th>Total Bookings</th>
                    <th>Last Seen</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($customers)): ?>
                    <tr><td colspan="5" style="text-align: center;">No customers yet.</td></tr>
                <?php else: ?>
                    <?php foreach($customers as $customer): ?>
                    <tr>
                        <td style="font-weight: 500;">
                            <div style="display: flex; align-items: center;">
                                <div style="width: 32px; height: 32px; background: #EEF2FF; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: bold;">
                                    <?php echo strtoupper(substr($customer['customer_name'], 0, 1)); ?>
                                </div>
                                <?php echo htmlspecialchars($customer['customer_name']); ?>
                            </div>
                        </td>
                        <td>
                            <div><?php echo htmlspecialchars($customer['customer_email']); ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($customer['customer_phone']); ?></div>
                        </td>
                        <td>
                            <span class="badge badge-success"><?php echo $customer['total_bookings']; ?> Bookings</span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($customer['last_booking'])); ?></td>
                        <td>
                            <a href="mailto:<?php echo $customer['customer_email']; ?>" class="btn" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                <i class="fas fa-envelope"></i> Email
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
