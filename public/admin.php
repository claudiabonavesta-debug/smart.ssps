<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$users = $db->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
$reports = $db->query('SELECT r.*, u.name AS reporter FROM reports r JOIN users u ON r.user_id = u.id ORDER BY r.id DESC')->fetchAll();
$rules = $db->query('SELECT * FROM rules ORDER BY id DESC')->fetchAll();
$alerts = $db->query('SELECT * FROM alerts ORDER BY id DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h3>Users</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['role']) ?></td>
                <td><?= e($u['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="card">
    <h3>Scam Reports</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Reporter</th>
                <th>Type</th>
                <th>Content</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($reports as $report): ?>
            <tr>
                <td><?= e($report['reporter']) ?></td>
                <td><?= e($report['type']) ?></td>
                <td><?= e($report['content']) ?></td>
                <td><?= e($report['status']) ?></td>
                <td>
                    <form method="post" action="/php/public/actions/admin.php" style="display:flex; gap:8px;">
                        <input type="hidden" name="action" value="update_report">
                        <input type="hidden" name="report_id" value="<?= e((string)$report['id']) ?>">
                        <select name="status">
                            <option value="pending">pending</option>
                            <option value="reviewed">reviewed</option>
                            <option value="resolved">resolved</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="card">
    <h3>Detection Rules</h3>
    <form method="post" action="/php/public/actions/admin.php">
        <input type="hidden" name="action" value="add_rule">
        <div class="form-group">
            <label>Pattern (keyword or phrase)</label>
            <input type="text" name="pattern" required>
        </div>
        <div class="form-group">
            <label>Severity</label>
            <select name="severity">
                <option value="suspicious">suspicious</option>
                <option value="dangerous">dangerous</option>
            </select>
        </div>
        <div class="form-group">
            <label>Description</label>
            <input type="text" name="description">
        </div>
        <button type="submit">Add Rule</button>
    </form>
    <table class="table">
        <thead>
            <tr>
                <th>Pattern</th>
                <th>Severity</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rules as $rule): ?>
            <tr>
                <td><?= e($rule['pattern']) ?></td>
                <td><?= e($rule['severity']) ?></td>
                <td><?= e($rule['description']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="card">
    <h3>Publish Alert</h3>
    <form method="post" action="/php/public/actions/admin.php">
        <input type="hidden" name="action" value="add_alert">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>Details</label>
            <textarea name="body" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label>Level</label>
            <select name="level">
                <option value="suspicious">suspicious</option>
                <option value="dangerous">dangerous</option>
                <option value="safe">safe</option>
            </select>
        </div>
        <button type="submit">Publish</button>
    </form>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Level</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($alerts as $alert): ?>
            <tr>
                <td><?= e($alert['title']) ?></td>
                <td><?= e($alert['level']) ?></td>
                <td><?= e($alert['body']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Block Suspicious Contact</h3>
    <form method="post" action="/php/public/actions/admin.php">
        <input type="hidden" name="action" value="block_contact">
        <div class="form-group">
            <label>Email or Phone</label>
            <input type="text" name="contact" required>
        </div>
        <div class="form-group">
            <label>Reason</label>
            <input type="text" name="reason">
        </div>
        <button type="submit">Block</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
