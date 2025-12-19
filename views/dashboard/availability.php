<?php
require_once '../../config/config.php';
require_once '../../includes/classes/Database.php';
require_once '../../includes/classes/Availability.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();
$availObj = new Availability($db);

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $availObj->update($user_id, $_POST);
    if ($result['status']) {
        $message = $result['message'];
    }
}

$hours = $availObj->getHours($user_id);
// Re-index by day name for easier access
$schedule = [];
foreach ($hours as $h) {
    $schedule[$h['day_of_week']] = $h;
}

require_once 'layout/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Working Hours</h1>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Weekly Schedule</h3>
    </div>

    <?php if($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>

    <form method="POST" action="">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 150px;">Day</th>
                        <th>Status</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    foreach($days as $day): 
                        $info = $schedule[$day] ?? ['start_time' => '09:00', 'end_time' => '17:00', 'is_day_off' => 0];
                    ?>
                    <tr>
                        <td style="font-weight: 500;"><?php echo $day; ?></td>
                        <td>
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="checkbox" name="days[<?php echo $day; ?>][is_off]" value="1" 
                                    <?php echo $info['is_day_off'] ? 'checked' : ''; ?> 
                                    style="margin-right: 8px;">
                                Day Off
                            </label>
                        </td>
                        <td>
                            <input type="time" name="days[<?php echo $day; ?>][start]" 
                                   value="<?php echo date('H:i', strtotime($info['start_time'])); ?>" class="form-input" style="width: 120px;">
                        </td>
                        <td>
                            <input type="time" name="days[<?php echo $day; ?>][end]" 
                                   value="<?php echo date('H:i', strtotime($info['end_time'])); ?>" class="form-input" style="width: 120px;">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top: 1.5rem; text-align: right;">
            <button type="submit" class="btn btn-primary">Save Schedule</button>
        </div>
    </form>
</div>

<?php require_once 'layout/footer.php'; ?>
