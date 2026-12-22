<?php
require_once __DIR__ . '/includes/helpers.php';

if (!empty($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    header('Location: ' . ($role === 'admin' ? 'admin.php' : 'operator.php'));
    exit;
}

$error = '';
$openLogin = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $openLogin = true;
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        $pdo = getDB();
        ensureSchema($pdo);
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
    <title><?= APP_NAME ?> — Smart School ID Card Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #1E3A8A 0%, #0F172A 100%);
            color: #fff;
            padding: 72px 24px;
            text-align: center;
        }
        .hero h1 { font-size: 2.6rem; font-weight: 800; margin-bottom: 14px; letter-spacing: -0.5px; }
        .hero p { max-width: 680px; margin: 0 auto 28px; color: #CBD5E1; font-size: 1.08rem; }
        .feature-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--blue-primary);
            border-radius: 12px;
            padding: 22px;
            transition: transform 0.2s;
        }
        .feature-card:hover { transform: translateY(-4px); }
        .feature-card h3 { color: var(--blue-primary); margin-bottom: 8px; }
        footer.site-footer {
            background: #0F172A;
            color: #CBD5E1;
            text-align: center;
            padding: 26px 16px;
            margin-top: 50px;
            font-size: 0.92rem;
        }
        footer.site-footer a { color: #60A5FA; text-decoration: none; font-weight: 600; }
        footer.site-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="brand"><?= APP_NAME ?></div>
        <div class="nav-right">
            <a href="#features" style="color:#E2E8F0; text-decoration:none; font-weight:600;">Features</a>
            <button class="btn btn-red" onclick="openLoginModal()">Portal Login</button>
        </div>
    </nav>

    <section class="hero">
        <h1>Smart School ID Card Software</h1>
        <p>
            Manage schools, capture live student photos from Web &amp; Native Android App, design custom ID card layouts,
            verify entries in real time, and export print-ready PDF &amp; Excel sheets effortlessly.
        </p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <button class="btn btn-red" style="padding:13px 28px; font-size:1rem;" onclick="openLoginModal()">Sign In to Dashboard</button>
            <a href="#features" class="btn btn-cream" style="padding:13px 24px; font-size:1rem;">Explore Features</a>
        </div>
    </section>

    <div class="container" id="features" style="margin-top:42px;">
        <h2 style="text-align:center; color:var(--blue-primary); margin-bottom:24px; font-size:1.8rem;">
            Everything You Need for ID Card Production
        </h2>
        <div class="grid-3">
            <div class="feature-card">
                <h3>12+ ID Card Backgrounds</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Choose from 12 built-in professional templates or upload your own custom school background designs.</p>
            </div>
            <div class="feature-card" style="border-top-color:var(--red-accent);">
                <h3>Visual ID Card Designer</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Set exact X/Y positions, font sizes, and colors for every field per school so all printed cards align perfectly.</p>
            </div>
            <div class="feature-card" style="border-top-color:var(--black-text);">
                <h3>Native Java Android App</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Field operators capture live student photos and details directly from the Android app synced to your cloud database.</p>
            </div>
            <div class="feature-card">
                <h3>Live Analytics &amp; Tracking</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Track school-wise registration, verification completion rates, and operator-wise daily entry counts.</p>
            </div>
            <div class="feature-card" style="border-top-color:var(--red-accent);">
                <h3>QR Code &amp; PDF Export</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Auto-generated QR verification codes on every ID card with 1-click Print/PDF and Excel CSV export.</p>
            </div>
            <div class="feature-card" style="border-top-color:var(--black-text);">
                <h3>Custom School Fields</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Add custom fields like Bus Route, House, or Admission No. for any school in seconds.</p>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="modal-backdrop <?= $openLogin ? '' : 'hidden' ?>">
        <div class="modal-box" style="max-width:420px; border-top:6px solid var(--blue-primary);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h2 style="color:var(--blue-primary);">Portal Sign In</h2>
                <button class="btn btn-cream btn-sm" onclick="closeLoginModal()">✕</button>
            </div>
            <p style="color:var(--muted-text); font-size:0.88rem; margin-bottom:16px;">Login as Admin or Operator</p>

            <?php if ($error): ?>
                <div style="background:#FEE2E2; color:#DC2626; padding:10px; border-radius:8px; margin-bottom:14px; font-size:0.9rem;">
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
                <button type="submit" class="btn btn-blue" style="width:100%; margin-top:8px; padding:12px;">Login</button>
            </form>
        </div>
    </div>

    <footer class="site-footer">
        <p style="margin-bottom:6px;">
            Created by <strong>EasyUVerse Team</strong> —
            <a href="https://easyuverse.shop" target="_blank" rel="noopener">easyuverse.shop</a>
        </p>
        <p>
            Developer Portfolio:
            <a href="https://ujjwalmehta.in" target="_blank" rel="noopener">ujjwalmehta.in</a>
        </p>
    </footer>

    <script>
        function openLoginModal() { document.getElementById('loginModal').classList.remove('hidden'); }
        function closeLoginModal() { document.getElementById('loginModal').classList.add('hidden'); }
    </script>
</body>
</html>
