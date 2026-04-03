<?php
$config = require __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

try {
    $db = db_connect($config['db']);
} catch (Throwable $e) {
    error_log($e->__toString());
    http_response_code(500);

    $message = 'Database connection failed. Import db/schema.sql and db/seed.sql, or update config/config.php with the correct MySQL database settings.';
    $details = $e->getMessage();

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $message . PHP_EOL);
        fwrite(STDERR, 'Details: ' . $details . PHP_EOL);
        exit(1);
    }
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setup Error</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f6f7fb;
            color: #1f2937;
        }
        .setup-error {
            max-width: 720px;
            margin: 72px auto;
            padding: 32px;
            background: #fff;
            border: 1px solid #dbe3f0;
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }
        h1 {
            margin-top: 0;
        }
        code {
            background: #eef2ff;
            padding: 2px 6px;
            border-radius: 6px;
        }
        p:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <main class="setup-error">
        <h1>Application Setup Error</h1>
        <p><?= e($message) ?></p>
        <p>Current error: <code><?= e($details) ?></code></p>
    </main>
</body>
</html>
    <?php
    exit;
}
