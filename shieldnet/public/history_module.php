<?php
if (!isset($_SESSION['user_id'])) exit();
require_once 'db_connect.php';
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM lock_logs WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$logs = $stmt->fetchAll();
?>
<div class="user-module-container page-transition">
    <h2>Access History</h2>
    <table class="user-table">
        <thead>
            <tr>
                <th>Action</th>
                <th>Device</th>
                <th>Detailed Time</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><span class="role-badge <?php echo $log['action'] == 'unlock' ? 'role-admin' : ''; ?>"><?php echo $log['action']; ?></span></td>
                    <td><?php echo $log['device']; ?></td>
                    <td><?php echo date('M d, Y - h:i A', strtotime($log['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
