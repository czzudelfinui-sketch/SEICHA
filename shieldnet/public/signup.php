<?php
session_start();
require_once 'db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($fullName) && !empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $error = "Email already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'user')");
            if ($stmt->execute([$fullName, $email, $hashedPassword])) {
                $success = "Account created successfully! You can now log in.";
            } else {
                $error = "Registration failed. Try again.";
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - ShieldNet</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="auth-container">
        <div class="auth-form-side">
            <div class="auth-content-wrapper">
                <div class="logo-section">
                    <img src="assets/1-removebg-preview.png" alt="ShieldNet Logo" class="logo-icon">
                    <span class="logo-text">SHIELDNET</span>
                </div>
                <div class="auth-header">
                    <h2>Create Account</h2>
                </div>
                <?php if ($error): ?><div style="color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 8px; margin-bottom: 20px;"><?php echo $error; ?></div><?php endif; ?>
                <?php if ($success): ?><div style="color: #155724; background: #d4edda; padding: 10px; border-radius: 8px; margin-bottom: 20px;"><?php echo $success; ?></div><?php endif; ?>
                <form action="signup.php" method="POST">
                    <div class="form-group"><label>Full Name</label><input type="text" name="full_name" class="form-control" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                    <button type="submit" class="btn-auth">Sign Up</button>
                </form>
                <div class="auth-footer">Already have an account? <a href="login.php">Log in</a></div>
            </div>
        </div>
        <div class="auth-image-side">
            <h1>Join ShieldNet</h1>
            <p>The smartest and most secure way to control access to your property.</p>
        </div>
    </div>
</body>
</html>
