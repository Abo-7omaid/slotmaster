<?php
// Ensure session is started and user is logged in
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Mobile Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="sidebar-logo">
                    <i class="fas fa-calendar-check"></i> <?php echo APP_NAME; ?>
                </a>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fas fa-home"></i></span>
                    Dashboard
                </a>
                <a href="bookings.php" class="nav-item <?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fas fa-calendar-alt"></i></span>
                    Bookings
                </a>
                <a href="customers.php" class="nav-item <?php echo $current_page == 'customers.php' ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fas fa-users"></i></span>
                    Customers
                </a>
                <a href="reports.php" class="nav-item <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fas fa-chart-bar"></i></span>
                    Reports
                </a>
                <a href="services.php" class="nav-item <?php echo $current_page == 'services.php' ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fas fa-cut"></i></span>
                    Services
                </a>
                <a href="availability.php" class="nav-item <?php echo $current_page == 'availability.php' ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fas fa-clock"></i></span>
                    Availability
                </a>
                <a href="settings.php" class="nav-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                    <span class="nav-icon"><i class="fas fa-cog"></i></span>
                    Settings
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="../auth/logout.php" class="btn btn-primary" style="width: 100%">Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div style="display: flex; align-items: center;">
                    <button id="sidebarToggle" class="btn" style="display: none; margin-right: 1rem; padding: 0.5rem; background: transparent; color: var(--text-main); font-size: 1.2rem;">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="user-welcome">
                        Welcome, <b><?php echo htmlspecialchars($_SESSION['user_name']); ?></b>
                    </div>
                </div>
                <div class="user-actions" style="display: flex; align-items: center; gap: 1.5rem;">
                    <?php
                    // Fetch Notifications Count
                    require_once '../../includes/classes/Notification.php';
                    $notifyObj = new Notification($db);
                    $unread_count = $notifyObj->getUnreadCount($_SESSION['user_id']);
                    ?>
                    <a href="notifications.php" style="position: relative; color: var(--text-muted); font-size: 1.2rem; text-decoration: none;">
                        <i class="fas fa-bell"></i>
                        <?php if($unread_count > 0): ?>
                        <span style="position: absolute; top: -5px; right: -5px; background: #EF4444; color: white; font-size: 0.7rem; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                            <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                    <div style="width: 35px; height: 35px; background: #E0E7FF; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                    </div>
                </div>
            </header>
            
            <div class="page-content">
