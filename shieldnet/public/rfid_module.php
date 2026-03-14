<?php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') exit();
require_once 'db_connect.php';
$stmt = $pdo->query("SELECT r.*, u.full_name as owner_name FROM rfid_cards r LEFT JOIN users u ON r.user_id = u.id");
$cards = $stmt->fetchAll();
?>
<div class="user-module-container page-transition">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2>RFID Control</h2>
        <button class="btn-auth" style="width: auto; padding: 10px 20px;">Enroll New Card</button>
    </div>
    <table class="user-table">
        <thead>
            <tr>
                <th>Card UID</th>
                <th>Assigned To</th>
                <th>Status</th>
                <th>Last Used</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cards as $c): ?>
                <tr>
                    <td style="font-family: monospace; font-weight: 700; color: var(--primary-color);"><?php echo $c['card_uid']; ?></td>
                    <td><?php echo $c['owner_name'] ?: '<span style="color: #A3AED0;">Unassigned</span>'; ?></td>
                    <td><span class="role-badge" style="background: <?php echo $c['status'] == 'active' ? 'rgba(1, 181, 116, 0.1)' : 'rgba(238, 93, 80, 0.1)'; ?>; color: <?php echo $c['status'] == 'active' ? '#01B574' : '#EE5D50'; ?>;"><?php echo $c['status']; ?></span></td>
                    <td style="font-size: 13px; color: var(--text-muted);"><?php echo $c['last_used'] ? date('M d, H:i', strtotime($c['last_used'])) : 'Never'; ?></td>
                    <td>
                        <button class="action-btn"><i class="fas fa-link"></i></button>
                        <button class="action-btn delete"><i class="fas fa-ban"></i></button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
