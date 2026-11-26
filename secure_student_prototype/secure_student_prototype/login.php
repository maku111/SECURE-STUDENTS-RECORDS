<?php
require_once __DIR__ . '/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Prepared statement: user input is data, never SQL code.
    $stmt = db()->prepare('SELECT id, username, password_hash, role FROM app_users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid username or password.';
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Secure Student Records | Sign in</title><link rel="stylesheet" href="style.css"></head>
<body><main class="login-wrap"><section class="panel">
<div class="eyebrow">BIT3360 · DATABASE SECURITY</div><h1>Secure Student Records</h1>
<p class="muted">Sign in using one of the demonstration accounts.</p>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" autocomplete="off">
<label>Username<input name="username" required autofocus></label>
<label>Password<input type="password" name="password" required></label>
<button type="submit">Sign in</button>
</form><p class="tiny">Passwords are verified using PHP password hashing. Login queries use PDO prepared statements.</p>
</section></main></body></html>
