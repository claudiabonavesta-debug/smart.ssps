<?php
$config = require __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/ImageScanner.php';

$settings = ocr_settings($config['ocr'] ?? []);
$binary = find_tesseract_binary($settings);

echo "== OCR Check ==\n";
echo 'OCR enabled: ' . ($settings['enabled'] ? 'yes' : 'no') . "\n";
echo 'Mode: ' . $settings['mode'] . "\n";
echo 'Language: ' . $settings['language'] . "\n";
echo 'PSM modes: ' . implode(', ', $settings['psm_modes']) . "\n";
echo 'Preprocess: ' . ($settings['preprocess'] ? 'yes' : 'no') . "\n";
if (!empty($settings['library_url'])) {
    echo 'Browser OCR library: ' . $settings['library_url'] . "\n";
}
if (!empty($settings['fallback_library_url'])) {
    echo 'Browser OCR fallback library: ' . $settings['fallback_library_url'] . "\n";
}
if (!empty($settings['worker_url'])) {
    echo 'Browser OCR worker: ' . $settings['worker_url'] . "\n";
}
if (!empty($settings['fallback_worker_url'])) {
    echo 'Browser OCR fallback worker: ' . $settings['fallback_worker_url'] . "\n";
}
if (!empty($settings['core_path'])) {
    echo 'Browser OCR core path: ' . $settings['core_path'] . "\n";
}
if (!empty($settings['fallback_core_path'])) {
    echo 'Browser OCR fallback core path: ' . $settings['fallback_core_path'] . "\n";
}
if (!empty($settings['lang_path'])) {
    echo 'Browser OCR language path: ' . $settings['lang_path'] . "\n";
}
if (!empty($settings['language_data_url'])) {
    echo 'Browser OCR embedded language data: ' . $settings['language_data_url'] . "\n";
}
if (!empty($settings['fallback_lang_path'])) {
    echo 'Browser OCR fallback language path: ' . $settings['fallback_lang_path'] . "\n";
}
echo 'External OCR enabled: ' . (!empty($settings['external_enabled']) ? 'yes' : 'no') . "\n";
if (!empty($settings['external_provider'])) {
    echo 'External OCR provider: ' . $settings['external_provider'] . "\n";
}
if (!empty($settings['external_endpoint'])) {
    echo 'External OCR endpoint: ' . $settings['external_endpoint'] . "\n";
}
if (!empty($settings['external_api_key'])) {
    $maskedKey = strlen($settings['external_api_key']) > 4
        ? substr($settings['external_api_key'], 0, 2) . str_repeat('*', max(0, strlen($settings['external_api_key']) - 4)) . substr($settings['external_api_key'], -2)
        : str_repeat('*', strlen($settings['external_api_key']));
    echo 'External OCR API key: ' . $maskedKey . "\n";
}
if (!empty($settings['external_engine'])) {
    echo 'External OCR engine: ' . $settings['external_engine'] . "\n";
}
if (!empty($settings['external_timeout'])) {
    echo 'External OCR timeout: ' . $settings['external_timeout'] . "s\n";
}
if (!empty($settings['external_max_bytes'])) {
    echo 'External OCR max bytes: ' . $settings['external_max_bytes'] . "\n";
}
echo 'cURL available: ' . (function_exists('curl_init') ? 'yes' : 'no') . "\n";
echo 'allow_url_fopen: ' . (filter_var(ini_get('allow_url_fopen'), FILTER_VALIDATE_BOOLEAN) ? 'yes' : 'no') . "\n";

if ($settings['mode'] === 'browser') {
    echo "Server binary not required in browser mode.\n";
    exit(0);
}

echo 'exec() available: ' . (function_exists('exec') ? 'yes' : 'no') . "\n";

if (!$binary) {
    echo "Tesseract binary: not found\n";
    exit(1);
}

echo 'Tesseract binary: ' . $binary . "\n";

$output = [];
$code = 1;
@exec('"' . trim($binary, '"') . '" --version 2>&1', $output, $code);
if ($code !== 0 || !$output) {
    echo "Tesseract version: failed to read\n";
    exit(1);
}

echo 'Tesseract version: ' . trim($output[0]) . "\n";
exit(0);
