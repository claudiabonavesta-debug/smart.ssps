<?php
$appName = $config['app']['name'];
$user = current_user();
$firstName = '';
if ($user && isset($user['name'])) {
    $parts = preg_split('/\s+/', trim($user['name']));
    $firstName = $parts[0] ?? '';
    if ($firstName !== '') {
        $firstName = ucfirst($firstName);
    }
}
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$bodyClass = $currentPage === 'index.php' ? 'page-home' : 'page-inner';
function nav_active(string $page, string $current): string
{
    return $page === $current ? 'active' : '';
}

$alertBadge = 0;
if ($user && ($user['role'] ?? '') === 'admin' && table_exists($db, 'alerts') && column_exists($db, 'alerts', 'source') && column_exists($db, 'alerts', 'status')) {
    $stmt = $db->prepare("SELECT COUNT(*) FROM alerts WHERE source = 'reported' AND status <> 'resolved'");
    $stmt->execute();
    $alertBadge = (int)$stmt->fetchColumn();
}
?>
<?php
$cssPath = __DIR__ . '/../public/assets/css/style.css';
$cssVersion = file_exists($cssPath) ? (string)filemtime($cssPath) : '1';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($appName) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>?v=<?= e($cssVersion) ?>">
</head>
<body class="<?= e($bodyClass) ?>">
<header class="site-header">
    <div class="brand">
        <span class="logo">SSPS</span>
        <div>
            <div class="title">Smart Scam Prevention System</div>
            <div class="subtitle">Student Safety Portal</div>
        </div>
    </div>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-controls="primary-nav" aria-expanded="false">
        <span class="nav-toggle-bar"></span>
        <span class="nav-toggle-bar"></span>
        <span class="nav-toggle-bar"></span>
    </button>
    <nav class="nav" id="primary-nav">
        <a href="<?= e(base_url('index.php')) ?>" class="<?= nav_active('index.php', $currentPage) ?>">Home</a>
        <?php if ($user): ?>
            <a href="<?= e(base_url('dashboard.php')) ?>" class="<?= nav_active('dashboard.php', $currentPage) ?>">Dashboard</a>
            <a href="<?= e(base_url('report.php')) ?>" class="<?= nav_active('report.php', $currentPage) ?>">Report Scam</a>
            <a href="<?= e(base_url('alerts.php')) ?>" class="<?= nav_active('alerts.php', $currentPage) ?> nav-alerts">
                Alerts
                <?php if ($alertBadge > 0): ?>
                    <span class="nav-badge"><?= e((string)$alertBadge) ?></span>
                <?php endif; ?>
            </a>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="<?= e(base_url('admin.php')) ?>" class="<?= nav_active('admin.php', $currentPage) ?>">Admin</a>
            <?php endif; ?>
            <div class="user-menu">
                <button class="user-button" type="button">
                    <?= e($firstName ?: 'Account') ?>
                </button>
                <div class="user-dropdown">
                    <a href="<?= e(base_url('logout.php')) ?>">Logout</a>
                </div>
            </div>
        <?php else: ?>
            <a href="<?= e(base_url('login.php')) ?>" class="<?= nav_active('login.php', $currentPage) ?>">Login</a>
            <a href="<?= e(base_url('signup.php')) ?>" class="<?= nav_active('signup.php', $currentPage) ?>">Sign Up</a>
        <?php endif; ?>
    </nav>
    <div class="nav-overlay" aria-hidden="true"></div>
</header>
<main class="container">
<?php if ($msg = get_flash('error')): ?>
    <div class="alert alert-error"><?= e($msg) ?></div>
<?php endif; ?>
<?php if ($msg = get_flash('success')): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>
