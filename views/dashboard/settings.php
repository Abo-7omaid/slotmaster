<?php
require_once '../../config/config.php';
require_once '../../includes/classes/Database.php';
require_once '../../includes/classes/Business.php';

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
$business = new Business($db);

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $business->saveProfile($user_id, $_POST);
    if ($result['status']) {
        $message = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Get Current Profile
$profile = $business->getProfile($user_id);
require_once 'layout/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Business Settings</h1>
</div>

<div class="grid-2">
    <!-- Profile Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Business Profile</h3>
        </div>

        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Business Name</label>
                <input type="text" name="business_name" class="form-input" 
                       value="<?php echo $profile['business_name'] ?? ''; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-input" 
                       value="<?php echo $profile['phone'] ?? ''; ?>" placeholder="+1 234 567 890">
            </div>

            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-input" rows="2"><?php echo $profile['address'] ?? ''; ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-input" rows="4"><?php echo $profile['description'] ?? ''; ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>

    <!-- Instructions / Preview -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Your Booking Page</h3>
        </div>
        <p style="color: var(--text-muted); margin-bottom: 1rem;">
            This is the link you will share with your customers.
        </p>
        
        <?php if(isset($profile['slug'])): ?>
            <div style="background: #F3F4F6; padding: 1rem; border-radius: 0.5rem; word-break: break-all; margin-bottom: 1rem;">
                <a href="<?php echo APP_URL . '/booking.php?shop=' . $profile['slug']; ?>" target="_blank" style="color: var(--primary); font-weight: 500;">
                    <?php echo APP_URL . '/booking.php?shop=' . $profile['slug']; ?>
                </a>
            </div>
            <a href="<?php echo APP_URL . '/booking.php?shop=' . $profile['slug']; ?>" target="_blank" class="btn btn-primary">View Page</a>
        <?php else: ?>
            <div class="alert alert-warning" style="background: #FFFBEB; color: #92400E; padding: 1rem; border-radius: 0.5rem;">
                Please save your business name to generate your booking link.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
