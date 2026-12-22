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
        .bg-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 18px; }
        .bg-card { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .bg-preview-wrap { background: var(--cream-bg); display: flex; justify-content: center; align-items: center; padding: 12px; height: 190px; }
        .bg-preview { max-width: 100%; max-height: 165px; object-fit: contain; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.12); }
        .bg-info { padding: 12px 14px; display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    </style>
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/includes/admin_sidebar.php'; ?>
    <main class="main-content animate-in">
        <div class="topbar">
            <h2 style="color:var(--blue-primary);">Manage ID Card Backgrounds (40+ Templates)</h2>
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
                    <label>Orientation *</label>
                    <select id="bgOrientation" class="form-control">
                        <option value="landscape">Landscape (340×215)</option>
                        <option value="portrait">Portrait (215×340)</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Background Image *</label>
                    <input type="file" id="bgFile" class="form-control" accept="image/*" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-blue">+ Upload Background</button>
                </div>
            </form>
        </div>

        <div style="display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap;">
            <button class="btn btn-blue" id="fAll" onclick="setFilter('')">All Templates</button>
            <button class="btn btn-cream" id="fLand" onclick="setFilter('landscape')">Landscape (20+)</button>
            <button class="btn btn-cream" id="fPort" onclick="setFilter('portrait')">Portrait (20+)</button>
        </div>

        <div id="bgGrid" class="bg-grid"></div>
    </main>
</div>

<script>
    let currentFilter = '';

    function setFilter(ori) {
        currentFilter = ori;
        document.getElementById('fAll').className = 'btn ' + (ori === '' ? 'btn-blue' : 'btn-cream');
        document.getElementById('fLand').className = 'btn ' + (ori === 'landscape' ? 'btn-blue' : 'btn-cream');
        document.getElementById('fPort').className = 'btn ' + (ori === 'portrait' ? 'btn-blue' : 'btn-cream');
        loadBackgrounds();
    }

    async function loadBackgrounds() {
        const res = await fetch('api/backgrounds.php?orientation=' + currentFilter);
        const data = await res.json();
        const grid = document.getElementById('bgGrid');
        grid.innerHTML = '';
        (data.backgrounds || []).forEach(bg => {
            const badge = bg.is_default == 1
                ? `<span class="badge badge-blue">${bg.orientation}</span>`
                : `<button class="btn btn-red btn-sm" onclick="deleteBg(${bg.id})">Delete</button>`;
            grid.innerHTML += `
                <div class="bg-card">
                    <div class="bg-preview-wrap">
                        <img src="${bg.image_data}" class="bg-preview" alt="${esc(bg.name)}">
                    </div>
                    <div class="bg-info">
                        <strong style="font-size:0.88rem;">${esc(bg.name)}</strong>
                        ${badge}
                    </div>
                </div>
            `;
        });
    }

    document.getElementById('bgForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('bgName').value.trim();
        const orientation = document.getElementById('bgOrientation').value;
        const file = document.getElementById('bgFile').files[0];
        if (!name || !file) return;

        const reader = new FileReader();
        reader.onload = async () => {
            const res = await fetch('api/backgrounds.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ name, orientation, image_data: reader.result })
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
