<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$rules = [
    ['pattern' => 'send bank details', 'severity' => 'dangerous', 'description' => 'Requests sensitive banking information.'],
    ['pattern' => 'bursary allocated', 'severity' => 'suspicious', 'description' => 'Unverified bursary allocation message.'],
    ['pattern' => 'transaction was completed', 'severity' => 'safe', 'description' => 'Benign transaction status phrasing.'],
    ['pattern' => 'fees reversed', 'severity' => 'dangerous', 'description' => 'Fee reversal scam phrasing.'],
    ['pattern' => 'fees have been reversed', 'severity' => 'dangerous', 'description' => 'Fee reversal scam phrasing.'],
    ['pattern' => 'fees were reversed', 'severity' => 'dangerous', 'description' => 'Fee reversal scam phrasing.'],
    ['pattern' => 'urgent verification', 'severity' => 'suspicious', 'description' => 'Urgent verification prompt.'],
    ['pattern' => 'account suspended', 'severity' => 'suspicious', 'description' => 'Account suspension scare tactic.'],
    ['pattern' => 'click this link', 'severity' => 'suspicious', 'description' => 'Phishing call-to-action.'],
    ['pattern' => 'verify your account', 'severity' => 'suspicious', 'description' => 'Phishing account verification.'],
    ['pattern' => 'reset your password', 'severity' => 'suspicious', 'description' => 'Unsolicited password reset prompt.'],
    ['pattern' => 'cash prize', 'severity' => 'suspicious', 'description' => 'Prize/lottery lure.'],
    ['pattern' => 'lottery winner', 'severity' => 'suspicious', 'description' => 'Prize/lottery lure.'],
    ['pattern' => 'limited time offer', 'severity' => 'suspicious', 'description' => 'Pressure tactic.'],
    ['pattern' => 'student loan approved', 'severity' => 'suspicious', 'description' => 'Unverified loan approval.'],
    ['pattern' => 'scholarship approved', 'severity' => 'suspicious', 'description' => 'Unverified scholarship approval.'],
];

$inserted = 0;
$skipped = 0;

$stmt = $db->prepare('SELECT id FROM rules WHERE LOWER(pattern) = ? AND severity = ?');
$insert = $db->prepare('INSERT INTO rules (pattern, severity, description, active) VALUES (?, ?, ?, 1)');

foreach ($rules as $rule) {
    $pattern = trim($rule['pattern']);
    $severity = $rule['severity'];
    $description = $rule['description'];

    if ($pattern === '') {
        $skipped++;
        continue;
    }

    $stmt->execute([strtolower($pattern), $severity]);
    if ($stmt->fetchColumn()) {
        $skipped++;
        continue;
    }

    $insert->execute([$pattern, $severity, $description]);
    $inserted++;
}

echo "Rules inserted: {$inserted}\n";
echo "Rules skipped (already existed/empty): {$skipped}\n";
