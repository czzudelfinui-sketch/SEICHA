<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') exit();
require_once 'db_connect.php';
$stmt = $pdo->query("SELECT * FROM lock_logs ORDER BY created_at DESC LIMIT 50");
$logs = $stmt->fetchAll();
?>
<div class="user-module-container page-transition">
    <h2>Security Event Logs</h2>
    <table class="user-table">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Action</th>
                <th>Device</th>
                <th>IP Address</th>
                <th>Timestamp</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td>#<?php echo $log['user_id']; ?></td>
                    <td><span class="role-badge <?php echo $log['action'] == 'unlock' ? 'role-admin' : ''; ?>"><?php echo $log['action']; ?></span></td>
                    <td><?php echo $log['device']; ?></td>
                    <td><?php echo $log['ip_address']; ?></td>
                    <td><?php echo date('M d, H:i', strtotime($log['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
