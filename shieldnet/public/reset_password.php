<?php
require_once 'db_connect.php';
$token = $_GET['token'] ?? '';
$error = '';
$success = '';

if ($token) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_token_expires > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if (!$user) $error = "Invalid or expired token.";
} else {
    $error = "No token provided.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
    $newPassword = $_POST['password'];
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?");
    if ($stmt->execute([$hashed, $user['id']])) {
        $success = "Password reset successfully! <a href='login.php'>Login now</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Password - ShieldNet</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="auth-container" style="width: 500px; height: auto; padding: 40px; flex-direction: column;">
        <h2>Set New Password</h2>
        <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
        <?php if ($success) echo "<p style='color:green'>$success</p>"; ?>
        <?php if (!$error && !$success): ?>
            <form method="POST">
                <div class="form-group"><label>New Password</label><input type="password" name="password" class="form-control" required></div>
                <button type="submit" class="btn-auth">Reset Password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
