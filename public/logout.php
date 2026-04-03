<?php
require_once __DIR__ . '/../includes/bootstrap.php';
logout();
set_flash('success', 'Logged out.');
redirect(base_url('index.php'));
