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
                            <th>Report</th>
                        </tr>
                    </thead>
                    <tbody id="opStatsBody"></tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- OPERATOR DATE-WISE REPORT MODAL -->
<div id="opModal" class="modal-backdrop hidden">
    <div class="modal-box">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 style="color:var(--blue-primary);">Operator Date-Wise Productivity</h3>
            <button class="btn btn-cream btn-sm" onclick="closeOpModal()">✕</button>
        </div>
        <div id="opProfileBox" style="background:var(--cream-bg); padding:12px; border-radius:10px; margin-bottom:14px; font-size:0.9rem;"></div>
        <h4 style="margin-bottom:8px;">Last 5 Days Summary</h4>
        <div class="table-wrap" style="margin-bottom:16px;">
            <table>
                <thead><tr><th>Date</th><th>Total</th><th>Verified</th><th>Pending</th></tr></thead>
                <tbody id="op5DaysBody"></tbody>
            </table>
        </div>
        <div class="card card-cream" style="margin-bottom:0;">
            <h4 style="margin-bottom:8px;">Check Custom Date</h4>
            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <input type="date" id="opCustomDate" class="form-control" style="max-width:200px;">
                <button class="btn btn-blue btn-sm" onclick="checkCustomDate()">Check</button>
                <div id="opCustomResult" style="font-size:0.9rem; font-weight:600;"></div>
            </div>
        </div>
    </div>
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
                    <td><button class="btn btn-black btn-sm" onclick="openOpModal(${o.id})">View Report</button></td>
                </tr>
            `;
        });

        document.getElementById('kSchools').innerText = schools.length;
        document.getElementById('kReg').innerText = reg;
        document.getElementById('kVer').innerText = ver;
        document.getElementById('kToday').innerText = today;
    }

    let currentOpId = 0;

    async function openOpModal(opId) {
        currentOpId = opId;
        document.getElementById('opCustomResult').innerText = '';
        const res = await fetch('api/analytics.php?detail_operator_id=' + opId);
        const data = await res.json();
        const p = data.operator_profile || {};
        document.getElementById('opProfileBox').innerHTML = `
            <strong>Name:</strong> ${esc(p.name)} | <strong>Username:</strong> ${esc(p.username)}<br>
            <strong>Phone:</strong> ${esc(p.phone || '-')} | <strong>Status:</strong> ${p.is_active == 1 ? 'Active' : 'Inactive'}
        `;
        const b5 = document.getElementById('op5DaysBody');
        b5.innerHTML = '';
        (data.my_last_5_days || []).forEach(d => {
            b5.innerHTML += `<tr><td>${esc(d.entry_date)}</td><td><b>${d.total}</b></td><td style="color:#1E3A8A;">${d.verified}</td><td style="color:#DC2626;">${d.pending}</td></tr>`;
        });
        if (!(data.my_last_5_days || []).length) {
            b5.innerHTML = '<tr><td colspan="4">No entries in last 5 days</td></tr>';
        }
        document.getElementById('opModal').classList.remove('hidden');
    }

    function closeOpModal() { document.getElementById('opModal').classList.add('hidden'); }

    async function checkCustomDate() {
        const dt = document.getElementById('opCustomDate').value;
        if (!dt || !currentOpId) return;
        const res = await fetch(`api/analytics.php?detail_operator_id=${currentOpId}&custom_date=${dt}`);
        const data = await res.json();
        const c = data.custom_date_stats || {};
        document.getElementById('opCustomResult').innerText = `Total: ${c.total || 0} | Verified: ${c.verified || 0} | Pending: ${c.pending || 0}`;
    }

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    loadAnalytics();
</script>
</body>
</html>
