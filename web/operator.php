<?php
require_once __DIR__ . '/includes/helpers.php';
$user = requireWebAuth('operator');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Dashboard - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="brand"><?= APP_NAME ?> — Operator</div>
        <div class="nav-right">
            <span>Operator: <strong><?= htmlspecialchars($user['name']) ?></strong></span>
            <a href="logout.php" class="btn btn-red btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container">
        <!-- School Selection -->
        <div class="card card-cream">
            <div class="form-group" style="margin-bottom:0;">
                <label>Select School</label>
                <select id="schoolSelect" class="form-control" onchange="onSchoolChange()">
                    <option value="0">-- Select a School --</option>
                </select>
            </div>
        </div>

        <!-- 3 Dashboard Options -->
        <div class="grid-3">
            <div class="stat-box" style="cursor:pointer;" onclick="showSection('add')">
                <h3>Option 1</h3>
                <div class="number" style="font-size:1.35rem; color:var(--blue-primary);">+ Add New Student</div>
                <p style="font-size:0.85rem; color:var(--muted-text); margin-top:4px;">Fill details & click live photo</p>
            </div>
            <div class="stat-box black" style="cursor:pointer;" onclick="showSection('list')">
                <h3>Option 2</h3>
                <div class="number" style="font-size:1.35rem;">View All Students</div>
                <p style="font-size:0.85rem; color:var(--muted-text); margin-top:4px;">Search & edit student details</p>
            </div>
            <div class="stat-box red">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <h3>Today's Entry Count</h3>
                    <button class="btn btn-cream btn-sm" onclick="loadTodayCount()">↻ Refresh</button>
                </div>
                <div class="number" id="todayCountBox">0</div>
                <p style="font-size:0.85rem; color:var(--muted-text); margin-top:4px;">
                    Verified: <strong id="todayVerBox" style="color:var(--blue-primary);">0</strong> |
                    Pending: <strong id="todayPenBox" style="color:var(--red-accent);">0</strong>
                </p>
                <button class="btn btn-blue-light btn-sm" style="margin-top:8px;" onclick="showSection('stats')">View Date-Wise Report</button>
            </div>
        </div>

        <!-- ADD / EDIT STUDENT SECTION -->
        <div id="section-add" class="card">
            <h3 id="formTitle" style="margin-bottom:14px; color:var(--blue-primary);">Add New Student</h3>
            <form id="studentForm">
                <input type="hidden" id="stuId" value="0">
                <input type="hidden" id="photoBase64" value="">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Student Name *</label>
                        <input type="text" id="stuName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth *</label>
                        <input type="date" id="stuDob" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Father's Name *</label>
                        <input type="text" id="stuFather" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Mother's Name *</label>
                        <input type="text" id="stuMother" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Class / Section *</label>
                        <input type="text" id="stuClass" class="form-control" required placeholder="e.g. 5th A">
                    </div>
                    <div class="form-group">
                        <label>Roll Number *</label>
                        <input type="text" id="stuRoll" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Mobile Number *</label>
                        <input type="text" id="stuMobile" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Blood Group (Optional)</label>
                        <input type="text" id="stuBlood" class="form-control" placeholder="e.g. O+">
                    </div>
                </div>

                <div class="form-group">
                    <label>Address *</label>
                    <input type="text" id="stuAddress" class="form-control" required>
                </div>

                <!-- Live Camera Capture -->
                <div class="form-group">
                    <label>Student Photo (Live Camera)</label>
                    <div class="camera-box">
                        <video id="cameraPreview" class="hidden" autoplay playsinline></video>
                        <canvas id="cameraCanvas" class="hidden"></canvas>
                        <img id="photoPreview" class="hidden" alt="Captured Photo">
                        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                            <button type="button" class="btn btn-blue" onclick="startCamera()">Open Camera</button>
                            <button type="button" id="btnCapture" class="btn btn-red hidden" onclick="capturePhoto()">Click Photo</button>
                            <input type="file" id="photoFile" accept="image/*" class="form-control" style="max-width:240px;" onchange="previewFile(event)">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-blue">Save Student</button>
                <button type="button" class="btn btn-cream" onclick="resetStudentForm()">Clear</button>
            </form>
        </div>

        <!-- VIEW ALL STUDENTS SECTION -->
        <div id="section-list" class="card hidden">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
                <h3 style="color:var(--blue-primary);">All Students</h3>
                <input type="text" id="searchBox" class="form-control" style="max-width:260px;" placeholder="Search name, roll, mobile..." oninput="loadStudents()">
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Father's Name</th>
                            <th>Class / Roll</th>
                            <th>Mobile</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="studentsBody"></tbody>
                </table>
            </div>
        </div>

        <!-- OPERATOR DATE-WISE STATS SECTION -->
        <div id="section-stats" class="card hidden">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <h3 style="color:var(--blue-primary);">My Date-Wise Work Report (Last 5 Days)</h3>
                <button class="btn btn-cream btn-sm" onclick="loadTodayCount()">↻ Refresh</button>
            </div>
            <div class="table-wrap" style="margin-bottom:16px;">
                <table>
                    <thead><tr><th>Date</th><th>Total</th><th>Verified</th><th>Pending</th></tr></thead>
                    <tbody id="opMy5DaysBody"></tbody>
                </table>
            </div>
            <div class="card card-cream" style="margin-bottom:0;">
                <h4 style="margin-bottom:8px;">Check Any Custom Date</h4>
                <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                    <input type="date" id="myCustomDate" class="form-control" style="max-width:200px;">
                    <button class="btn btn-blue btn-sm" onclick="checkMyCustomDate()">Check</button>
                    <span id="myCustomResult" style="font-weight:600;"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        const operatorId = <?= (int)$user['id'] ?>;
        let mediaStream = null;
        let allStudentsCache = [];

        function showSection(sec) {
            document.getElementById('section-add').classList.toggle('hidden', sec !== 'add');
            document.getElementById('section-list').classList.toggle('hidden', sec !== 'list');
            document.getElementById('section-stats').classList.toggle('hidden', sec !== 'stats');
            if (sec === 'list') loadStudents();
            if (sec === 'stats') loadTodayCount();
        }

        async function loadSchools() {
            const res = await fetch('api/schools.php');
            const data = await res.json();
            const sel = document.getElementById('schoolSelect');
            sel.innerHTML = '<option value="0">-- Select a School --</option>';
            data.schools.forEach(s => {
                sel.innerHTML += `<option value="${s.id}">${esc(s.name)}</option>`;
            });
        }

        async function loadTodayCount() {
            const res = await fetch(`api/analytics.php?operator_id=${operatorId}`);
            const data = await res.json();
            if (data.success) {
                document.getElementById('todayCountBox').innerText = data.my_today_count;
                document.getElementById('todayVerBox').innerText = data.my_today_verified || 0;
                document.getElementById('todayPenBox').innerText = data.my_today_pending || 0;
                const b5 = document.getElementById('opMy5DaysBody');
                b5.innerHTML = '';
                (data.my_last_5_days || []).forEach(d => {
                    b5.innerHTML += `<tr><td>${esc(d.entry_date)}</td><td><b>${d.total}</b></td><td style="color:#1E3A8A;">${d.verified}</td><td style="color:#DC2626;">${d.pending}</td></tr>`;
                });
            }
        }

        async function checkMyCustomDate() {
            const dt = document.getElementById('myCustomDate').value;
            if (!dt) return;
            const res = await fetch(`api/analytics.php?operator_id=${operatorId}&custom_date=${dt}`);
            const data = await res.json();
            const c = data.custom_date_stats || {};
            document.getElementById('myCustomResult').innerText = `Total: ${c.total || 0} | Verified: ${c.verified || 0} | Pending: ${c.pending || 0}`;
        }

        function onSchoolChange() {
            if (!document.getElementById('section-list').classList.contains('hidden')) {
                loadStudents();
            }
        }

        async function startCamera() {
            try {
                mediaStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                const video = document.getElementById('cameraPreview');
                video.srcObject = mediaStream;
                video.classList.remove('hidden');
                document.getElementById('btnCapture').classList.remove('hidden');
                document.getElementById('photoPreview').classList.add('hidden');
            } catch (err) {
                alert('Camera access denied or unavailable. You can upload a photo file instead.');
            }
        }

        function capturePhoto() {
            const video = document.getElementById('cameraPreview');
            const canvas = document.getElementById('cameraCanvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
            document.getElementById('photoBase64').value = dataUrl;
            const img = document.getElementById('photoPreview');
            img.src = dataUrl;
            img.classList.remove('hidden');
            video.classList.add('hidden');
            document.getElementById('btnCapture').classList.add('hidden');
            if (mediaStream) {
                mediaStream.getTracks().forEach(t => t.stop());
            }
        }

        function previewFile(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = () => {
                document.getElementById('photoBase64').value = reader.result;
                const img = document.getElementById('photoPreview');
                img.src = reader.result;
                img.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        document.getElementById('studentForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const schoolId = document.getElementById('schoolSelect').value;
            if (schoolId == '0') {
                alert('Please select a school first!');
                return;
            }
            const payload = {
                id: document.getElementById('stuId').value,
                school_id: schoolId,
                operator_id: operatorId,
                name: document.getElementById('stuName').value,
                dob: document.getElementById('stuDob').value,
                father_name: document.getElementById('stuFather').value,
                mother_name: document.getElementById('stuMother').value,
                class_section: document.getElementById('stuClass').value,
                roll_number: document.getElementById('stuRoll').value,
                mobile: document.getElementById('stuMobile').value,
                blood_group: document.getElementById('stuBlood').value,
                address: document.getElementById('stuAddress').value,
                photo_base64: document.getElementById('photoBase64').value
            };
            const res = await fetch('api/students.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            alert(data.message);
            if (data.success) {
                resetStudentForm();
                loadTodayCount();
            }
        });

        function resetStudentForm() {
            document.getElementById('stuId').value = 0;
            document.getElementById('photoBase64').value = '';
            document.getElementById('studentForm').reset();
            document.getElementById('photoPreview').classList.add('hidden');
            document.getElementById('formTitle').innerText = 'Add New Student';
        }

        async function loadStudents() {
            const schoolId = document.getElementById('schoolSelect').value;
            const search = encodeURIComponent(document.getElementById('searchBox').value);
            const res = await fetch(`api/students.php?school_id=${schoolId}&search=${search}`);
            const data = await res.json();
            allStudentsCache = data.students || [];
            const tbody = document.getElementById('studentsBody');
            tbody.innerHTML = '';
            allStudentsCache.forEach(st => {
                const img = st.photo_path ? `<img src="${esc(st.photo_path)}" class="student-thumb">` : 'No Photo';
                tbody.innerHTML += `<tr>
                    <td>${img}</td>
                    <td><strong>${esc(st.name)}</strong></td>
                    <td>${esc(st.father_name || '-')}</td>
                    <td>${esc(st.class_section || '-')} / ${esc(st.roll_number || '-')}</td>
                    <td>${esc(st.mobile || '-')}</td>
                    <td><button class="btn btn-blue btn-sm" onclick="editStudent(${st.id})">Edit</button></td>
                </tr>`;
            });
        }

        function editStudent(id) {
            const st = allStudentsCache.find(s => s.id == id);
            if (!st) return;
            document.getElementById('schoolSelect').value = st.school_id;
            document.getElementById('stuId').value = st.id;
            document.getElementById('stuName').value = st.name || '';
            document.getElementById('stuDob').value = st.dob || '';
            document.getElementById('stuFather').value = st.father_name || '';
            document.getElementById('stuMother').value = st.mother_name || '';
            document.getElementById('stuClass').value = st.class_section || '';
            document.getElementById('stuRoll').value = st.roll_number || '';
            document.getElementById('stuMobile').value = st.mobile || '';
            document.getElementById('stuBlood').value = st.blood_group || '';
            document.getElementById('stuAddress').value = st.address || '';
            document.getElementById('formTitle').innerText = 'Edit Student #' + st.id;
            showSection('add');
        }

        function esc(str) {
            if (!str) return '';
            return String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        loadSchools();
        loadTodayCount();
    </script>
</body>
</html>
