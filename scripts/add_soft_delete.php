<?php
require_once __DIR__ . '/../includes/bootstrap.php';

function ensure_column(PDO $db, string $table, string $column, string $definition): void
{
    $stmt = $db->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
    $stmt->execute([$table, $column]);
    if ((int)$stmt->fetchColumn() > 0) {
        return;
    }
    $db->exec("ALTER TABLE {$table} ADD COLUMN {$column} {$definition}");
}

ensure_column($db, 'messages', 'deleted_at', 'DATETIME NULL');
if (table_exists($db, 'message_images')) {
    ensure_column($db, 'message_images', 'deleted_at', 'DATETIME NULL');
}

echo "Soft delete columns are ready.\n";
