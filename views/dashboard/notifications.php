<?php
require_once '../../config/config.php';
require_once '../../includes/classes/Database.php';
require_once '../../includes/classes/Notification.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();
$notifyObj = new Notification($db);
$user_id = $_SESSION['user_id'];

// Mark all as read
$notifyObj->markAllRead($user_id);

$notifications = $notifyObj->getAll($user_id);

require_once 'layout/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Notifications</h1>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recent Activity</h3>
    </div>
    <div class="table-container">
        <?php if(empty($notifications)): ?>
            <div style="padding: 2rem; text-align: center; color: var(--text-muted);">
                No notifications yet.
            </div>
        <?php else: ?>
            <?php foreach($notifications as $notif): ?>
            <div style="padding: 1rem; border-bottom: 1px solid var(--border-color); display: flex; align-items: start; gap: 1rem;">
                <div style="width: 40px; height: 40px; background: #EEF2FF; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-<?php echo $notif['type'] == 'booking' ? 'calendar-check' : 'info-circle'; ?>"></i>
                </div>
                <div>
                    <div style="font-weight: 500; color: var(--text-main); margin-bottom: 0.25rem;">
                        <?php echo htmlspecialchars($notif['message']); ?>
                    </div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">
                        <?php echo date('M d, Y h:i A', strtotime($notif['created_at'])); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
