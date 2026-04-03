<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (!table_exists($db, 'alerts')) {
    echo "alerts table not found.\n";
    exit(1);
}

if (!column_exists($db, 'alerts', 'source')) {
    $db->exec("ALTER TABLE alerts ADD COLUMN source ENUM('system','reported') NOT NULL DEFAULT 'system'");
}

if (!column_exists($db, 'alerts', 'status')) {
    $db->exec("ALTER TABLE alerts ADD COLUMN status ENUM('unread','reviewed','resolved') NOT NULL DEFAULT 'unread'");
}

// Ensure existing rows have a valid status/source.
$db->exec("UPDATE alerts SET status = 'unread' WHERE status IS NULL OR status = ''");
$db->exec("UPDATE alerts SET source = 'reported' WHERE title LIKE 'Student Report:%'");
$db->exec("UPDATE alerts SET source = 'system' WHERE source IS NULL OR source = ''");
$db->exec("UPDATE alerts SET level = 'suspicious' WHERE level NOT IN ('safe','suspicious','dangerous')");

echo "alerts table updated.\n";
