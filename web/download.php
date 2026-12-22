<?php
require_once __DIR__ . '/includes/helpers.php';

// TODO: Replace this with your GitHub Releases / raw APK download link
$APK_DOWNLOAD_URL = 'https://github.com/ujjwalcse07/id-cardsoftware/raw/main/android/app/build/outputs/apk/debug/app-debug.apk';
$APP_VERSION = 'v2.0.0';
$APP_SIZE    = '5.4 MB';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Apna ID Software App (Android APK)</title>
    <?php
    $metaTitle = 'Download Apna ID Software — Official Android App';
    $metaDescription = 'Download the official Apna ID Software Android APK for fast student ID card data entry, live camera photo capture, and instant cloud sync.';
    include __DIR__ . '/includes/meta_head.php';
    ?>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .play-container { max-width: 880px; margin: 28px auto; padding: 0 16px; }
        .play-header {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 26px;
            display: flex;
            gap: 22px;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        }
        .play-icon {
            width: 112px;
            height: 112px;
            border-radius: 24px;
            object-fit: cover;
            border: 2px solid var(--border-color);
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.18);
        }
        .play-stats {
            display: flex;
            gap: 24px;
            margin: 16px 0;
            flex-wrap: wrap;
        }
        .play-stat-item {
            border-right: 1px solid var(--border-color);
            padding-right: 22px;
        }
        .play-stat-item:last-child { border-right: none; }
        .play-stat-val { font-size: 1.05rem; font-weight: 800; color: var(--black-text); }
        .play-stat-lbl { font-size: 0.78rem; color: var(--muted-text); }
        .install-btn {
            background: #01875F;
            color: #fff;
            padding: 13px 36px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 14px rgba(1, 135, 95, 0.3);
            transition: transform 0.15s, background 0.2s;
        }
        .install-btn:hover { background: #016E4D; transform: translateY(-2px); }
        .chip {
            display: inline-block;
            background: var(--cream-card);
            border: 1px solid var(--border-color);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 600;
            margin: 4px 4px 0 0;
        }
    </style>
</head>
<body>
    <nav class="navbar" style="background:#FFFFFF; color:#1E3A8A; border-bottom:3px solid #1E3A8A;">
        <div class="brand" style="display:flex; align-items:center; gap:10px;">
            <img src="assets/img/logo.jpg" alt="Logo" style="width:36px; height:36px; border-radius:8px; object-fit:cover;">
            <span>Apna ID Software</span>
        </div>
        <div class="nav-right">
            <a href="index.php" class="btn btn-blue btn-sm">← Back to Home</a>
        </div>
    </nav>

    <div class="play-container animate-in">
        <div class="play-header">
            <img src="assets/img/logo.jpg" alt="Apna ID Software Icon" class="play-icon">
            <div style="flex:1; min-width:240px;">
                <h1 style="font-size:1.75rem; color:var(--black-text); margin-bottom:2px;">Apna ID Software</h1>
                <div style="color:#01875F; font-weight:700; font-size:0.95rem;">
                    EasyUVerse Team • Verified App
                </div>

                <div class="play-stats">
                    <div class="play-stat-item">
                        <div class="play-stat-val">4.9 ★</div>
                        <div class="play-stat-lbl">Trusted Rating</div>
                    </div>
                    <div class="play-stat-item">
                        <div class="play-stat-val"><?= $APP_SIZE ?></div>
                        <div class="play-stat-lbl">Download Size</div>
                    </div>
                    <div class="play-stat-item">
                        <div class="play-stat-val"><?= $APP_VERSION ?></div>
                        <div class="play-stat-lbl">Latest Release</div>
                    </div>
                    <div class="play-stat-item">
                        <div class="play-stat-val">Android 7.0+</div>
                        <div class="play-stat-lbl">Compatibility</div>
                    </div>
                </div>

                <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                    <a href="<?= htmlspecialchars($APK_DOWNLOAD_URL) ?>" class="install-btn" download>
                        ⬇ Download APK
                    </a>
                    <span style="font-size:0.82rem; color:var(--muted-text);">Package: <code>com.apnaid.software</code></span>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:20px;">
            <h3 style="color:var(--blue-primary); margin-bottom:10px;">About this app</h3>
            <p style="color:var(--muted-text); font-size:0.95rem; line-height:1.65;">
                Apna ID Software is built for school &amp; college ID card operators and administrators. Capture student photos
                directly with your phone camera, fill details with a calendar date picker, filter &amp; sort records, verify
                entries in real time, and sync everything instantly with your cloud dashboard.
            </p>
            <div style="margin-top:12px;">
                <span class="chip">📷 Live Camera Capture</span>
                <span class="chip">📅 Calendar DOB (dd-mm-yyyy)</span>
                <span class="chip">📊 Admin &amp; Operator Panels</span>
                <span class="chip">🔍 Search, Sort &amp; Filter</span>
                <span class="chip">🔒 Secure Cloud Sync</span>
            </div>
        </div>

        <div class="grid-3">
            <div class="card">
                <h4 style="color:var(--blue-primary); margin-bottom:8px;">What's Required (Permissions)</h4>
                <ul style="padding-left:18px; color:var(--muted-text); font-size:0.9rem; line-height:1.8;">
                    <li><strong>Camera:</strong> To click live student passport photos.</li>
                    <li><strong>Internet:</strong> To sync student &amp; school data with the server.</li>
                    <li><strong>Android 7.0+:</strong> Works smoothly on all modern Android phones.</li>
                </ul>
            </div>
            <div class="card">
                <h4 style="color:var(--red-accent); margin-bottom:8px;">How to Install APK</h4>
                <ol style="padding-left:18px; color:var(--muted-text); font-size:0.9rem; line-height:1.8;">
                    <li>Tap <strong>Download APK</strong> above.</li>
                    <li>Open the downloaded <code>.apk</code> file.</li>
                    <li>Allow <em>"Install from Unknown Sources"</em> if prompted.</li>
                    <li>Tap <strong>Install</strong> and sign in with your Operator/Admin ID!</li>
                </ol>
            </div>
            <div class="card">
                <h4 style="color:var(--black-text); margin-bottom:8px;">Data Safety</h4>
                <p style="color:var(--muted-text); font-size:0.9rem; line-height:1.6;">
                    All data is transmitted securely over HTTPS directly to your authorized school database. Zero third-party data sharing.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
