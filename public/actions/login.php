<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/php/public/login.php');
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (login($db, $email, $password)) {
    set_flash('success', 'Welcome back.');
    redirect('/php/public/dashboard.php');
}

set_flash('error', 'Invalid credentials.');
redirect('/php/public/login.php');
