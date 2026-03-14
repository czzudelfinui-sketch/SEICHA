<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->query("SELECT status FROM devices WHERE device_name = 'Main Door Lock' LIMIT 1");
$currentStatus = $stmt->fetchColumn() ?: 'Locked';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Control - ShieldNet</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container" style="width: 400px; height: auto; padding: 40px; flex-direction: column; text-align: center;">
        <div class="stat-icon" style="margin: 0 auto 20px; width: 80px; height: 80px; background: <?php echo ($currentStatus == 'Unlocked') ? 'rgba(1, 181, 116, 0.1)' : 'rgba(238, 93, 80, 0.1)'; ?>; color: <?php echo ($currentStatus == 'Unlocked') ? '#01B574' : '#EE5D50'; ?>; font-size: 32px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
            <i class="fas <?php echo ($currentStatus == 'Unlocked') ? 'fa-lock-open' : 'fa-lock'; ?>"></i>
        </div>
        <h2>Door is <?php echo $currentStatus; ?></h2>
        <p style="color: var(--text-muted); margin-bottom: 30px;">Quick access controller</p>
        <form action="toggle_lock_api.php" method="POST">
            <input type="hidden" name="action" value="<?php echo ($currentStatus == 'Unlocked') ? 'lock' : 'unlock'; ?>">
            <button type="submit" class="btn-auth"><?php echo ($currentStatus == 'Unlocked') ? 'Lock Now' : 'Unlock Now'; ?></button>
        </form>
        <div class="auth-footer"><a href="user_dashboard.php">Go to Dashboard</a></div>
    </div>
</body>
</html>
