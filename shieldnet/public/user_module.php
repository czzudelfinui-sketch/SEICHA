<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') exit();
require_once 'db_connect.php';
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();
?>
<div class="user-module-container page-transition">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2>User Management</h2>
        <button class="btn-auth" style="width: auto; padding: 10px 20px;">+ Add New User</button>
    </div>
    <table class="user-table">
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td style="font-weight: 600;"><?php echo $u['full_name']; ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td><span class="role-badge role-<?php echo $u['role']; ?>"><?php echo $u['role']; ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($u['created_at'] ?? 'now')); ?></td>
                    <td>
                        <button class="action-btn"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
