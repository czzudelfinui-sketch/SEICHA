<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? '';
if ($action === 'lock' || $action === 'unlock') {
    $status = $action === 'lock' ? 'Locked' : 'Unlocked';
    $stmt = $pdo->prepare("UPDATE devices SET status = ? WHERE device_name = 'Main Door Lock'");
    $stmt->execute([$status]);
    
    $log = $pdo->prepare("INSERT INTO lock_logs (user_id, action, device, ip_address) VALUES (?, ?, 'web', ?)");
    $log->execute([$_SESSION['user_id'], $action, $_SERVER['REMOTE_ADDR']]);
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
