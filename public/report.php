<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h3>Report a Scam</h3>
    <form method="post" action="<?= e(base_url('actions/report.php')) ?>">
        <div class="form-group">
            <label>Type</label>
            <select name="type">
                <option value="email">Email</option>
                <option value="sms">SMS</option>
                <option value="call">Call</option>
                <option value="website">Website</option>
            </select>
        </div>
        <div class="form-group">
            <label>Scam Description, Link or Phone Number</label>
            <textarea name="content" rows="5" required></textarea>
        </div>
        <button type="submit">Submit Report</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
