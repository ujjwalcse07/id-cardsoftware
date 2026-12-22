<?php
require_once __DIR__ . '/includes/helpers.php';

if (!empty($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    header('Location: ' . ($role === 'admin' ? 'admin.php' : 'operator.php'));
    exit;
}

$error = '';
$openLogin = false;
$loginRoleMode = $_POST['login_role'] ?? 'operator';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $openLogin = true;
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $captchaInput = trim($_POST['captcha_ans'] ?? '');
    $expectedAns = (string)($_SESSION['captcha_ans'] ?? '');

    if ($expectedAns === '' || $captchaInput !== $expectedAns) {
        $error = 'Incorrect security captcha answer. Please try again.';
    } elseif ($username !== '' && $password !== '') {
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

$capA = random_int(1, 9);
$capB = random_int(1, 9);
$_SESSION['captcha_ans'] = $capA + $capB;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apna ID Software — Smart School &amp; College ID Card Solution</title>
    <?php include __DIR__ . '/includes/meta_head.php'; ?>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #1E3A8A 0%, #172554 100%);
            color: #fff;
            padding: 64px 24px;
            text-align: center;
        }
        .hero-logo {
            width: 82px;
            height: 82px;
            border-radius: 18px;
            object-fit: cover;
            margin-bottom: 16px;
            border: 3px solid #FAF7F2;
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        }
        .hero h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 12px; }
        .hero p { max-width: 680px; margin: 0 auto 26px; color: #E2E8F0; font-size: 1.06rem; }
        .feature-card {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--blue-primary);
            border-radius: 12px;
            padding: 22px;
            transition: transform 0.2s;
        }
        .feature-card:hover { transform: translateY(-4px); }
        .feature-card h3 { color: var(--blue-primary); margin-bottom: 8px; }
        .site-footer {
            background: #1E3A8A;
            color: #FAF7F2;
            padding: 36px 24px 20px;
            margin-top: 56px;
            border-top: 5px solid #DC2626;
        }
        .footer-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            align-items: start;
        }
        .site-footer a { color: #FFFFFF; text-decoration: none; font-weight: 600; }
        .site-footer a:hover { color: #FCA5A5; text-decoration: underline; }
        .footer-bottom {
            max-width: 1200px;
            margin: 22px auto 0;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,0.18);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.85rem;
            color: #E2E8F0;
        }
    </style>
</head>
<body>
    <nav class="navbar" style="background:#FFFFFF; color:#1E3A8A; border-bottom:3px solid #1E3A8A;">
        <div class="brand" style="display:flex; align-items:center; gap:10px;">
            <img src="assets/img/logo.jpg" alt="Logo" style="width:38px; height:38px; border-radius:8px; object-fit:cover;">
            <span>Apna ID Software</span>
        </div>
        <div class="nav-right">
            <a href="#features" style="color:#1E3A8A; text-decoration:none; font-weight:600;">Features</a>
            <a href="download.php" style="color:#1E3A8A; text-decoration:none; font-weight:600;">Download App</a>
            <a href="javascript:void(0)" onclick="openInfoModal('contactModal')" style="color:#1E3A8A; text-decoration:none; font-weight:600;">Contact</a>
            <button class="btn btn-red" onclick="openLoginModal()">Portal Login</button>
        </div>
    </nav>

    <section class="hero">
        <img src="assets/img/logo.jpg" alt="Apna ID Software Logo" class="hero-logo">
        <h1>Apna ID Software</h1>
        <p>
            A complete, all-in-one ID Card Production &amp; School Management platform. Collect student data with live photos,
            design custom landscape &amp; portrait ID cards, verify records with QR codes, and export print-ready PDF &amp; Excel files in one click.
        </p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <button class="btn btn-red" style="padding:13px 28px; font-size:1rem;" onclick="openLoginModal()">Sign In to Portal</button>
            <a href="download.php" class="btn btn-cream" style="padding:13px 24px; font-size:1rem;">📱 Download Android App</a>
        </div>
    </section>

    <div class="container" id="features" style="margin-top:42px;">
        <h2 style="text-align:center; color:var(--blue-primary); margin-bottom:24px; font-size:1.8rem;">
            Powerful Features for Schools, Colleges &amp; Print Agencies
        </h2>
        <div class="grid-3">
            <div class="feature-card">
                <h3>40+ Landscape &amp; Portrait Designs</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Choose from 20 Landscape &amp; 20 Portrait ready-to-use templates or upload your own custom school card backgrounds.</p>
            </div>
            <div class="feature-card" style="border-top-color:var(--red-accent);">
                <h3>Visual Drag &amp; Drop Designer</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Place student photo, school name, address, custom headers, and QR code at exact positions for every school.</p>
            </div>
            <div class="feature-card" style="border-top-color:var(--blue-primary);">
                <h3>Mobile App + Web Sync</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Field operators can capture live photos and student details on mobile or web with instant cloud synchronization.</p>
            </div>
            <div class="feature-card" style="border-top-color:var(--red-accent);">
                <h3>Unique ID &amp; QR Verification</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Every student gets a unique school-coded ID number and a scannable QR code for instant online verification.</p>
            </div>
            <div class="feature-card">
                <h3>Date-Wise Operator Tracking</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Monitor daily operator productivity, verified vs. pending counts, and school-wise completion progress effortlessly.</p>
            </div>
            <div class="feature-card" style="border-top-color:var(--red-accent);">
                <h3>Selective PDF &amp; Excel Export</h3>
                <p style="color:var(--muted-text); font-size:0.92rem;">Filter by school, status, or select specific students to export print-ready ID card sheets and Excel CSV reports.</p>
            </div>
        </div>
    </div>

    <!-- Split-Card Login Modal -->
    <div id="loginModal" class="modal-backdrop <?= $openLogin ? '' : 'hidden' ?>">
        <div class="modal-box" style="max-width:780px; padding:0; overflow:hidden; display:grid; grid-template-columns:repeat(auto-fit, minmax(290px, 1fr)); border-radius:18px;">
            <!-- Left Blue Panel -->
            <div style="background:linear-gradient(155deg, #1E3A8A 0%, #2563EB 100%); color:#fff; padding:32px 26px; display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <span id="portalBadge" style="display:inline-block; background:rgba(255,255,255,0.18); padding:5px 12px; border-radius:20px; font-size:0.75rem; font-weight:700; letter-spacing:0.6px; margin-bottom:18px;">
                        <?= $loginRoleMode === 'admin' ? '🛡️ ADMIN PORTAL' : '🪪 OPERATOR PORTAL' ?>
                    </span>
                    <h2 style="font-size:1.7rem; font-weight:800; line-height:1.2; margin-bottom:12px;">Welcome Back to Apna ID Software</h2>
                    <p style="font-size:0.9rem; color:#DBEAFE; line-height:1.6;">
                        Manage schools, capture student photos, design custom cards, and export print-ready PDFs effortlessly.
                    </p>
                </div>
                <div style="margin-top:24px; display:flex; flex-direction:column; gap:10px;">
                    <div style="background:rgba(255,255,255,0.12); padding:10px 14px; border-radius:10px; font-size:0.84rem;">
                        ✨ 40+ Landscape &amp; Portrait Designs
                    </div>
                    <div style="background:rgba(255,255,255,0.12); padding:10px 14px; border-radius:10px; font-size:0.84rem;">
                        ⚡ 1-Click PDF &amp; QR Verification Export
                    </div>
                </div>
            </div>

            <!-- Right Cream/White Form Panel -->
            <div style="background:#FAF7F2; padding:30px 28px; position:relative;">
                <button class="btn btn-cream btn-sm" onclick="closeLoginModal()" style="position:absolute; top:14px; right:14px;">✕</button>
                <h2 style="color:var(--black-text); font-size:1.5rem; margin-bottom:4px;">
                    Sign in to <span id="portalTitleSpan" style="color:var(--blue-light);"><?= $loginRoleMode === 'admin' ? 'Admin' : 'Operator' ?></span> account
                </h2>
                <p style="color:var(--muted-text); font-size:0.85rem; margin-bottom:18px;">Enter your registered ID and password.</p>

                <?php if ($error): ?>
                    <div style="background:#FEE2E2; color:#DC2626; padding:10px; border-radius:8px; margin-bottom:14px; font-size:0.88rem;">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="login_role" id="loginRoleInput" value="<?= htmlspecialchars($loginRoleMode) ?>">
                    <div class="form-group">
                        <label style="font-size:0.78rem; letter-spacing:0.5px; color:var(--muted-text);">USERNAME / ID</label>
                        <input type="text" name="username" class="form-control" required placeholder="e.g. operator1 or admin">
                    </div>
                    <div class="form-group">
                        <label style="font-size:0.78rem; letter-spacing:0.5px; color:var(--muted-text);">PASSWORD</label>
                        <input type="password" name="password" class="form-control" required placeholder="Enter password">
                    </div>
                    <div class="form-group">
                        <label style="font-size:0.78rem; letter-spacing:0.5px; color:var(--muted-text);">
                            SECURITY CAPTCHA: <strong style="color:var(--red-accent); font-size:0.95rem;"><?= $capA ?> + <?= $capB ?> = ?</strong>
                        </label>
                        <input type="number" name="captcha_ans" class="form-control" required placeholder="Enter sum (e.g. <?= $capA + $capB ?>)">
                    </div>
                    <button type="submit" class="btn btn-blue" style="width:100%; margin-top:6px; padding:12px; background:linear-gradient(90deg, #1E3A8A, #2563EB);">
                        Log in to Dashboard →
                    </button>
                </form>

                <div style="margin-top:18px; padding-top:14px; border-top:1px solid var(--border-color); text-align:center;">
                    <a href="javascript:void(0)" id="switchRoleLink" onclick="toggleLoginRole()" style="color:var(--blue-primary); font-weight:600; font-size:0.88rem; text-decoration:none;">
                        <?= $loginRoleMode === 'admin' ? '🪪 Operator? Login here →' : '🔒 Admin? Login here →' ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="modal-backdrop hidden">
        <div class="modal-box">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h3 style="color:var(--blue-primary);">Privacy Policy</h3>
                <button class="btn btn-cream btn-sm" onclick="closeInfoModal('privacyModal')">✕</button>
            </div>
            <p style="font-size:0.92rem; color:var(--muted-text);">
                Apna ID Software respects user privacy. Student records, photographs, and school details collected through this platform
                are used solely for generating authorized institutional ID cards and verification. We do not sell or share personal data with third parties.
                Standard cookies may be used for session security and advertising compliance.
            </p>
        </div>
    </div>

    <!-- Terms Modal -->
    <div id="termsModal" class="modal-backdrop hidden">
        <div class="modal-box">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h3 style="color:var(--blue-primary);">Terms &amp; Conditions</h3>
                <button class="btn btn-cream btn-sm" onclick="closeInfoModal('termsModal')">✕</button>
            </div>
            <p style="font-size:0.92rem; color:var(--muted-text);">
                By using Apna ID Software, schools and operators agree to submit accurate student information with proper institutional authorization.
                Unauthorized duplication or misuse of ID cards is strictly prohibited.
            </p>
        </div>
    </div>

    <!-- Contact Modal -->
    <div id="contactModal" class="modal-backdrop hidden">
        <div class="modal-box" style="max-width:480px; border-top:5px solid var(--blue-primary);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 style="color:var(--blue-primary);">Support &amp; Developer Contact</h3>
                <button class="btn btn-cream btn-sm" onclick="closeInfoModal('contactModal')">✕</button>
            </div>

            <div style="background:var(--cream-bg); padding:14px; border-radius:10px; margin-bottom:14px; border:1px solid var(--border-color);">
                <div style="font-weight:700; color:var(--red-accent); margin-bottom:8px; font-size:0.9rem;">SUPPORT TEAM</div>
                <div style="margin-bottom:8px; font-size:0.94rem;"><strong>Contact Name:</strong> Ujjwal Mehta</div>
                <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:8px;">
                    <a href="https://wa.me/919241034816" target="_blank" rel="noopener" class="btn btn-blue btn-sm" style="text-decoration:none;">
                        💬 WhatsApp: 9241034816
                    </a>
                    <a href="mailto:ujjwalmehta.in@gmail.com" class="btn btn-cream btn-sm" style="text-decoration:none;">
                        ✉️ ujjwalmehta.in@gmail.com
                    </a>
                </div>
            </div>

            <div style="background:var(--cream-bg); padding:14px; border-radius:10px; border:1px solid var(--border-color);">
                <div style="font-weight:700; color:var(--blue-primary); margin-bottom:8px; font-size:0.9rem;">DEVELOPER &amp; TEAM</div>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="https://ujjwalmehta.in" target="_blank" rel="noopener" class="btn btn-black btn-sm" style="text-decoration:none;">
                        🌐 Portfolio: ujjwalmehta.in
                    </a>
                    <a href="https://easyuverse.shop" target="_blank" rel="noopener" class="btn btn-red btn-sm" style="text-decoration:none;">
                        🚀 Team: easyuverse.shop
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="footer-grid">
            <div>
                <h4 style="margin-bottom:8px; color:#FFFFFF;">Apna ID Software</h4>
                <p style="font-size:0.88rem; color:#E2E8F0;">
                    Smart, fast, and reliable ID card data collection, custom design, and bulk printing solution for schools &amp; colleges.
                </p>
            </div>
            <div style="text-align:center;">
                <h4 style="margin-bottom:8px; color:#FFFFFF;">Connect With Us</h4>
                <div style="display:flex; gap:14px; justify-content:center; flex-wrap:wrap; font-size:0.9rem;">
                    <a href="https://easyuverse.shop" target="_blank" rel="noopener">Website</a>
                    <a href="https://instagram.com/ujjwal_mehta_1" target="_blank" rel="noopener">Instagram</a>
                    <a href="https://www.youtube.com/@ujjwalmehta1" target="_blank" rel="noopener">YouTube</a>
                </div>
            </div>
            <div style="text-align:right;">
                <h4 style="margin-bottom:8px; color:#FFFFFF;">Developed By</h4>
                <p style="font-size:0.88rem; color:#E2E8F0;">
                    <a href="https://easyuverse.shop" target="_blank" rel="noopener">EasyUVerse Team</a><br>
                    Developer: <a href="https://ujjwalmehta.in" target="_blank" rel="noopener">Ujjwal Mehta (ujjwalmehta.in)</a>
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> Apna ID Software. All rights reserved.</span>
            <div style="display:flex; gap:14px;">
                <a href="javascript:void(0)" onclick="openInfoModal('privacyModal')">Privacy Policy</a>
                <a href="javascript:void(0)" onclick="openInfoModal('termsModal')">Terms &amp; Conditions</a>
                <a href="javascript:void(0)" onclick="openInfoModal('contactModal')">Contact Us</a>
            </div>
        </div>
    </footer>

    <script>
        function openLoginModal() { document.getElementById('loginModal').classList.remove('hidden'); }
        function closeLoginModal() { document.getElementById('loginModal').classList.add('hidden'); }
        function openInfoModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeInfoModal(id) { document.getElementById(id).classList.add('hidden'); }
        function toggleLoginRole() {
            const inp = document.getElementById('loginRoleInput');
            const isNowAdmin = inp.value !== 'admin';
            inp.value = isNowAdmin ? 'admin' : 'operator';
            document.getElementById('portalBadge').innerText = isNowAdmin ? '🛡️ ADMIN PORTAL' : '🪪 OPERATOR PORTAL';
            document.getElementById('portalTitleSpan').innerText = isNowAdmin ? 'Admin' : 'Operator';
            document.getElementById('switchRoleLink').innerText = isNowAdmin ? '🪪 Operator? Login here →' : '🔒 Admin? Login here →';
        }
    </script>
</body>
</html>
