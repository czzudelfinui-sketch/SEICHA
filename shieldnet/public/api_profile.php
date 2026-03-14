<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) exit();

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
    
    $fileExt = pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION);
    $fileName = "avatar_" . $userId . "_" . time() . "." . $fileExt;
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetFile)) {
        $stmt = $pdo->prepare("UPDATE users SET avatar_url = ? WHERE id = ?");
        $stmt->execute([$targetFile, $userId]);
        header("Location: user_dashboard.php?tab=settings");
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'toggle_bio') {
    $enabled = $_POST['enabled'] ?? 0;
    $stmt = $pdo->prepare("UPDATE users SET biometric_enabled = ? WHERE id = ?");
    $stmt->execute([$enabled, $userId]);
    echo json_encode(['success' => true]);
}
?>
