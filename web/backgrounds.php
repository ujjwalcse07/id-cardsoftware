<?php
require_once __DIR__ . '/includes/helpers.php';
$user = requireWebAuth('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Backgrounds - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .bg-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px; }
        .bg-card { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .bg-preview { width: 100%; height: 165px; object-fit: cover; background: #eee; display: block; }
        .bg-info { padding: 12px 14px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/includes/admin_sidebar.php'; ?>
    <main class="main-content animate-in">
        <div class="topbar">
            <h2 style="color:var(--blue-primary);">Manage ID Card Backgrounds</h2>
            <button class="btn btn-cream btn-sm menu-toggle-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰ Menu</button>
        </div>

        <div class="card card-cream">
            <h3 style="margin-bottom:12px;">Add Custom Background</h3>
            <form id="bgForm" class="form-grid" style="align-items:end;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Background Name *</label>
                    <input type="text" id="bgName" class="form-control" required placeholder="e.g. St. Xavier Blue Theme">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Background Image (PNG / JPG / SVG) *</label>
                    <input type="file" id="bgFile" class="form-control" accept="image/*" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-blue">+ Upload Background</button>
                </div>
            </form>
        </div>

        <h3 style="margin-bottom:14px; color:var(--black-text);">Available Backgrounds (12 Default + Custom)</h3>
        <div id="bgGrid" class="bg-grid"></div>
    </main>
</div>

<script>
    async function loadBackgrounds() {
        const res = await fetch('api/backgrounds.php');
        const data = await res.json();
        const grid = document.getElementById('bgGrid');
        grid.innerHTML = '';
        (data.backgrounds || []).forEach(bg => {
            const badge = bg.is_default == 1
                ? '<span class="badge badge-blue">Default</span>'
                : `<button class="btn btn-red btn-sm" onclick="deleteBg(${bg.id})">Delete</button>`;
            grid.innerHTML += `
                <div class="bg-card">
                    <img src="${bg.image_data}" class="bg-preview" alt="${esc(bg.name)}">
                    <div class="bg-info">
                        <strong>${esc(bg.name)}</strong>
                        ${badge}
                    </div>
                </div>
            `;
        });
    }

    document.getElementById('bgForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('bgName').value.trim();
        const file = document.getElementById('bgFile').files[0];
        if (!name || !file) return;

        const reader = new FileReader();
        reader.onload = async () => {
            const res = await fetch('api/backgrounds.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ name, image_data: reader.result })
            });
            const data = await res.json();
            showToast(data.message, !data.success);
            if (data.success) {
                document.getElementById('bgForm').reset();
                loadBackgrounds();
            }
        };
        reader.readAsDataURL(file);
    });

    async function deleteBg(id) {
        if (!confirm('Delete this custom background?')) return;
        const res = await fetch('api/backgrounds.php?id=' + id, { method: 'DELETE' });
        const data = await res.json();
        showToast(data.message, !data.success);
        loadBackgrounds();
    }

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    loadBackgrounds();
</script>
</body>
</html>
