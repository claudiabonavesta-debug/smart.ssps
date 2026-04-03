<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/ScamDetector.php';
require_login();

$user = current_user();

$showDeleted = ($_GET['show'] ?? '') === 'deleted';
if ($showDeleted) {
    $stmt = $db->prepare('SELECT * FROM messages WHERE user_id = ? AND deleted_at IS NOT NULL ORDER BY id DESC');
} else {
    $stmt = $db->prepare('SELECT * FROM messages WHERE user_id = ? AND deleted_at IS NULL ORDER BY id DESC');
}
$stmt->execute([$user['id']]);
$messages = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';

$ocrSettings = $config['ocr'] ?? [];
$ocrMode = strtolower((string)($ocrSettings['mode'] ?? 'browser'));
$ocrLanguage = (string)($ocrSettings['language'] ?? 'eng');
$browserOcrEnabled = !empty($ocrSettings['enabled']) && in_array($ocrMode, ['browser', 'auto'], true);
$ocrWorkerUrl = asset_url((string)($ocrSettings['worker_url'] ?? ''));
$ocrFallbackWorkerUrl = asset_url((string)($ocrSettings['fallback_worker_url'] ?? ''));
$ocrCorePath = asset_url((string)($ocrSettings['core_path'] ?? ''));
$ocrFallbackCorePath = asset_url((string)($ocrSettings['fallback_core_path'] ?? ''));
$ocrLangPath = asset_url((string)($ocrSettings['lang_path'] ?? ''));
$ocrLanguageDataUrl = asset_url((string)($ocrSettings['language_data_url'] ?? ''));
$ocrFallbackLangPath = asset_url((string)($ocrSettings['fallback_lang_path'] ?? ''));
?>
<div class="card">
    <h3>Incoming Messages</h3>
    <p>Simulate incoming messages to see scam detection and safety warnings.</p>
    <form
        method="post"
        action="<?= e(base_url('actions/dashboard.php')) ?>"
        enctype="multipart/form-data"
        data-ocr-form="<?= $browserOcrEnabled ? '1' : '0' ?>"
        data-ocr-language="<?= e($ocrLanguage) ?>"
        data-ocr-mode="<?= e($ocrMode) ?>"
        data-ocr-worker-url="<?= e($ocrWorkerUrl) ?>"
        data-ocr-fallback-worker-url="<?= e($ocrFallbackWorkerUrl) ?>"
        data-ocr-core-path="<?= e($ocrCorePath) ?>"
        data-ocr-fallback-core-path="<?= e($ocrFallbackCorePath) ?>"
        data-ocr-lang-path="<?= e($ocrLangPath) ?>"
        data-ocr-language-data-url="<?= e($ocrLanguageDataUrl) ?>"
        data-ocr-fallback-lang-path="<?= e($ocrFallbackLangPath) ?>"
    >
        <input type="hidden" name="action" value="add_message">
        <input type="hidden" name="images_ocr_payload" value="" data-ocr-payload>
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
        <div class="form-group">
            <label>Attach Images (optional)</label>
            <input type="file" name="images[]" accept="image/*" multiple data-ocr-input>
            <small>Supported: JPG, PNG, GIF, WEBP. Max 5MB per image.</small>
            <div class="ocr-panel" data-ocr-panel hidden aria-live="polite">
                <strong class="ocr-summary" data-ocr-summary>Browser OCR is idle.</strong>
                <div class="ocr-log" data-ocr-log></div>
            </div>
            <noscript>
                <small>JavaScript is required for deployment-friendly browser OCR.</small>
            </noscript>
        </div>
        <button type="submit">Scan Message</button>
    </form>
</div>

<div class="card">
    <h3>Your Inbox</h3>
    <div style="margin-bottom: 12px;">
        <?php if ($showDeleted): ?>
            <a class="btn ghost" href="<?= e(base_url('dashboard.php')) ?>">View Active Messages</a>
        <?php else: ?>
            <a class="btn ghost" href="<?= e(base_url('dashboard.php')) ?>?show=deleted">View Deleted Messages</a>
        <?php endif; ?>
    </div>
    <form method="post" action="<?= e(base_url('actions/dashboard.php')) ?>" onsubmit="return confirm('Apply this action to selected messages?');">
        <input type="hidden" name="action" value="bulk_action">
        <div style="display:flex; gap:10px; align-items:center; margin-bottom: 12px; flex-wrap: wrap;">
            <select name="bulk_action" required>
                <?php if ($showDeleted): ?>
                    <option value="restore">Restore Selected</option>
                    <option value="delete">Delete Selected</option>
                <?php else: ?>
                    <option value="delete">Delete Selected</option>
                    <option value="restore">Restore Selected</option>
                <?php endif; ?>
            </select>
            <button type="submit" class="btn ghost">Apply</button>
        </div>
    <table class="table">
        <thead>
            <tr>
                <th>Select</th>
                <th>Sender</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Risk Score</th>
                <th>Actions</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($messages as $msg): ?>
            <tr>
                <td><input type="checkbox" name="message_ids[]" value="<?= e((string)$msg['id']) ?>"></td>
                <td><?= e($msg['sender']) ?></td>
                <td><?= e($msg['subject']) ?></td>
                <td><span class="badge <?= e($msg['status']) ?>"><?= e($msg['status']) ?></span></td>
                <td><?= e((string)$msg['risk_score']) ?></td>
                <td><a class="btn" href="<?= e(base_url('message_view.php')) ?>?id=<?= e((string)$msg['id']) ?><?= $showDeleted ? '&show_deleted=1' : '' ?>">View</a></td>
                <td>
                    <?php if ($showDeleted): ?>
                        <form method="post" action="<?= e(base_url('actions/dashboard.php')) ?>" onsubmit="return confirm('Restore this message?');">
                            <input type="hidden" name="action" value="restore_message">
                            <input type="hidden" name="message_id" value="<?= e((string)$msg['id']) ?>">
                            <button type="submit" class="btn ghost">Restore</button>
                        </form>
                    <?php else: ?>
                        <form method="post" action="<?= e(base_url('actions/dashboard.php')) ?>" onsubmit="return confirm('Delete this message and its images?');">
                            <input type="hidden" name="action" value="delete_message">
                            <input type="hidden" name="message_id" value="<?= e((string)$msg['id']) ?>">
                            <button type="submit" class="btn ghost">Delete</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
