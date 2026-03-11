<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/php/public/report.php');
}

$type = $_POST['type'] ?? 'email';
$content = trim($_POST['content'] ?? '');
$user = current_user();

if (!$content) {
    set_flash('error', 'Please describe the scam.');
    redirect('/php/public/report.php');
}

$stmt = $db->prepare('INSERT INTO reports (user_id, type, content, status) VALUES (?, ?, ?, ?)');
$stmt->execute([$user['id'], $type, $content, 'pending']);
set_flash('success', 'Report submitted. Our support team will review it.');
redirect('/php/public/report.php');
