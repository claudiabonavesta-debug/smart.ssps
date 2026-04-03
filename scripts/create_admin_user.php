<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Set admin credentials here.
$name = 'Mike';
$email = 'mike@admin.com';
$password = 'mike&claudia';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$id = $stmt->fetchColumn();

if ($id) {
    $update = $db->prepare('UPDATE users SET name = ?, password_hash = ?, role = ? WHERE id = ?');
    $update->execute([$name, $hash, 'admin', $id]);
    echo "Updated existing user to admin: {$email}\n";
    exit(0);
}

$insert = $db->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
$insert->execute([$name, $email, $hash, 'admin']);
echo "Created admin user: {$email}\n";
