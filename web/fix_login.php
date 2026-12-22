<?php
require_once __DIR__ . '/config/db.php';

$pdo = getDB();

$adminHash = password_hash('admin123', PASSWORD_BCRYPT);
$opHash    = password_hash('operator123', PASSWORD_BCRYPT);

$pdo->prepare("UPDATE users SET password_hash = ? WHERE username = 'admin'")->execute([$adminHash]);
$pdo->prepare("UPDATE users SET password_hash = ? WHERE username = 'operator1'")->execute([$opHash]);

echo "<h3>Passwords updated successfully!</h3>";
echo "<p>Admin: <b>admin</b> / <b>admin123</b></p>";
echo "<p>Operator: <b>operator1</b> / <b>operator123</b></p>";
echo "<p><a href='index.php'>Go to Login</a></p>";
echo "<p style='color:red;'>Note: Please delete fix_login.php after logging in.</p>";
