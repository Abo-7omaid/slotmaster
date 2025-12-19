<?php
require_once '../config/config.php';
require_once '../includes/classes/Database.php';
require_once '../includes/classes/Notification.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$database = new Database();
$db = $database->connect();
$notifyObj = new Notification($db);

$count = $notifyObj->getUnreadCount($_SESSION['user_id']);

header('Content-Type: application/json');
echo json_encode(['unread' => $count]);
