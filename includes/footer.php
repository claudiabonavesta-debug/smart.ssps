</main>
<footer class="site-footer">
    <div class="footer-brand">
        <span class="footer-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M12 3l7 4v5c0 5-3.2 7.8-7 9-3.8-1.2-7-4-7-9V7l7-4z" fill="none" stroke="currentColor" stroke-width="2"/>
            </svg>
        </span>
        <span>SSPS</span>
    </div>
    <div>Smart Scam Prevention System for Students</div>
    <div class="footer-sub">Built for awareness, reporting, and protection.</div>
</footer>
<?php
$animPath = __DIR__ . '/../public/assets/js/animations.js';
$animVersion = file_exists($animPath) ? (string)filemtime($animPath) : '1';
$ocrPath = __DIR__ . '/../public/assets/js/image-ocr.js';
$ocrVersion = file_exists($ocrPath) ? (string)filemtime($ocrPath) : '1';
$ocrConfig = $config['ocr'] ?? [];
$ocrMode = strtolower((string)($ocrConfig['mode'] ?? 'browser'));
$ocrLibraryUrl = trim((string)($ocrConfig['library_url'] ?? ''));
$ocrLibrarySrc = asset_url($ocrLibraryUrl);
$ocrLanguageDataUrl = trim((string)($ocrConfig['language_data_url'] ?? ''));
$ocrLanguageDataSrc = asset_url($ocrLanguageDataUrl);
$ocrFallbackLibraryUrl = trim((string)($ocrConfig['fallback_library_url'] ?? ''));
$ocrFallbackLibrarySrc = asset_url($ocrFallbackLibraryUrl);
$ocrLibraryOnError = '';
if ($ocrFallbackLibrarySrc !== '' && $ocrFallbackLibrarySrc !== $ocrLibrarySrc) {
    $ocrLibraryOnError = 'this.onerror=null;this.src=' . json_encode($ocrFallbackLibrarySrc, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';';
}
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$shouldLoadBrowserOcr = !empty($ocrConfig['enabled'])
    && in_array($ocrMode, ['browser', 'auto'], true)
    && $currentScript === 'dashboard.php';
?>
<?php if ($shouldLoadBrowserOcr && $ocrLibrarySrc !== ''): ?>
<script src="<?= e($ocrLibrarySrc) ?>"<?= $ocrLibraryOnError !== '' ? ' onerror="' . e($ocrLibraryOnError) . '"' : '' ?>></script>
<?php endif; ?>
<?php if ($shouldLoadBrowserOcr && $ocrLanguageDataSrc !== ''): ?>
<script src="<?= e($ocrLanguageDataSrc) ?>"></script>
<?php endif; ?>
<?php if ($shouldLoadBrowserOcr): ?>
<script src="<?= e(base_url('assets/js/image-ocr.js')) ?>?v=<?= e($ocrVersion) ?>"></script>
<?php endif; ?>
<script src="<?= e(base_url('assets/js/animations.js')) ?>?v=<?= e($animVersion) ?>"></script>
</body>
</html>
