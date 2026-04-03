<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$sql = <<<SQL
CREATE TABLE IF NOT EXISTS message_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message_id INT NOT NULL,
    stored_name VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    mime VARCHAR(100) NOT NULL,
    size INT NOT NULL,
    status VARCHAR(20) NOT NULL,
    risk_score INT NOT NULL,
    issues JSON NULL,
    details JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_message_images_message_id (message_id),
    CONSTRAINT fk_message_images_message_id
        FOREIGN KEY (message_id) REFERENCES messages(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;

$db->exec($sql);
echo "message_images table is ready.\n";
