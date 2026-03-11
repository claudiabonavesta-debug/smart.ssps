<?php
require_once __DIR__ . '/../includes/bootstrap.php';
include __DIR__ . '/../includes/header.php';
?>
<section class="hero">
    <div class="card">
        <h3>Stay Safe From Scams</h3>
        <p>This system scans messages, warns students about risky content, and builds awareness through alerts and reporting.</p>
        <?php if (!current_user()): ?>
            <a class="btn" href="/php/public/signup.php">Create Account</a>
        <?php endif; ?>
    </div>
    <div class="card">
        <h3>Core Features</h3>
        <ul>
            <li>Automatic message scanning and risk labeling</li>
            <li>Link previews and safety checks</li>
            <li>Report scams to the support team</li>
            <li>Alerts and safety reminders</li>
        </ul>
    </div>
    <div class="card">
        <h3>Quick Start</h3>
        <p>Sign up as a student, simulate incoming messages, and view warnings in the dashboard.</p>
        <a class="btn" href="/php/public/login.php">Go to Login</a>
    </div>
    <div class="card hero-media">
        <img src="/php/public/assets/img/scam-shield.svg" alt="Shield blocking scam messages illustration">
    </div>
</section>
<?php
include __DIR__ . '/../includes/footer.php';
?>
