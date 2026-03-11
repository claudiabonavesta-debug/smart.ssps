<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/ScamDetector.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$user = current_user();

$stmt = $db->prepare('SELECT * FROM messages WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $user['id']]);
$message = $stmt->fetch();

if (!$message) {
    set_flash('error', 'Message not found.');
    redirect('/php/public/dashboard.php');
}

$scan = scan_message($db, $message['subject'], $message['body']);
$links = json_decode($message['link_preview'] ?? '[]', true) ?? [];

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h3>Message Details</h3>
    <p><strong>Sender:</strong> <?= e($message['sender']) ?></p>
    <p><strong>Subject:</strong> <?= e($message['subject']) ?></p>
    <p><strong>Status:</strong> <span class="badge <?= e($message['status']) ?>"><?= e($message['status']) ?></span></p>
    <p><strong>Body:</strong></p>
    <p><?= nl2br(e($message['body'])) ?></p>
</div>

<div class="card">
    <h3>Link Preview & Safety Checks</h3>
    <?php if (!$links): ?>
        <p>No links detected.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($links as $link): ?>
                <li><?= e($link) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Detection Matches</h3>
    <?php if (!$scan['matches']): ?>
        <p>No risk patterns matched.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Pattern</th>
                    <th>Severity</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($scan['matches'] as $match): ?>
                <tr>
                    <td><?= e($match['pattern']) ?></td>
                    <td><?= e($match['severity']) ?></td>
                    <td><?= e($match['description']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
