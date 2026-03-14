<?php
if (!isset($_SESSION['user_id'])) exit();
require_once 'db_connect.php';
$stmt = $pdo->query("SELECT * FROM devices");
$devices = $stmt->fetchAll();
?>
<div class="dashboard-grid page-transition">
    <?php foreach ($devices as $d): ?>
        <div class="stat-card" style="flex-direction: column; align-items: flex-start; gap: 15px;">
            <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                <div class="stat-icon" style="background: <?php echo $d['status'] == 'online' ? 'rgba(1, 181, 116, 0.1)' : 'rgba(163, 174, 208, 0.1)'; ?>; color: <?php echo $d['status'] == 'online' ? '#01B574' : '#A3AED0'; ?>;">
                    <i class="fas <?php echo $d['type'] == 'lock' ? 'fa-lock' : 'fa-video'; ?>"></i>
                </div>
                <span class="role-badge" style="background: <?php echo $d['status'] == 'online' ? 'rgba(1, 181, 116, 0.1)' : 'rgba(163, 174, 208, 0.1)'; ?>; color: <?php echo $d['status'] == 'online' ? '#01B574' : '#A3AED0'; ?>;">
                    <?php echo $d['status']; ?>
                </span>
            </div>
            <div>
                <h3 style="margin: 0; color: var(--text-main);"><?php echo $d['device_name']; ?></h3>
                <p style="margin: 0; font-size: 12px; color: var(--text-muted);">ID: <?php echo $d['device_id']; ?></p>
            </div>
            <div style="width: 100%; height: 6px; background: #eee; border-radius: 3px; overflow: hidden;">
                <div style="width: <?php echo rand(80, 100); ?>%; height: 100%; background: var(--primary-color);"></div>
            </div>
            <div style="display: flex; justify-content: space-between; width: 100%; font-size: 11px; color: var(--text-muted);">
                <span>Signal: High</span>
                <span>Battery: 100%</span>
            </div>
        </div>
    <?php endforeach; ?>
</div>
