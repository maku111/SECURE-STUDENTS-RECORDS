<?php
require_once __DIR__ . '/auth.php';
require_login();

$user = $_SESSION['user'];
$role = $user['role'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'add' && in_array($role, ['admin','receptionist'], true)) {
            $stmt = db()->prepare('INSERT INTO students (student_id, full_name, email, programme, year_of_study) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([
                trim($_POST['student_id'] ?? ''),
                trim($_POST['full_name'] ?? ''),
                trim($_POST['email'] ?? ''),
                trim($_POST['programme'] ?? ''),
                (int)($_POST['year_of_study'] ?? 0)
            ]);
            $message = 'Student registered successfully.';
        } elseif ($action === 'update' && $role === 'admin') {
            $stmt = db()->prepare('UPDATE students SET full_name = ?, email = ?, programme = ?, year_of_study = ? WHERE student_id = ?');
            $stmt->execute([
                trim($_POST['full_name'] ?? ''),
                trim($_POST['email'] ?? ''),
                trim($_POST['programme'] ?? ''),
                (int)($_POST['year_of_study'] ?? 0),
                trim($_POST['student_id'] ?? '')
            ]);
            $message = $stmt->rowCount() ? 'Student updated.' : 'No record changed. Check the student ID.';
        } elseif ($action === 'delete' && $role === 'admin') {
            $stmt = db()->prepare('DELETE FROM students WHERE student_id = ?');
            $stmt->execute([trim($_POST['student_id'] ?? '')]);
            $message = $stmt->rowCount() ? 'Student deleted.' : 'No matching student was found.';
        } else {
            http_response_code(403);
            $error = 'This role is not allowed to perform that operation.';
        }
    } catch (PDOException $ex) {
        // Do not expose SQL details to end users.
        $error = 'The operation could not be completed. Check the entered data or database permissions.';
    }
}

$students = db()->query('SELECT id, student_id, full_name, email, programme, year_of_study, created_at FROM students ORDER BY id DESC')->fetchAll();
$audit = [];
if ($role === 'admin') {
    $audit = db()->query('SELECT audit_id, student_id, action_type, performed_by, old_name, new_name, action_time FROM audit_logs ORDER BY audit_id DESC LIMIT 20')->fetchAll();
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Secure Student Records</title><link rel="stylesheet" href="style.css"></head>
<body><header class="topbar"><div><strong>Secure Student Records</strong><span class="tag">Database Security Prototype</span></div>
<div class="userbox"><?= e($user['username']) ?> · <?= e($role) ?> <a href="logout.php">Sign out</a></div></header>
<main class="container">
<section class="intro"><div><div class="eyebrow">BIT3360 · ADVANCED DATABASES</div><h1>Student records dashboard</h1><p class="muted">Role-based access control, prepared queries and database audit logging.</p></div>
<div class="role-card"><span class="muted">Signed in as</span><strong><?= e(ucfirst($role)) ?></strong><small><?= $role === 'admin' ? 'Manage student records and view audit history.' : ($role === 'receptionist' ? 'View and register student records.' : 'Read-only access to student records.') ?></small></div></section>
<?php if ($message): ?><div class="success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<?php if (in_array($role, ['admin','receptionist'], true)): ?>
<section class="panel"><h2>Register a student</h2>
<form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add">
<label>Student ID<input name="student_id" placeholder="ZUT009" required></label>
<label>Full name<input name="full_name" required></label><label>Email<input type="email" name="email" required></label>
<label>Programme<input name="programme" required></label><label>Year of study<input type="number" name="year_of_study" min="1" max="8" required></label>
<div class="form-action"><button type="submit">Register student</button></div></form></section>
<?php endif; ?>

<section class="panel"><div class="section-head"><h2>Student records</h2><span class="count"><?= count($students) ?> records</span></div>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Student ID</th><th>Name</th><th>Email</th><th>Programme</th><th>Year</th><?php if ($role === 'admin'): ?><th>Admin actions</th><?php endif; ?></tr></thead><tbody>
<?php foreach ($students as $s): ?><tr><td><?= (int)$s['id'] ?></td><td><?= e($s['student_id']) ?></td><td><?= e($s['full_name']) ?></td><td><?= e($s['email']) ?></td><td><?= e($s['programme']) ?></td><td><?= (int)$s['year_of_study'] ?></td>
<?php if ($role === 'admin'): ?><td class="actions">
<details><summary>Edit</summary><form method="post" class="edit-form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="student_id" value="<?= e($s['student_id']) ?>"><label>Name<input name="full_name" value="<?= e($s['full_name']) ?>" required></label><label>Email<input type="email" name="email" value="<?= e($s['email']) ?>" required></label><label>Programme<input name="programme" value="<?= e($s['programme']) ?>" required></label><label>Year<input type="number" min="1" max="8" name="year_of_study" value="<?= (int)$s['year_of_study'] ?>" required></label><button class="secondary" type="submit">Save changes</button></form></details>
<form method="post" class="inline-form" onsubmit="return confirm('Delete this student record?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="student_id" value="<?= e($s['student_id']) ?>"><button class="danger" type="submit">Delete</button></form>
</td><?php endif; ?></tr><?php endforeach; ?>
<?php if (!$students): ?><tr><td colspan="7">No student records found.</td></tr><?php endif; ?>
</tbody></table></div>
<?php if ($role === 'admin'): ?><p class="tiny">The demonstration update button submits the current values to show the protected UPDATE route. The SQL is parameterised.</p><?php endif; ?>
</section>

<?php if ($role === 'admin'): ?><section class="panel"><h2>Recent audit activity</h2><div class="table-wrap"><table><thead><tr><th>Audit ID</th><th>Student</th><th>Action</th><th>Database account</th><th>Old name</th><th>New name</th><th>Time</th></tr></thead><tbody>
<?php foreach ($audit as $a): ?><tr><td><?= (int)$a['audit_id'] ?></td><td><?= e($a['student_id']) ?></td><td><span class="tag"><?= e($a['action_type']) ?></span></td><td><?= e($a['performed_by']) ?></td><td><?= e($a['old_name']) ?></td><td><?= e($a['new_name']) ?></td><td><?= e($a['action_time']) ?></td></tr><?php endforeach; ?>
<?php if (!$audit): ?><tr><td colspan="7">No audit entries yet.</td></tr><?php endif; ?>
</tbody></table></div></section><?php endif; ?>
<footer>Educational demonstration only · Use sample data · Not configured for public deployment.</footer>
</main></body></html>
