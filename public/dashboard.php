<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/ScamDetector.php';
require_login();

$user = current_user();

$stmt = $db->prepare('SELECT * FROM messages WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$user['id']]);
$messages = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h3>Incoming Messages</h3>
    <p>Simulate incoming messages to see scam detection and safety warnings.</p>
    <form method="post" action="/php/public/actions/dashboard.php">
        <input type="hidden" name="action" value="add_message">
        <div class="form-group">
            <label>Sender</label>
            <input type="text" name="sender" placeholder="e.g. bursar@university.edu" required>
        </div>
        <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" required>
        </div>
        <div class="form-group">
            <label>Message Body</label>
            <textarea name="body" rows="4" required></textarea>
        </div>
        <button type="submit">Scan Message</button>
    </form>
</div>

<div class="card">
    <h3>Your Inbox</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Sender</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Risk Score</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($messages as $msg): ?>
            <tr>
                <td><?= e($msg['sender']) ?></td>
                <td><?= e($msg['subject']) ?></td>
                <td><span class="badge <?= e($msg['status']) ?>"><?= e($msg['status']) ?></span></td>
                <td><?= e((string)$msg['risk_score']) ?></td>
                <td><a class="btn" href="/php/public/message_view.php?id=<?= e((string)$msg['id']) ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
