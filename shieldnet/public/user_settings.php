<?php
if (!isset($_SESSION['user_id'])) exit();

require_once 'db_connect.php';
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

$sessionStmt = $pdo->prepare("SELECT * FROM user_sessions WHERE user_id = ? ORDER BY last_activity DESC");
$sessionStmt->execute([$userId]);
$sessions = $sessionStmt->fetchAll();
?>

<div class="user-module-container page-transition">
    <div class="settings-section">
        <h2 style="margin-bottom: 25px;">Profile Settings</h2>
        
        <div style="display: flex; align-items: center; gap: 30px; margin-bottom: 30px; padding: 20px; background: var(--bg-main); border-radius: 15px;">
            <div class="user-avatar" style="width: 100px; height: 100px; font-size: 32px; <?php if ($user['avatar_url']) echo "background-image: url(".$user['avatar_url'].");"; ?>">
                <?php if (!$user['avatar_url']) echo strtoupper(substr($user['full_name'], 0, 1)); ?>
            </div>
            <div>
                <form id="avatarForm" action="api_profile.php" method="POST" enctype="multipart/form-data">
                    <input type="file" name="avatar" id="avatarInput" hidden onchange="this.form.submit()">
                    <button type="button" class="btn-auth" style="width: auto; padding: 10px 20px;" onclick="document.getElementById('avatarInput').click()">
                        Update Photo
                    </button>
                </form>
                <p style="color: var(--text-muted); font-size: 13px; margin-top: 10px;">JPG, PNG or GIF. Max 2MB.</p>
            </div>
        </div>

        <div class="settings-row">
            <div>
                <p style="font-weight: 600;">Personal Information</p>
                <p style="color: var(--text-muted); font-size: 13px;"><?php echo htmlspecialchars($user['full_name']); ?> • <?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <button class="btn-auth" style="width: auto; padding: 10px 20px; background: none; color: var(--primary-color); border: 1px solid var(--primary-color); box-shadow: none;">Edit</button>
        </div>
    </div>

    <div class="settings-section">
        <h2 style="margin-bottom: 25px;">Security & Access</h2>
        
        <div class="settings-row">
            <div>
                <p style="font-weight: 600;">Biometric Authentication</p>
                <p style="color: var(--text-muted); font-size: 13px;">Use FaceID or Fingerprint for faster entry on PWA</p>
            </div>
            <label class="switch">
                <input type="checkbox" id="bioToggle" <?php echo $user['biometric_enabled'] ? 'checked' : ''; ?> onchange="updateBiometric(this.checked)">
                <span class="slider"></span>
            </label>
        </div>

        <div class="settings-row">
            <div>
                <p style="font-weight: 600;">Two-Factor Authentication</p>
                <p style="color: var(--text-muted); font-size: 13px;">Current Status: <span style="color: #01B574; font-weight: 600;">Active</span></p>
            </div>
            <button class="btn-auth" style="width: auto; padding: 10px 20px; background: rgba(238, 93, 80, 0.1); color: #EE5D50; box-shadow: none;">Disable</button>
        </div>
    </div>

    <div class="settings-section">
        <h2 style="margin-bottom: 25px;">Logged-in Devices</h2>
        <div class="user-table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Device / Browser</th>
                        <th>IP Address</th>
                        <th>Last Activity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sessions as $s): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fas <?php echo strpos($s['device_info'], 'Mobi') ? 'fa-mobile-alt' : 'fa-laptop'; ?>" style="color: var(--primary-color);"></i>
                                    <div>
                                        <p style="margin: 0; font-weight: 500; font-size: 13px;"><?php echo explode(' ', $s['device_info'])[0]; ?></p>
                                        <p style="margin: 0; font-size: 11px; color: var(--text-muted);"><?php echo $s['session_id'] === session_id() ? 'Current Session' : 'Authorized'; ?></p>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $s['ip_address']; ?></td>
                            <td style="font-size: 13px; color: var(--text-muted);"><?php echo date('M d, H:i', strtotime($s['last_activity'])); ?></td>
                            <td>
                                <?php if ($s['session_id'] !== session_id()): ?>
                                    <button class="action-btn delete" onclick="alert('Session Revoked (Simulated)')"><i class="fas fa-sign-out-alt"></i></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function updateBiometric(enabled) {
    localStorage.setItem('shieldnet-bio', enabled);
    fetch('api_profile.php?action=toggle_bio', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'enabled=' + (enabled ? 1 : 0)
    });
}
</script>
