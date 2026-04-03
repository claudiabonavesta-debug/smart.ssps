<?php
require_once __DIR__ . '/../includes/bootstrap.php';

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h3>Sign Up</h3>
    <form method="post" action="<?= e(base_url('actions/signup.php')) ?>">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Create Account</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
