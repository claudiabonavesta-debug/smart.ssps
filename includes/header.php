<?php
$appName = $config['app']['name'];
$user = current_user();
$firstName = '';
if ($user && isset($user['name'])) {
    $parts = preg_split('/\s+/', trim($user['name']));
    $firstName = $parts[0] ?? '';
}
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
function nav_active(string $page, string $current): string
{
    return $page === $current ? 'active' : '';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($appName) ?></title>
    <link rel="stylesheet" href="/php/public/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="brand">
        <span class="logo">SSPS</span>
        <div>
            <div class="title">Smart Scam Prevention System</div>
            <div class="subtitle">Student Safety Portal</div>
        </div>
    </div>
    <nav class="nav">
        <a href="/php/public/index.php" class="<?= nav_active('index.php', $currentPage) ?>">Home</a>
        <?php if ($user): ?>
            <a href="/php/public/dashboard.php" class="<?= nav_active('dashboard.php', $currentPage) ?>">Dashboard</a>
            <a href="/php/public/report.php" class="<?= nav_active('report.php', $currentPage) ?>">Report Scam</a>
            <a href="/php/public/alerts.php" class="<?= nav_active('alerts.php', $currentPage) ?>">Alerts</a>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="/php/public/admin.php" class="<?= nav_active('admin.php', $currentPage) ?>">Admin</a>
            <?php endif; ?>
            <div class="user-menu">
                <button class="user-button" type="button">
                    <?= e($firstName ?: 'Account') ?>
                </button>
                <div class="user-dropdown">
                    <a href="/php/public/logout.php">Logout</a>
                </div>
            </div>
        <?php else: ?>
            <a href="/php/public/login.php" class="<?= nav_active('login.php', $currentPage) ?>">Login</a>
            <a href="/php/public/signup.php" class="<?= nav_active('signup.php', $currentPage) ?>">Sign Up</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php if ($msg = get_flash('error')): ?>
    <div class="alert alert-error"><?= e($msg) ?></div>
<?php endif; ?>
<?php if ($msg = get_flash('success')): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>
