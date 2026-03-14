<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

function sendOTP($email, $otp) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com';
        $mail->Password   = 'your_app_password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('shieldnet-alerts@example.com', 'ShieldNet Security');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'ShieldNet Access Code: ' . $otp;
        $mail->Body    = "
            <div style='font-family: sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                <h2 style='color: #4318FF;'>ShieldNet Security Verification</h2>
                <p>Hello,</p>
                <p>Your one-time access code is:</p>
                <div style='background: #F4F7FE; padding: 20px; text-align: center; font-size: 32px; font-weight: 700; color: #4318FF; border-radius: 8px; letter-spacing: 5px;'>
                    $otp
                </div>
                <p style='color: #A3AED0; font-size: 14px; margin-top: 20px;'>This code will expire in 5 minutes. If you didn't request this, please change your password immediately.</p>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function sendResetLink($email, $token) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com';
        $mail->Password   = 'your_app_password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('shieldnet-alerts@example.com', 'ShieldNet Security');
        $mail->addAddress($email);

        $resetLink = "http://localhost/shieldnet/public/reset_password.php?token=" . $token;

        $mail->isHTML(true);
        $mail->Subject = 'ShieldNet Password Reset';
        $mail->Body    = "
            <div style='font-family: sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                <h2 style='color: #4318FF;'>ShieldNet Password Reset</h2>
                <p>Click the button below to reset your password. This link is valid for 1 hour.</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='$resetLink' style='background: #4318FF; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: 600;'>Reset Password</a>
                </div>
                <p style='color: #A3AED0; font-size: 12px;'>If you're having trouble clicking the button, copy and paste this link: $resetLink</p>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
