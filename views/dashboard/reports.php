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

if (!$db) {
    die("Database connection failed. Please check your configuration.");
}

$bookingObj = new Booking($db);
$user_id = $_SESSION['user_id'];

// Handle Export
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    $bookings = $bookingObj->getRecent($user_id, 1000); // Get all/many bookings
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="bookings_export_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Customer Name', 'Email', 'Phone', 'Service', 'Date', 'Start Time', 'End Time', 'Status', 'Created At']);
    
    foreach ($bookings as $row) {
        fputcsv($output, [
            $row['id'],
            $row['customer_name'],
            $row['customer_email'],
            $row['customer_phone'],
            $row['service_name'],
            $row['booking_date'],
            $row['start_time'],
            $row['end_time'],
            $row['status'],
            $row['created_at']
        ]);
    }
    fclose($output);
    exit;
}

require_once 'layout/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Reports & Exports</h1>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Export Data</h3>
    </div>
    <div style="padding: 2rem;">
        <p style="margin-bottom: 1.5rem; color: var(--text-muted);">
            Download your booking history as a CSV file. This file can be opened in Excel or Google Sheets.
        </p>
        
        <a href="?export=csv" class="btn btn-primary">
            <i class="fas fa-file-csv"></i> Download CSV Report
        </a>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
