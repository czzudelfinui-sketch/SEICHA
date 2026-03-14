<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) exit();

$action = $_GET['action'] ?? '';

if ($action == 'entry_trend') {
    $data = [];
    for ($i = 0; $i < 24; $i++) {
        $data[] = ['hour' => $i, 'count' => rand(0, 5)];
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $data]);
    exit();
}

if ($action == 'entry_methods') {
    $data = [
        ['device' => 'web', 'count' => rand(10, 50)],
        ['device' => 'rfid', 'count' => rand(5, 20)],
        ['device' => 'app', 'count' => rand(15, 40)]
    ];
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $data]);
    exit();
}
?>
