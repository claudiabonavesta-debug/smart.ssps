<?php
function scan_message(PDO $db, string $subject, string $body): array
{
    $content = strtolower($subject . ' ' . $body);
    $stmt = $db->query('SELECT pattern, severity, description FROM rules WHERE active = 1');
    $matches = [];
    $risk = 0;
    foreach ($stmt as $rule) {
        $pattern = strtolower($rule['pattern']);
        if ($pattern !== '' && str_contains($content, $pattern)) {
            $matches[] = $rule;
            if ($rule['severity'] === 'dangerous') {
                $risk += 2;
            } else {
                $risk += 1;
            }
        }
    }

    $status = 'safe';
    if ($risk >= 3) {
        $status = 'dangerous';
    } elseif ($risk >= 1) {
        $status = 'suspicious';
    }

    return [
        'status' => $status,
        'risk_score' => $risk,
        'matches' => $matches,
    ];
}

function extract_links(string $text): array
{
    $pattern = '/https?:\/\/[^\s]+/i';
    preg_match_all($pattern, $text, $matches);
    return $matches[0] ?? [];
}
