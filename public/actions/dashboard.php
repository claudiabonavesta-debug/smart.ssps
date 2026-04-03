<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../app/ScamDetector.php';
require_once __DIR__ . '/../../app/ImageScanner.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('dashboard.php'));
}

$action = $_POST['action'] ?? '';
if (!in_array($action, ['add_message', 'delete_message', 'delete_image', 'restore_message', 'restore_image', 'bulk_action'], true)) {
    redirect(base_url('dashboard.php'));
}

if ($action === 'delete_message') {
    $id = (int)($_POST['message_id'] ?? 0);
    $user = current_user();
    if (!$id) {
        set_flash('error', 'Message not found.');
        redirect(base_url('dashboard.php'));
    }

    $stmt = $db->prepare('SELECT id FROM messages WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $user['id']]);
    if (!$stmt->fetch()) {
        set_flash('error', 'Message not found.');
        redirect(base_url('dashboard.php'));
    }

    $del = $db->prepare('UPDATE messages SET deleted_at = NOW() WHERE id = ? AND user_id = ?');
    $del->execute([$id, $user['id']]);

    set_flash('success', 'Message deleted.');
    redirect(base_url('dashboard.php'));
}

if ($action === 'restore_message') {
    $id = (int)($_POST['message_id'] ?? 0);
    $user = current_user();
    if (!$id) {
        set_flash('error', 'Message not found.');
        redirect(base_url('dashboard.php'));
    }

    $restore = $db->prepare('UPDATE messages SET deleted_at = NULL WHERE id = ? AND user_id = ?');
    $restore->execute([$id, $user['id']]);

    set_flash('success', 'Message restored.');
    redirect(base_url('dashboard.php') . '?show=deleted');
}

if ($action === 'delete_image') {
    $imageId = (int)($_POST['image_id'] ?? 0);
    $messageId = (int)($_POST['message_id'] ?? 0);
    $user = current_user();
    if (!table_exists($db, 'message_images')) {
        set_flash('error', 'Image deletion is not available yet.');
        redirect(base_url('dashboard.php'));
    }
    if (!$imageId) {
        set_flash('error', 'Image not found.');
        redirect(base_url('dashboard.php'));
    }

    $stmt = $db->prepare('SELECT mi.id, mi.stored_name, mi.message_id FROM message_images mi JOIN messages m ON mi.message_id = m.id WHERE mi.id = ? AND m.user_id = ?');
    $stmt->execute([$imageId, $user['id']]);
    $row = $stmt->fetch();
    if (!$row) {
        set_flash('error', 'Image not found.');
        redirect(base_url('dashboard.php'));
    }

    $del = $db->prepare('UPDATE message_images SET deleted_at = NOW() WHERE id = ?');
    $del->execute([$imageId]);

    set_flash('success', 'Image deleted.');
    if ($messageId) {
        redirect(base_url('message_view.php') . '?id=' . $messageId);
    }
    redirect(base_url('dashboard.php'));
}

if ($action === 'restore_image') {
    $imageId = (int)($_POST['image_id'] ?? 0);
    $messageId = (int)($_POST['message_id'] ?? 0);
    $user = current_user();
    if (!table_exists($db, 'message_images')) {
        set_flash('error', 'Image restore is not available yet.');
        redirect(base_url('dashboard.php'));
    }
    if (!$imageId) {
        set_flash('error', 'Image not found.');
        redirect(base_url('dashboard.php'));
    }

    $stmt = $db->prepare('SELECT mi.id FROM message_images mi JOIN messages m ON mi.message_id = m.id WHERE mi.id = ? AND m.user_id = ?');
    $stmt->execute([$imageId, $user['id']]);
    if (!$stmt->fetch()) {
        set_flash('error', 'Image not found.');
        redirect(base_url('dashboard.php'));
    }

    $restore = $db->prepare('UPDATE message_images SET deleted_at = NULL WHERE id = ?');
    $restore->execute([$imageId]);

    set_flash('success', 'Image restored.');
    if ($messageId) {
        redirect(base_url('message_view.php') . '?id=' . $messageId . '&show_deleted=1');
    }
    redirect(base_url('dashboard.php'));
}

if ($action === 'bulk_action') {
    $bulkAction = $_POST['bulk_action'] ?? '';
    $ids = $_POST['message_ids'] ?? [];
    $user = current_user();

    if (!is_array($ids) || !$ids) {
        set_flash('error', 'Select at least one message.');
        redirect(base_url('dashboard.php'));
    }

    $messageIds = array_values(array_filter(array_map('intval', $ids)));
    if (!$messageIds) {
        set_flash('error', 'Select at least one message.');
        redirect(base_url('dashboard.php'));
    }

    $placeholders = implode(',', array_fill(0, count($messageIds), '?'));
    $params = array_merge([$user['id']], $messageIds);

    if ($bulkAction === 'delete') {
        $stmt = $db->prepare("UPDATE messages SET deleted_at = NOW() WHERE user_id = ? AND id IN ($placeholders)");
        $stmt->execute($params);
        set_flash('success', 'Selected messages deleted.');
        redirect(base_url('dashboard.php'));
    }

    if ($bulkAction === 'restore') {
        $stmt = $db->prepare("UPDATE messages SET deleted_at = NULL WHERE user_id = ? AND id IN ($placeholders)");
        $stmt->execute($params);
        set_flash('success', 'Selected messages restored.');
        redirect(base_url('dashboard.php') . '?show=deleted');
    }

    set_flash('error', 'Choose a valid bulk action.');
    redirect(base_url('dashboard.php'));
}

$sender = trim($_POST['sender'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$body = trim($_POST['body'] ?? '');

if (!$sender || !$subject || !$body) {
    set_flash('error', 'Please provide sender, subject, and message content.');
    redirect(base_url('dashboard.php'));
}

$user = current_user();
$scan = scan_message($db, $subject, $body);
$links = extract_links($body);
$linkPreview = json_encode($links, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
if ($linkPreview === false) {
    $linkPreview = '[]';
}

$stmt = $db->prepare('INSERT INTO messages (user_id, sender, subject, body, status, risk_score, link_preview) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$user['id'], $sender, $subject, $body, $scan['status'], $scan['risk_score'], $linkPreview]);
$messageId = (int)$db->lastInsertId();

$uploaded = 0;
$skipped = 0;
$uploadErrors = [];
$ocrWarnings = [];
$imageOcrPayloads = [];

$rawImageOcrPayload = $_POST['images_ocr_payload'] ?? '';
if (is_string($rawImageOcrPayload) && trim($rawImageOcrPayload) !== '') {
    $decodedImageOcrPayload = json_decode($rawImageOcrPayload, true);
    if (is_array($decodedImageOcrPayload)) {
        foreach ($decodedImageOcrPayload as $ocrItem) {
            if (!is_array($ocrItem) || !isset($ocrItem['index'])) {
                continue;
            }
            $imageOcrPayloads[(int)$ocrItem['index']] = $ocrItem;
        }
    }
}

$files = $_FILES['images'] ?? null;
$imageTableReady = table_exists($db, 'message_images');
if ($files && is_array($files['name']) && $imageTableReady) {
    $uploadDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    $finfo = class_exists('finfo') ? new finfo(FILEINFO_MIME_TYPE) : null;
    $imgStmt = $db->prepare('INSERT INTO message_images (message_id, stored_name, original_name, mime, size, status, risk_score, issues, details) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $count = count($files['name']);
    for ($i = 0; $i < $count; $i++) {
        $name = $files['name'][$i] ?? '';
        $tmp = $files['tmp_name'][$i] ?? '';
        $error = $files['error'][$i] ?? UPLOAD_ERR_NO_FILE;
        $size = (int)($files['size'][$i] ?? 0);

        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) {
            $skipped++;
            continue;
        }
        if ($size > 5 * 1024 * 1024) {
            $skipped++;
            continue;
        }

        $mime = '';
        if ($finfo) {
            $mime = $finfo->file($tmp) ?: '';
        } elseif (function_exists('mime_content_type')) {
            $mime = mime_content_type($tmp) ?: '';
        }
        if (!isset($allowed[$mime])) {
            $skipped++;
            continue;
        }

        $safeName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $dest = $uploadDir . '/' . $safeName;
        if (!move_uploaded_file($tmp, $dest)) {
            $skipped++;
            continue;
        }

        try {
            $imageScan = scan_image_file($db, $dest, $name, $mime, $size, $config['ocr'] ?? [], $imageOcrPayloads[$i] ?? null);
            $issues = json_encode($imageScan['issues'], JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
            $details = json_encode($imageScan['details'], JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);

            $imgStmt->execute([$messageId, $safeName, $name, $mime, $size, $imageScan['status'], $imageScan['risk_score'], $issues, $details]);
            $ocrError = trim((string)($imageScan['details']['ocr_error'] ?? ''));
            if ($ocrError !== '' && !in_array($ocrError, $ocrWarnings, true)) {
                $ocrWarnings[] = $ocrError;
            }
            $uploaded++;
        } catch (Throwable $e) {
            $skipped++;
            $uploadErrors[] = $name !== '' ? $name : 'an attached image';
            error_log(sprintf(
                'Image scan failed for message %d (%s): %s in %s:%d',
                $messageId,
                $name !== '' ? $name : 'unnamed image',
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            ));
            if (is_file($dest)) {
                @unlink($dest);
            }
        }
    }
}

$successMsg = 'Message scanned and added to your inbox.';
if ($uploaded > 0 || $skipped > 0) {
    $parts = [];
    if ($uploaded > 0) {
        $parts[] = "$uploaded image(s) scanned.";
    }
    if ($skipped > 0) {
        $parts[] = "$skipped image(s) skipped.";
    }
    $successMsg .= ' ' . implode(' ', $parts);
}
if ($files && is_array($files['name']) && !$imageTableReady) {
    $successMsg .= ' Image scanning is unavailable until the message_images table is created.';
}
if ($uploadErrors) {
    set_flash('error', 'Some images could not be scanned and were skipped. Check the server error log for details.');
} elseif ($ocrWarnings) {
    set_flash('error', 'Image OCR is not fully available: ' . implode(' ', $ocrWarnings));
}
set_flash('success', $successMsg);
redirect(base_url('dashboard.php'));
