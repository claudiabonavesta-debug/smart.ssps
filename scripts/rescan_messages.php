<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/ScamDetector.php';

$messages = $db->query('SELECT id, subject, body FROM messages ORDER BY id')->fetchAll();
if (!$messages) {
    echo "No messages to rescan.\n";
    exit(0);
}

$update = $db->prepare('UPDATE messages SET status = ?, risk_score = ? WHERE id = ?');

$updated = 0;
foreach ($messages as $message) {
    $scan = scan_message($db, $message['subject'], $message['body']);
    $update->execute([$scan['status'], $scan['risk_score'], $message['id']]);
    $updated++;
}

echo "Rescanned messages: {$updated}\n";
