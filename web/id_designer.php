<?php
require_once __DIR__ . '/includes/helpers.php';
$user = requireWebAuth('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card Designer - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .designer-wrap { display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start; }
        @media (max-width: 960px) { .designer-wrap { grid-template-columns: 1fr; } }
        .card-stage-outer { overflow: auto; padding: 24px; background: var(--cream-card); border-radius: 12px; display: flex; justify-content: center; align-items: center; min-height: 460px; }
        #cardCanvas {
            width: 340px;
            height: 215px;
            position: relative;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            box-shadow: 0 12px 32px rgba(0,0,0,0.22);
            overflow: hidden;
            transform: scale(1.25);
            transform-origin: center center;
        }
        #cardCanvas.portrait {
            width: 215px;
            height: 340px;
        }
        .drag-item {
            position: absolute;
            cursor: move;
            user-select: none;
            padding: 1px 3px;
            border: 1px dashed transparent;
            white-space: nowrap;
        }
        .drag-item.selected { border-color: #DC2626; background: rgba(255,255,255,0.28); }
    </style>
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/includes/admin_sidebar.php'; ?>
    <main class="main-content animate-in">
        <div class="topbar">
            <h2 style="color:var(--blue-primary);">Pro ID Card Layout Designer</h2>
            <button class="btn btn-cream btn-sm menu-toggle-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰ Menu</button>
        </div>

        <div class="card card-cream">
            <div class="form-grid" style="align-items:end;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>1. Select School</label>
                    <select id="schoolSelect" class="form-control" onchange="loadSchoolLayout()"></select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>2. Orientation</label>
                    <select id="oriSelect" class="form-control" onchange="onOrientationChange()">
                        <option value="landscape">Landscape (340×215)</option>
                        <option value="portrait">Portrait (215×340)</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>3. Select Background</label>
                    <select id="bgSelect" class="form-control" onchange="updateStageBg()"></select>
                </div>
                <div style="display:flex; gap:8px;">
                    <button class="btn btn-blue" onclick="saveLayout()">Save Layout</button>
                    <button class="btn btn-black" onclick="resetPreset()">Reset Default</button>
                </div>
            </div>
        </div>

        <div class="designer-wrap">
            <div class="card">
                <p style="font-size:0.85rem; color:var(--muted-text); margin-bottom:8px;">
                    Drag any field on the card below to place it. Click a field to customize font size, bold, color, or custom text:
                </p>
                <div class="card-stage-outer">
                    <div id="cardCanvas"></div>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom:12px; color:var(--blue-primary);">Field Properties</h3>
                <div class="form-group">
                    <label>Selected Field</label>
                    <select id="fieldSelect" class="form-control" onchange="selectField(this.value)"></select>
                </div>
                <div class="form-group hidden" id="customTextWrap">
                    <label>Custom Header / Text</label>
                    <input type="text" id="propText" class="form-control" placeholder="e.g. IDENTITY CARD 2026-27" oninput="applyProps()">
                </div>
                <div class="form-grid" style="grid-template-columns:1fr 1fr;">
                    <div class="form-group"><label>X (px)</label><input type="number" id="propX" class="form-control" oninput="applyProps()"></div>
                    <div class="form-group"><label>Y (px)</label><input type="number" id="propY" class="form-control" oninput="applyProps()"></div>
                </div>
                <div class="form-grid" style="grid-template-columns:1fr 1fr;">
                    <div class="form-group"><label>Size (px)</label><input type="number" id="propSize" class="form-control" oninput="applyProps()"></div>
                    <div class="form-group"><label>Color</label><input type="color" id="propColor" class="form-control" style="height:40px; padding:2px;" oninput="applyProps()"></div>
                </div>
                <div class="form-group" style="display:flex; gap:16px;">
                    <label style="display:flex; align-items:center; gap:6px;"><input type="checkbox" id="propBold" onchange="applyProps()"> Bold</label>
                    <label style="display:flex; align-items:center; gap:6px;"><input type="checkbox" id="propVisible" onchange="applyProps()"> Show on Card</label>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    const sampleLabels = {
        school_name: 'ABC Public School',
        school_addr: 'Main Road, Ranchi',
        custom_text: 'IDENTITY CARD',
        photo: '[PHOTO]',
        unique_id: 'ID: SCH01-0001',
        name: 'Rahul Kumar',
        father_name: 'Father: Suresh Kumar',
        mother_name: 'Mother: Sunita Devi',
        dob: 'DOB: 2012-05-14',
        class_section: 'Class: 7-A',
        roll_number: 'Roll: 12',
        mobile: 'Mob: 9876543210',
        blood_group: 'O+',
        address: 'Addr: Sector 4, City',
        qr_code: '[QR]'
    };

    const defaultPresets = {
        landscape: <?= json_encode(getDefaultCardLayout('landscape')) ?>,
        portrait: <?= json_encode(getDefaultCardLayout('portrait')) ?>
    };

    let allBackgrounds = [];
    let currentLayout = {};
    let selectedKey = 'name';

    async function init() {
        const [sRes, bRes] = await Promise.all([fetch('api/schools.php'), fetch('api/backgrounds.php')]);
        const sData = await sRes.json();
        const bData = await bRes.json();

        const sSel = document.getElementById('schoolSelect');
        sSel.innerHTML = '';
        (sData.schools || []).forEach(s => sSel.innerHTML += `<option value="${s.id}">${esc(s.name)}</option>`);

        allBackgrounds = bData.backgrounds || [];

        const fSel = document.getElementById('fieldSelect');
        fSel.innerHTML = '';
        Object.keys(sampleLabels).forEach(k => fSel.innerHTML += `<option value="${k}">${k}</option>`);

        if (sSel.value) loadSchoolLayout();
    }

    function populateBgSelect(orientation, selectedBgId = null) {
        const bSel = document.getElementById('bgSelect');
        bSel.innerHTML = '';
        const filtered = allBackgrounds.filter(b => b.orientation === orientation);
        filtered.forEach(b => bSel.innerHTML += `<option value="${b.id}">${esc(b.name)}</option>`);
        if (selectedBgId && filtered.some(b => b.id == selectedBgId)) {
            bSel.value = selectedBgId;
        }
        updateStageBg();
    }

    async function loadSchoolLayout() {
        const schoolId = document.getElementById('schoolSelect').value;
        if (!schoolId) return;
        const res = await fetch('api/layout.php?school_id=' + schoolId);
        const data = await res.json();
        if (!data.success) return;

        const ori = data.orientation || 'landscape';
        document.getElementById('oriSelect').value = ori;
        document.getElementById('cardCanvas').className = (ori === 'portrait') ? 'portrait' : '';
        currentLayout = data.layout;
        sampleLabels.school_name = data.school.name || sampleLabels.school_name;
        sampleLabels.school_addr = data.school.address || sampleLabels.school_addr;

        populateBgSelect(ori, data.school.background_id);
        renderStage();
        selectField(selectedKey);
    }

    function onOrientationChange() {
        const ori = document.getElementById('oriSelect').value;
        document.getElementById('cardCanvas').className = (ori === 'portrait') ? 'portrait' : '';
        currentLayout = JSON.parse(JSON.stringify(defaultPresets[ori]));
        populateBgSelect(ori);
        renderStage();
        selectField(selectedKey);
    }

    function resetPreset() {
        const ori = document.getElementById('oriSelect').value;
        currentLayout = JSON.parse(JSON.stringify(defaultPresets[ori]));
        renderStage();
        selectField(selectedKey);
        showToast('Layout reset to ' + ori + ' default');
    }

    function updateStageBg() {
        const bgId = document.getElementById('bgSelect').value;
        const bg = allBackgrounds.find(b => b.id == bgId);
        const stage = document.getElementById('cardCanvas');
        if (bg) stage.style.backgroundImage = `url("${bg.image_data}")`;
    }

    function renderStage() {
        const stage = document.getElementById('cardCanvas');
        stage.innerHTML = '';
        Object.keys(currentLayout).forEach(key => {
            const cfg = currentLayout[key];
            if (!cfg.visible) return;
            const el = document.createElement('div');
            el.className = 'drag-item' + (key === selectedKey ? ' selected' : '');
            el.style.left = cfg.x + 'px';
            el.style.top = cfg.y + 'px';
            el.style.color = cfg.color;

            if (key === 'photo') {
                el.style.width = cfg.size + 'px';
                el.style.height = (cfg.size * 1.15) + 'px';
                el.style.background = '#DBEAFE';
                el.style.border = '1.5px solid ' + cfg.color;
                el.style.display = 'flex';
                el.style.alignItems = 'center';
                el.style.justifyContent = 'center';
                el.style.fontSize = '10px';
                el.innerText = 'PHOTO';
            } else if (key === 'qr_code') {
                el.style.width = cfg.size + 'px';
                el.style.height = cfg.size + 'px';
                el.style.background = '#fff';
                el.style.border = '1px solid #111';
                el.style.display = 'flex';
                el.style.alignItems = 'center';
                el.style.justifyContent = 'center';
                el.style.fontSize = '9px';
                el.innerText = 'QR';
            } else {
                el.style.fontSize = cfg.size + 'px';
                el.style.fontWeight = cfg.bold ? '700' : '500';
                el.innerText = (key === 'custom_text' && cfg.text) ? cfg.text : (sampleLabels[key] || key);
            }

            el.onmousedown = (e) => startDrag(e, key);
            stage.appendChild(el);
        });
    }

    function startDrag(e, key) {
        e.preventDefault();
        selectField(key);
        const startX = e.clientX, startY = e.clientY;
        const origX = currentLayout[key].x, origY = currentLayout[key].y;

        function onMove(ev) {
            currentLayout[key].x = Math.max(0, Math.round(origX + (ev.clientX - startX) / 1.25));
            currentLayout[key].y = Math.max(0, Math.round(origY + (ev.clientY - startY) / 1.25));
            document.getElementById('propX').value = currentLayout[key].x;
            document.getElementById('propY').value = currentLayout[key].y;
            renderStage();
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    }

    function selectField(key) {
        selectedKey = key;
        document.getElementById('fieldSelect').value = key;
        const cfg = currentLayout[key];
        if (!cfg) return;
        document.getElementById('customTextWrap').classList.toggle('hidden', key !== 'custom_text');
        if (key === 'custom_text') {
            document.getElementById('propText').value = cfg.text || 'IDENTITY CARD';
        }
        document.getElementById('propX').value = cfg.x;
        document.getElementById('propY').value = cfg.y;
        document.getElementById('propSize').value = cfg.size;
        document.getElementById('propColor').value = cfg.color;
        document.getElementById('propBold').checked = !!cfg.bold;
        document.getElementById('propVisible').checked = !!cfg.visible;
        renderStage();
    }

    function applyProps() {
        const cfg = currentLayout[selectedKey];
        if (!cfg) return;
        cfg.x = parseInt(document.getElementById('propX').value) || 0;
        cfg.y = parseInt(document.getElementById('propY').value) || 0;
        cfg.size = parseInt(document.getElementById('propSize').value) || 10;
        cfg.color = document.getElementById('propColor').value;
        cfg.bold = document.getElementById('propBold').checked;
        cfg.visible = document.getElementById('propVisible').checked;
        if (selectedKey === 'custom_text') {
            cfg.text = document.getElementById('propText').value;
        }
        renderStage();
    }

    async function saveLayout() {
        const res = await fetch('api/layout.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                school_id: document.getElementById('schoolSelect').value,
                card_orientation: document.getElementById('oriSelect').value,
                background_id: document.getElementById('bgSelect').value,
                card_layout: currentLayout
            })
        });
        const data = await res.json();
        showToast(data.message, !data.success);
    }

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    init();
</script>
</body>
</html>
