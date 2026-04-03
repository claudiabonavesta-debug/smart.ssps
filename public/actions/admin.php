<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin.php'));
}

$action = $_POST['action'] ?? '';

if ($action === 'add_rule') {
    $pattern = trim($_POST['pattern'] ?? '');
    $severity = $_POST['severity'] ?? 'suspicious';
    $description = trim($_POST['description'] ?? '');
    if ($pattern) {
        $stmt = $db->prepare('INSERT INTO rules (pattern, severity, description, active) VALUES (?, ?, ?, 1)');
        $stmt->execute([$pattern, $severity, $description]);
        set_flash('success', 'Rule added.');
    }
}

if ($action === 'add_alert') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $level = $_POST['level'] ?? 'suspicious';
    if ($title && $body) {
        if (column_exists($db, 'alerts', 'source') && column_exists($db, 'alerts', 'status')) {
            $stmt = $db->prepare('INSERT INTO alerts (title, body, level, source, status) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$title, $body, $level, 'system', 'unread']);
        } else {
            $stmt = $db->prepare('INSERT INTO alerts (title, body, level) VALUES (?, ?, ?)');
            $stmt->execute([$title, $body, $level]);
        }
        set_flash('success', 'Alert published.');
    }
}

if ($action === 'update_report') {
    $id = (int)($_POST['report_id'] ?? 0);
    $status = $_POST['status'] ?? 'reviewed';
    if ($id) {
        $stmt = $db->prepare('UPDATE reports SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        set_flash('success', 'Report updated.');
    }
}

if ($action === 'block_contact') {
    $contact = trim($_POST['contact'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    if ($contact) {
        $stmt = $db->prepare('INSERT INTO blocks (user_id, contact, reason) VALUES (?, ?, ?)');
        $stmt->execute([current_user()['id'], $contact, $reason]);
        set_flash('success', 'Contact blocked for your account.');
    }
}

redirect(base_url('admin.php'));
