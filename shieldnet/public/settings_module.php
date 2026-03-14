<?php
if (!isset($_SESSION['user_id'])) exit();
?>

<div class="user-module-container page-transition" style="margin-top: 0; background: none; box-shadow: none; padding: 0;">
    <div class="settings-section">
        <h2 style="margin-bottom: 25px;">Automation & Schedules</h2>
        
        <div class="settings-row">
            <div>
                <p style="font-weight: 600;">Auto-Unlock Schedule</p>
                <p style="color: var(--text-muted); font-size: 13px;">Automatically unlock door during specific hours</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <input type="time" class="form-control" style="width: auto;" value="08:00">
                <span>to</span>
                <input type="time" class="form-control" style="width: auto;" value="17:00">
                <label class="switch">
                    <input type="checkbox">
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <div class="settings-row">
            <div>
                <p style="font-weight: 600;">Guest Access Key</p>
                <p style="color: var(--text-muted); font-size: 13px;">Generate a temporary URL for visitors</p>
            </div>
            <button class="btn-auth" style="width: auto; padding: 10px 20px;" onclick="alert('Guest Key: http://localhost/guest/A7XB9 (Simulated)')">Generate Link</button>
        </div>
    </div>

    <div class="settings-section">
        <h2 style="margin-bottom: 25px;">System Configuration</h2>
        <div class="settings-row">
            <div>
                <p style="font-weight: 600;">Maintenance Mode</p>
                <p style="color: var(--text-muted); font-size: 13px;">Disable all lock operations for maintenance</p>
            </div>
            <label class="switch">
                <input type="checkbox">
                <span class="slider"></span>
            </label>
        </div>
        <div class="settings-row">
            <div>
                <p style="font-weight: 600;">System Force Reset</p>
                <p style="color: var(--text-muted); font-size: 13px;">Reboot all IoT controllers and clear cache</p>
            </div>
            <button class="btn-auth" style="width: auto; padding: 10px 20px; background: #EE5D50;" onclick="confirm('Are you sure?') && alert('System Reset Initiated')">Factory Reset</button>
        </div>
    </div>
</div>
