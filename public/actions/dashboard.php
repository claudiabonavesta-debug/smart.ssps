<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../app/ScamDetector.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['action'] ?? '') !== 'add_message') {
    redirect('/php/public/dashboard.php');
}

$sender = trim($_POST['sender'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$body = trim($_POST['body'] ?? '');

if (!$sender || !$subject || !$body) {
    set_flash('error', 'Please provide sender, subject, and message content.');
    redirect('/php/public/dashboard.php');
}

$user = current_user();
$scan = scan_message($db, $subject, $body);
$links = extract_links($body);
$linkPreview = json_encode($links, JSON_UNESCAPED_SLASHES);

$stmt = $db->prepare('INSERT INTO messages (user_id, sender, subject, body, status, risk_score, link_preview) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$user['id'], $sender, $subject, $body, $scan['status'], $scan['risk_score'], $linkPreview]);
set_flash('success', 'Message scanned and added to your inbox.');
redirect('/php/public/dashboard.php');
