<?php
require_once '../../config/config.php';
require_once '../../includes/classes/Database.php';
require_once '../../includes/classes/Service.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->connect();
$serviceObj = new Service($db);

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle Add Service
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $result = $serviceObj->create($user_id, $_POST);
    if ($result['status']) {
        $message = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $result = $serviceObj->delete($_GET['delete'], $user_id);
    if ($result['status']) {
        $message = $result['message'];
    }
}

$services = $serviceObj->getAll($user_id);
require_once 'layout/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Services</h1>
</div>

<div class="grid-2">
    <!-- List Services -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Your Services</h3>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($services)): ?>
                        <tr><td colspan="4" style="text-align: center;">No services added yet.</td></tr>
                    <?php else: ?>
                        <?php foreach($services as $service): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($service['name']); ?></td>
                            <td><?php echo $service['duration_minutes']; ?> mins</td>
                            <td>$<?php echo $service['price']; ?></td>
                            <td>
                                <a href="?delete=<?php echo $service['id']; ?>" class="btn" style="color: #EF4444; padding: 0.25rem;" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Service Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Add New Service</h3>
        </div>
        
        <?php if($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label class="form-label">Service Name</label>
                <input type="text" name="name" class="form-input" placeholder="e.g. Men's Haircut" required>
            </div>

            <div class="form-group">
                <label class="form-label">Duration (Minutes)</label>
                <select name="duration" class="form-input">
                    <option value="15">15 mins</option>
                    <option value="30" selected>30 mins</option>
                    <option value="45">45 mins</option>
                    <option value="60">1 hour</option>
                    <option value="90">1.5 hours</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Price ($)</label>
                <input type="number" name="price" class="form-input" step="0.01" placeholder="0.00" required>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-input" rows="2"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Add Service</button>
        </form>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
