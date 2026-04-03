<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$user = current_user();
$isAdmin = $user && ($user['role'] ?? '') === 'admin';
$hasSource = column_exists($db, 'alerts', 'source');
$hasStatus = column_exists($db, 'alerts', 'status');

if ($isAdmin) {
    $stmt = $db->query('SELECT * FROM alerts ORDER BY created_at DESC');
} elseif ($hasSource) {
    $stmt = $db->query("SELECT * FROM alerts WHERE source <> 'reported' OR source IS NULL ORDER BY created_at DESC");
} else {
    $stmt = $db->query('SELECT * FROM alerts ORDER BY created_at DESC');
}
$alerts = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h3>Scam Alerts & Notifications</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Level</th>
                <?php if ($isAdmin && $hasSource): ?>
                    <th>Source</th>
                <?php endif; ?>
                <?php if ($isAdmin && $hasStatus): ?>
                    <th>Status</th>
                    <th>Update</th>
                <?php endif; ?>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($alerts as $alert): ?>
            <tr>
                <td><?= e($alert['title']) ?></td>
                <td><span class="badge <?= e($alert['level']) ?>"><?= e($alert['level']) ?></span></td>
                <?php if ($isAdmin && $hasSource): ?>
                    <td><?= e($alert['source']) ?></td>
                <?php endif; ?>
                <?php if ($isAdmin && $hasStatus): ?>
                    <td><span class="badge <?= e($alert['status']) ?>"><?= e($alert['status']) ?></span></td>
                    <td>
                        <?php if (($alert['source'] ?? '') === 'reported'): ?>
                            <form method="post" action="<?= e(base_url('actions/alerts.php')) ?>">
                                <input type="hidden" name="action" value="update_alert_status">
                                <input type="hidden" name="alert_id" value="<?= e((string)$alert['id']) ?>">
                                <select name="status">
                                    <option value="unread" <?= ($alert['status'] ?? '') === 'unread' ? 'selected' : '' ?>>unread</option>
                                    <option value="reviewed" <?= ($alert['status'] ?? '') === 'reviewed' ? 'selected' : '' ?>>reviewed</option>
                                    <option value="resolved" <?= ($alert['status'] ?? '') === 'resolved' ? 'selected' : '' ?>>resolved</option>
                                </select>
                                <button type="submit" class="btn ghost">Save</button>
                            </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                <?php endif; ?>
                <td><?= nl2br(e($alert['body'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
