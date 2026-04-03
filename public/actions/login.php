<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('login.php'));
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (login($db, $email, $password)) {
    set_flash('success', 'Welcome back.');
    redirect(base_url('dashboard.php'));
}

set_flash('error', 'Invalid credentials.');
redirect(base_url('login.php'));
