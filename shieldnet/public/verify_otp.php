<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['temp_user'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$tempUser = $_SESSION['temp_user'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['otp'])) {
    $enteredOtp = implode('', $_POST['otp']);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND otp_code = ? AND otp_expires_at > NOW()");
    $stmt->execute([$tempUser['id'], $enteredOtp]);
    $user = $stmt->fetch();

    if ($user) {
        $pdo->prepare("UPDATE users SET otp_code = NULL, otp_expires_at = NULL WHERE id = ?")->execute([$user['id']]);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        
        unset($_SESSION['temp_user']);

        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: user_dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid or expired verification code.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Access - ShieldNet</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .otp-inputs { display: flex; gap: 10px; justify-content: center; margin: 30px 0; }
        .otp-field { width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: 700; border-radius: 12px; border: 2px solid #E0E5F2; background: var(--bg-main); color: var(--text-main); transition: all 0.3s; }
        .otp-field:focus { border-color: var(--primary-color); outline: none; box-shadow: 0 0 0 4px rgba(67, 24, 255, 0.1); }
    </style>
</head>
<body>
    <div class="auth-container" style="width: 500px; height: auto; padding: 40px; flex-direction: column;">
        <div class="logo-section">
            <span class="logo-text">SHIELDNET</span>
        </div>
        <div class="auth-header">
            <h2>Enter Security Code</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 10px;">We sent a verification code to your email.</p>
        </div>

        <?php if ($error): ?>
            <div style="color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="otp-form">
            <div class="otp-inputs">
                <input type="text" name="otp[]" class="otp-field" maxlength="1" required pattern="\d*">
                <input type="text" name="otp[]" class="otp-field" maxlength="1" required pattern="\d*">
                <input type="text" name="otp[]" class="otp-field" maxlength="1" required pattern="\d*">
                <input type="text" name="otp[]" class="otp-field" maxlength="1" required pattern="\d*">
                <input type="text" name="otp[]" class="otp-field" maxlength="1" required pattern="\d*">
                <input type="text" name="otp[]" class="otp-field" maxlength="1" required pattern="\d*">
            </div>
            <button type="submit" class="btn-auth">Verify Account</button>
        </form>

        <div class="auth-footer">
            Didn't receive code? <a href="#" onclick="alert('Sending new code...')">Resend SMS</a>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('.otp-field');
        inputs.forEach((input, index) => {
            input.addEventListener('keyup', (e) => {
                if (e.key >= 0 && e.key <= 9) {
                    if (index < inputs.length - 1) inputs[index + 1].focus();
                } else if (e.key === 'Backspace') {
                    if (index > 0) inputs[index - 1].focus();
                }
            });
        });
    </script>
</body>
</html>
