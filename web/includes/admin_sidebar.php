<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar" id="sidebar">
    <div class="brand"><?= APP_NAME ?></div>
    <a href="admin.php" class="nav-item <?= $currentPage === 'admin.php' ? 'active' : '' ?>">🏠 Dashboard &amp; Data</a>
    <a href="analytics_page.php" class="nav-item <?= $currentPage === 'analytics_page.php' ? 'active' : '' ?>">📊 Analytics</a>
    <a href="backgrounds.php" class="nav-item <?= $currentPage === 'backgrounds.php' ? 'active' : '' ?>">🎨 Manage Backgrounds</a>
    <a href="id_designer.php" class="nav-item <?= $currentPage === 'id_designer.php' ? 'active' : '' ?>">🪪 ID Card Designer</a>
    <div class="sidebar-footer">
        <div style="font-size:0.85rem; opacity:0.85; margin-bottom:10px;">
            Admin: <strong><?= htmlspecialchars($user['name']) ?></strong>
        </div>
        <a href="logout.php" class="btn btn-red btn-sm" style="width:100%; text-align:center;">Logout</a>
    </div>
</aside>
<div id="toastContainer"></div>
<script>
function showToast(msg, isError = false) {
    const c = document.getElementById('toastContainer');
    const t = document.createElement('div');
    t.className = 'toast' + (isError ? ' error' : '');
    t.innerText = msg;
    c.appendChild(t);
    setTimeout(() => t.remove(), 3500);
}
</script>
