<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('alerts.php'));
}

$action = $_POST['action'] ?? '';
if ($action !== 'update_alert_status') {
    redirect(base_url('alerts.php'));
}

$alertId = (int)($_POST['alert_id'] ?? 0);
$status = $_POST['status'] ?? '';
$allowed = ['unread', 'reviewed', 'resolved'];

if (!$alertId || !in_array($status, $allowed, true)) {
    set_flash('error', 'Invalid alert update.');
    redirect(base_url('alerts.php'));
}

$stmt = $db->prepare('UPDATE alerts SET status = ? WHERE id = ?');
$stmt->execute([$status, $alertId]);

set_flash('success', 'Alert status updated.');
redirect(base_url('alerts.php'));
