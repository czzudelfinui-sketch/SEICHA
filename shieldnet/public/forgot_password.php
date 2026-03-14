<?php
session_start();
require_once 'db_connect.php';
require_once 'mail_helper.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));
        $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE id = ?")->execute([$token, $expiry, $user['id']]);
        if (sendResetLink($email, $token)) {
            $message = "A reset link has been sent to your email.";
        } else {
            $message = "Error sending email. Please try again later.";
        }
    } else {
        $message = "If that email exists, a reset link has been sent.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - ShieldNet</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="auth-container" style="width: 500px; height: auto; padding: 40px; flex-direction: column;">
        <div class="logo-section">
            <span class="logo-text">SHIELDNET</span>
        </div>
        <div class="auth-header">
            <h2>Reset Password</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 10px;">Enter your email to receive a reset link.</p>
        </div>
        <?php if ($message): ?><div style="background: var(--bg-main); padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center;"><?php echo $message; ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>Email Address</label><input type="email" name="email" class="form-control" required></div>
            <button type="submit" class="btn-auth">Send Reset Link</button>
        </form>
        <div class="auth-footer"><a href="login.php">Back to login</a></div>
    </div>
</body>
</html>
