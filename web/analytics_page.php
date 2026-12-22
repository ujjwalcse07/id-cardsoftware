<?php
require_once __DIR__ . '/includes/helpers.php';
$user = requireWebAuth('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/includes/admin_sidebar.php'; ?>
    <main class="main-content animate-in">
        <div class="topbar">
            <h2 style="color:var(--blue-primary);">Detailed Analytics</h2>
            <button class="btn btn-cream btn-sm menu-toggle-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰ Menu</button>
        </div>

        <div class="grid-4">
            <div class="stat-box">
                <h3>Total Schools</h3>
                <div class="number" id="kSchools">0</div>
            </div>
            <div class="stat-box black">
                <h3>Registered Students</h3>
                <div class="number" id="kReg">0</div>
            </div>
            <div class="stat-box">
                <h3>Verified Students</h3>
                <div class="number" id="kVer">0</div>
            </div>
            <div class="stat-box red">
                <h3>Today's Entries</h3>
                <div class="number" id="kToday">0</div>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-bottom:14px; color:var(--blue-primary);">School-Wise Completion &amp; Verification Progress</h3>
            <div id="schoolProgressList"></div>
        </div>

        <div class="card">
            <h3 style="margin-bottom:12px; color:var(--blue-primary);">Operator Productivity</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Operator</th>
                            <th>Username</th>
                            <th>Today's Entries</th>
                            <th>Total Entries</th>
                        </tr>
                    </thead>
                    <tbody id="opStatsBody"></tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
    async function loadAnalytics() {
        const res = await fetch('api/analytics.php');
        const data = await res.json();
        if (!data.success) return;

        const schools = data.school_stats || [];
        const ops = data.operator_stats || [];

        let reg = 0, ver = 0, today = 0;
        const list = document.getElementById('schoolProgressList');
        list.innerHTML = '';

        schools.forEach(s => {
            const r = parseInt(s.total_registered || 0);
            const v = parseInt(s.total_verified || 0);
            const p = parseInt(s.total_pending || 0);
            reg += r;
            ver += v;
            const pct = r > 0 ? Math.round((v / r) * 100) : 0;

            list.innerHTML += `
                <div style="margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid var(--border-color);">
                    <div style="display:flex; justify-content:space-between; font-size:0.94rem;">
                        <strong>${esc(s.name)}</strong>
                        <span>Verified: <b>${v}</b> / ${r} (${pct}%) | Pending: <b style="color:var(--red-accent);">${p}</b></span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" style="width:${pct}%;"></div>
                    </div>
                </div>
            `;
        });

        const ob = document.getElementById('opStatsBody');
        ob.innerHTML = '';
        ops.forEach(o => {
            today += parseInt(o.today_entries || 0);
            ob.innerHTML += `
                <tr>
                    <td><strong>${esc(o.name)}</strong></td>
                    <td>${esc(o.username)}</td>
                    <td><span class="badge badge-blue">${o.today_entries}</span></td>
                    <td>${o.total_entries}</td>
                </tr>
            `;
        });

        document.getElementById('kSchools').innerText = schools.length;
        document.getElementById('kReg').innerText = reg;
        document.getElementById('kVer').innerText = ver;
        document.getElementById('kToday').innerText = today;
    }

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    loadAnalytics();
</script>
</body>
</html>
