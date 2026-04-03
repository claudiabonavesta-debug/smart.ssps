<?php
require_once __DIR__ . '/../includes/bootstrap.php';

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h3>Login</h3>
    <form method="post" action="<?= e(base_url('actions/login.php')) ?>" autocomplete="off">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required autocomplete="new-password">
        </div>
        <button type="submit">Login</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
