<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('report.php'));
}

$type = $_POST['type'] ?? 'email';
$content = trim($_POST['content'] ?? '');
$user = current_user();

if (!$content) {
    set_flash('error', 'Please describe the scam.');
    redirect(base_url('report.php'));
}

$stmt = $db->prepare('INSERT INTO reports (user_id, type, content, status) VALUES (?, ?, ?, ?)');
$stmt->execute([$user['id'], $type, $content, 'pending']);

$reportId = (int)$db->lastInsertId();
$reporterName = trim($user['name'] ?? '');
$reporterEmail = trim($user['email'] ?? '');
$reporter = $reporterName;
if ($reporterEmail !== '') {
    $reporter = $reporterName ? ($reporterName . ' (' . $reporterEmail . ')') : $reporterEmail;
}
$alertTitle = 'Student Report: ' . ucfirst($type);
$alertBody = "Reporter: {$reporter}\nType: {$type}\nDetails: {$content}\nReport ID: {$reportId}";

$hasSource = column_exists($db, 'alerts', 'source');
$hasStatus = column_exists($db, 'alerts', 'status');
if ($hasSource && $hasStatus) {
    $alertStmt = $db->prepare('INSERT INTO alerts (title, body, level, source, status) VALUES (?, ?, ?, ?, ?)');
    $alertStmt->execute([$alertTitle, $alertBody, 'suspicious', 'reported', 'unread']);
} else {
    $alertStmt = $db->prepare('INSERT INTO alerts (title, body, level) VALUES (?, ?, ?)');
    $alertStmt->execute([$alertTitle, $alertBody, 'suspicious']);
}

set_flash('success', 'Report submitted. Our support team will review it.');
redirect(base_url('report.php'));
