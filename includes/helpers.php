<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        if ($needle === '') {
            return true;
        }
        return strpos($haystack, $needle) !== false;
    }
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $msg = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function base_url(string $path = ''): string
{
    global $config;
    $base = $config['app']['base_url'] ?? '';
    if ($base === '' || $base === '/public') {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        if ($script !== '' && preg_match('#^(.*?/public)(?:/.*)?$#', $script, $matches)) {
            $base = $matches[1];
        } else {
            $dir = str_replace('\\', '/', dirname($script));
            if ($dir === '/' || $dir === '\\' || $dir === '.') {
                $dir = '';
            }
            $base = rtrim($dir, '/') . '/public';
        }
    }
    $base = rtrim($base, '/');
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base;
    }
    return $base . '/' . $path;
}

function asset_url(string $path = ''): string
{
    $path = trim($path);
    if ($path === '') {
        return '';
    }

    if (preg_match('#^(?:[a-z][a-z0-9+.-]*:)?//#i', $path) || preg_match('#^[a-z][a-z0-9+.-]*:#i', $path)) {
        return $path;
    }

    return base_url($path);
}

function require_login(): void
{
    if (!current_user()) {
        set_flash('error', 'Please log in to continue.');
        redirect(base_url('login.php'));
    }
}

function require_admin(): void
{
    require_login();
    if (current_user()['role'] !== 'admin') {
        set_flash('error', 'Admin access required.');
        redirect(base_url('dashboard.php'));
    }
}

function table_exists(PDO $db, string $table): bool
{
    $stmt = $db->prepare('SHOW TABLES LIKE ?');
    $stmt->execute([$table]);
    return (bool)$stmt->fetchColumn();
}

function column_exists(PDO $db, string $table, string $column): bool
{
    $stmt = $db->prepare('SHOW COLUMNS FROM `' . $table . '` LIKE ?');
    $stmt->execute([$column]);
    return (bool)$stmt->fetchColumn();
}
