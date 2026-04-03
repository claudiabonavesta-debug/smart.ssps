<?php
// Basic smoke-test for DB connectivity and required tables.

$root = dirname(__DIR__);
$configPath = $root . '/config/config.php';
$dbPath = $root . '/includes/db.php';

if (!file_exists($configPath)) {
    fwrite(STDERR, "Missing config: {$configPath}\n");
    exit(1);
}
if (!file_exists($dbPath)) {
    fwrite(STDERR, "Missing db helper: {$dbPath}\n");
    exit(1);
}

$config = require $configPath;
require_once $dbPath;

echo "== Smart Scam Prevention System Smoke Test ==\n";

try {
    $db = db_connect($config['db']);
    $db->query('SELECT 1');
    echo "DB connectivity: OK\n";
} catch (Throwable $e) {
    echo "DB connectivity: FAILED\n";
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

$requiredTables = [
    'users',
    'messages',
    'message_images',
    'reports',
    'rules',
    'alerts',
    'blocks',
];

$missing = [];
foreach ($requiredTables as $table) {
    $stmt = $db->prepare('SHOW TABLES LIKE ?');
    $stmt->execute([$table]);
    $exists = (bool)$stmt->fetchColumn();
    if (!$exists) {
        $missing[] = $table;
    }
}

if ($missing) {
    echo "Missing tables:\n";
    foreach ($missing as $table) {
        echo "- {$table}\n";
    }
    echo "Result: FAILED\n";
    exit(1);
}

echo "Tables: OK\n";
echo "Result: PASSED\n";
exit(0);
