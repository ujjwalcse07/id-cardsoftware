<?php
require_once __DIR__ . '/includes/helpers.php';

if (!empty($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    header('Location: ' . ($role === 'admin' ? 'admin.php' : 'operator.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT id, name, username, password_hash, role, phone, is_active FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            if ((int)$user['is_active'] === 1) {
                unset($user['password_hash']);
                $_SESSION['user'] = $user;
                header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'operator.php'));
                exit;
            } else {
                $error = 'Your account is deactivated. Please contact Admin.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <h2><?= APP_NAME ?></h2>
        <p style="color: var(--muted-text); margin-bottom: 20px; font-size: 0.9rem;">
            Sign in as Admin or Operator
        </p>

        <?php if ($error): ?>
            <div style="background:#FEE2E2; color:#DC2626; padding:10px; border-radius:6px; margin-bottom:14px; font-size:0.9rem;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username / Operator ID</label>
                <input type="text" name="username" class="form-control" required placeholder="e.g. admin or operator1">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-blue" style="width: 100%; margin-top: 8px;">Login</button>
        </form>
    </div>
</body>
</html>
