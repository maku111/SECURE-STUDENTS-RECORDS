<?php
// Run once in the browser after setup.sql: http://localhost/secure_student_prototype/setup_users.php
require_once __DIR__ . '/config.php';

$demo = [
    ['admin_demo', 'AdminDemo#2026!', 'admin'],
    ['reception_demo', 'ReceptionDemo#2026!', 'receptionist'],
    ['student_demo', 'StudentDemo#2026!', 'student'],
];

$stmt = db()->prepare('INSERT INTO app_users (username, password_hash, role) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role = VALUES(role)');
foreach ($demo as [$username, $password, $role]) {
    $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);
}
echo '<h2>Demo accounts created/updated successfully.</h2><p>Now DELETE setup_users.php from the project folder.</p><ul>';
foreach ($demo as [$username, $password, $role]) {
    echo '<li>' . htmlspecialchars($role) . ': <b>' . htmlspecialchars($username) . '</b> / <b>' . htmlspecialchars($password) . '</b></li>';
}
echo '</ul><p>Do not use these demonstration passwords outside your local assignment.</p>';
