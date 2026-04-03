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
    redirect(base_url('dashboard.php'));
}

$scan = scan_message($db, $message['subject'], $message['body']);
$links = json_decode($message['link_preview'] ?? '[]', true) ?? [];

$images = [];
$imageTableReady = table_exists($db, 'message_images');
$showDeletedImages = ($_GET['show_deleted'] ?? '') === '1';
if ($imageTableReady) {
    if ($showDeletedImages) {
        $imgStmt = $db->prepare('SELECT * FROM message_images WHERE message_id = ? AND deleted_at IS NOT NULL ORDER BY id');
    } else {
        $imgStmt = $db->prepare('SELECT * FROM message_images WHERE message_id = ? AND deleted_at IS NULL ORDER BY id');
    }
    $imgStmt->execute([$message['id']]);
    $images = $imgStmt->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h3>Message Details</h3>
    <p><strong>Sender:</strong> <?= e($message['sender']) ?></p>
    <p><strong>Subject:</strong> <?= e($message['subject']) ?></p>
    <p><strong>Status:</strong> <span class="badge <?= e($message['status']) ?>"><?= e($message['status']) ?></span></p>
    <?php if (!empty($message['deleted_at'])): ?>
        <p><strong>Deleted:</strong> <?= e($message['deleted_at']) ?></p>
    <?php endif; ?>
    <p><strong>Body:</strong></p>
    <p><?= nl2br(e($message['body'])) ?></p>
    <?php if (empty($message['deleted_at'])): ?>
        <form method="post" action="<?= e(base_url('actions/dashboard.php')) ?>" onsubmit="return confirm('Delete this message and its images?');">
            <input type="hidden" name="action" value="delete_message">
            <input type="hidden" name="message_id" value="<?= e((string)$message['id']) ?>">
            <button type="submit" class="btn ghost">Delete Message</button>
        </form>
    <?php else: ?>
        <form method="post" action="<?= e(base_url('actions/dashboard.php')) ?>" onsubmit="return confirm('Restore this message?');">
            <input type="hidden" name="action" value="restore_message">
            <input type="hidden" name="message_id" value="<?= e((string)$message['id']) ?>">
            <button type="submit" class="btn ghost">Restore Message</button>
        </form>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Attached Images</h3>
    <?php if ($imageTableReady): ?>
        <div style="margin-bottom: 12px;">
            <?php if ($showDeletedImages): ?>
                <a class="btn ghost" href="<?= e(base_url('message_view.php')) ?>?id=<?= e((string)$message['id']) ?>">View Active Images</a>
            <?php else: ?>
                <a class="btn ghost" href="<?= e(base_url('message_view.php')) ?>?id=<?= e((string)$message['id']) ?>&show_deleted=1">View Deleted Images</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <?php if (!$imageTableReady): ?>
        <p>Image scanning is not configured yet.</p>
    <?php elseif (!$images): ?>
        <p>No images attached.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>File</th>
                    <th>Status</th>
                    <th>Risk Score</th>
                    <th>Findings</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($images as $image): ?>
                <?php $issues = json_decode($image['issues'] ?? '[]', true) ?? []; ?>
                <?php $details = json_decode($image['details'] ?? '{}', true) ?? []; ?>
                <?php $ocrText = trim((string)($details['ocr_text'] ?? '')); ?>
                <?php $ocrStatus = $details['ocr_status'] ?? null; ?>
                <?php $ocrError = trim((string)($details['ocr_error'] ?? '')); ?>
                <?php $ocrMatches = is_array($details['ocr_matches'] ?? null) ? $details['ocr_matches'] : []; ?>
                <tr>
                    <td><img src="<?= e(base_url('uploads/' . $image['stored_name'])) ?>" alt="<?= e($image['original_name']) ?>" style="max-width:120px; height:auto;"></td>
                    <td><?= e($image['original_name']) ?></td>
                    <td><span class="badge <?= e($image['status']) ?>"><?= e($image['status']) ?></span></td>
                    <td><?= e((string)$image['risk_score']) ?></td>
                    <td>
                        <?php if (!$issues && $ocrText === '' && !$ocrError): ?>
                            None
                        <?php else: ?>
                            <?php if ($issues): ?>
                                <ul>
                                    <?php foreach ($issues as $issue): ?>
                                        <li><?= e($issue) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if ($ocrStatus): ?>
                                <p><strong>OCR Status:</strong> <span class="badge <?= e($ocrStatus) ?>"><?= e($ocrStatus) ?></span></p>
                            <?php endif; ?>
                            <?php if ($ocrError): ?>
                                <p><strong>OCR Error:</strong> <?= e($ocrError) ?></p>
                            <?php endif; ?>
                            <?php if ($ocrText !== ''): ?>
                                <details>
                                    <summary>Extracted Text</summary>
                                    <pre style="white-space: pre-wrap; margin-top: 8px;"><?= e($ocrText) ?></pre>
                                </details>
                            <?php endif; ?>
                            <?php if ($ocrMatches): ?>
                                <details>
                                    <summary>OCR Analysis Matches</summary>
                                    <ul>
                                        <?php foreach ($ocrMatches as $match): ?>
                                            <li><?= e(($match['severity'] ?? 'info') . ': ' . ($match['pattern'] ?? 'pattern') . ' - ' . ($match['description'] ?? '')) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </details>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($showDeletedImages): ?>
                            <form method="post" action="<?= e(base_url('actions/dashboard.php')) ?>" onsubmit="return confirm('Restore this image?');">
                                <input type="hidden" name="action" value="restore_image">
                                <input type="hidden" name="image_id" value="<?= e((string)$image['id']) ?>">
                                <input type="hidden" name="message_id" value="<?= e((string)$message['id']) ?>">
                                <button type="submit" class="btn ghost">Restore</button>
                            </form>
                        <?php else: ?>
                            <form method="post" action="<?= e(base_url('actions/dashboard.php')) ?>" onsubmit="return confirm('Delete this image?');">
                                <input type="hidden" name="action" value="delete_image">
                                <input type="hidden" name="image_id" value="<?= e((string)$image['id']) ?>">
                                <input type="hidden" name="message_id" value="<?= e((string)$message['id']) ?>">
                                <button type="submit" class="btn ghost">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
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
