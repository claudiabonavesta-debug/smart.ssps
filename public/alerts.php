<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$stmt = $db->query('SELECT * FROM alerts ORDER BY created_at DESC');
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
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($alerts as $alert): ?>
            <tr>
                <td><?= e($alert['title']) ?></td>
                <td><span class="badge <?= e($alert['level']) ?>"><?= e($alert['level']) ?></span></td>
                <td><?= e($alert['body']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
