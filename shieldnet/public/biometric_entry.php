<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biometric Entry - ShieldNet</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bio-container { height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--bg-main); }
        .scanner-circle { width: 150px; height: 150px; border-radius: 50%; border: 4px solid var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 60px; color: var(--primary-color); position: relative; cursor: pointer; }
        .scanner-circle::after { content: ''; position: absolute; width: 100%; height: 2px; background: var(--primary-color); top: 0; animation: scan 2s infinite ease-in-out; }
        @keyframes scan { 0% { top: 10%; opacity: 0; } 50% { opacity: 1; } 100% { top: 90%; opacity: 0; } }
        .success-msg { color: #01B574; font-weight: 600; margin-top: 20px; display: none; }
    </style>
</head>
<body>
    <div class="bio-container">
        <div class="scanner-circle" onclick="simulateScan()">
            <i class="fas fa-fingerprint"></i>
        </div>
        <h2 style="margin-top: 30px;">Tap to Scan Fingerprint</h2>
        <p style="color: var(--text-muted);">Quick Access for ShieldNet Ultra</p>
        <p class="success-msg" id="msg">Scanning Successful! Redirecting...</p>
    </div>

    <script>
        function simulateScan() {
            const msg = document.getElementById('msg');
            msg.style.display = 'block';
            msg.innerText = "Scanning...";
            setTimeout(() => {
                msg.innerText = "Identity Verified!";
                setTimeout(() => {
                    window.location.href = "user_dashboard.php";
                }, 1000);
            }, 1500);
        }
    </script>
</body>
</html>
