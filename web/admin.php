<?php
require_once __DIR__ . '/includes/helpers.php';
$user = requireWebAuth('admin');
$allFields = getAllIdCardFields();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app-layout">
        <!-- Left Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="brand"><?= APP_NAME ?></div>
            <button class="nav-item active" onclick="showTab('analytics', this)">📊 Analytics & Overview</button>
            <button class="nav-item" onclick="showTab('schools', this)">🏫 Schools & Fields</button>
            <button class="nav-item" onclick="showTab('students', this)">🎓 Students & Export</button>
            <button class="nav-item" onclick="showTab('operators', this)">👥 Operators</button>
            <div class="sidebar-footer">
                <div style="font-size:0.85rem; opacity:0.85; margin-bottom:10px;">
                    Logged in as:<br><strong><?= htmlspecialchars($user['name']) ?></strong>
                </div>
                <a href="logout.php" class="btn btn-red btn-sm" style="width:100%; text-align:center;">Logout</a>
            </div>
        </aside>

        <main class="main-content">
            <div class="topbar">
                <h2 id="pageTitle" style="color:var(--blue-primary);">Analytics & Overview</h2>
                <button class="btn btn-cream btn-sm" onclick="document.getElementById('sidebar').classList.toggle('open')">☰ Menu</button>
            </div>

        <!-- TAB 1: ANALYTICS -->
        <div id="tab-analytics" class="tab-content">
            <div class="grid-3">
                <div class="stat-box">
                    <h3>Total Registered Students</h3>
                    <div class="number" id="statTotalStudents">0</div>
                </div>
                <div class="stat-box black">
                    <h3>Total Verified Students</h3>
                    <div class="number" id="statVerifiedStudents">0</div>
                </div>
                <div class="stat-box red">
                    <h3>Today's Entries (All Operators)</h3>
                    <div class="number" id="statTodayEntries">0</div>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom:10px; color:var(--blue-primary);">School-Wise Registration & Verification</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>School Name</th>
                                <th>Address</th>
                                <th>Registered</th>
                                <th>Verified</th>
                                <th>Pending</th>
                            </tr>
                        </thead>
                        <tbody id="analyticsSchoolBody"></tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom:10px; color:var(--blue-primary);">Operator-Wise Today's Entry</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Operator Name</th>
                                <th>Username</th>
                                <th>Today's Entries</th>
                                <th>Total Entries</th>
                            </tr>
                        </thead>
                        <tbody id="analyticsOperatorBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 2: SCHOOLS -->
        <div id="tab-schools" class="tab-content hidden">
            <div class="card card-cream">
                <h3 style="margin-bottom:12px;">Add / Edit School</h3>
                <form id="schoolForm">
                    <input type="hidden" id="schoolId" value="0">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>School Name *</label>
                            <input type="text" id="schoolName" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Contact Phone</label>
                            <input type="text" id="schoolPhone" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>School Address *</label>
                        <input type="text" id="schoolAddress" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Required ID Card Fields:</label>
                        <div style="display:flex; flex-wrap:wrap; gap:12px; margin-top:6px;" id="fieldsContainer">
                            <?php foreach ($allFields as $key => $label): ?>
                                <label style="font-weight:normal; display:flex; align-items:center; gap:5px;">
                                    <input type="checkbox" class="school-field-cb" value="<?= $key ?>" checked> <?= htmlspecialchars($label) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <div style="display:flex; gap:8px; margin-top:10px; max-width:420px;">
                            <input type="text" id="customFieldInput" class="form-control" placeholder="Add custom detail (e.g. Bus Route, House)">
                            <button type="button" class="btn btn-black btn-sm" onclick="addCustomField()">+ Add</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-blue">Save School</button>
                    <button type="button" class="btn btn-cream" onclick="resetSchoolForm()">Clear</button>
                </form>
            </div>

            <div class="card">
                <h3>All Schools</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>School Name</th>
                                <th>Address</th>
                                <th>Students</th>
                                <th>Verified</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="schoolsBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 3: STUDENTS & EXPORT -->
        <div id="tab-students" class="tab-content hidden">
            <div class="card card-cream">
                <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end; justify-content:space-between;">
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
                        <div>
                            <label style="font-size:0.85rem; font-weight:600;">Filter by School</label>
                            <select id="filterSchool" class="form-control" onchange="loadStudents()">
                                <option value="0">All Schools</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.85rem; font-weight:600;">Search Student</label>
                            <input type="text" id="searchStudent" class="form-control" placeholder="Name, Roll, Mobile..." oninput="loadStudents()">
                        </div>
                    </div>
                    <div style="display:flex; gap:8px;">
                        <button class="btn btn-blue" onclick="exportExcel()">Export Excel (CSV)</button>
                        <button class="btn btn-black" onclick="exportPDF()">Export PDF / Print</button>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>School</th>
                                <th>Father's Name</th>
                                <th>Class / Roll</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="studentsBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: OPERATORS -->
        <div id="tab-operators" class="tab-content hidden">
            <div class="card card-cream">
                <h3 style="margin-bottom:12px;">Add New Operator</h3>
                <form id="operatorForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" id="opName" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Username (Login ID) *</label>
                            <input type="text" id="opUsername" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password *</label>
                            <input type="password" id="opPassword" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" id="opPhone" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-blue">Create Operator</button>
                </form>
            </div>

            <div class="card">
                <h3>All Operators</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Phone</th>
                                <th>Today's Entries</th>
                                <th>Total Entries</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="operatorsBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function addCustomField() {
            const inp = document.getElementById('customFieldInput');
            const val = inp.value.trim();
            if (!val) return;
            const key = val.toLowerCase().replace(/[^a-z0-9]+/g, '_');
            const container = document.getElementById('fieldsContainer');
            const lbl = document.createElement('label');
            lbl.style.cssText = 'font-weight:normal; display:flex; align-items:center; gap:5px;';
            lbl.innerHTML = `<input type="checkbox" class="school-field-cb" value="${esc(key)}" checked> ${esc(val)}`;
            container.appendChild(lbl);
            inp.value = '';
        }

        function showTab(tabName, btn) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
            const tabEl = document.getElementById('tab-' + tabName);
            tabEl.classList.remove('hidden');
            tabEl.classList.add('animate-in');
            btn.classList.add('active');
            document.getElementById('pageTitle').innerText = btn.innerText.replace(/^[^\w]+/, '');
            document.getElementById('sidebar').classList.remove('open');
            if (tabName === 'analytics') loadAnalytics();
            if (tabName === 'schools') loadSchools();
            if (tabName === 'students') { loadSchoolsDropdown(); loadStudents(); }
            if (tabName === 'operators') loadOperators();
        }

        async function loadAnalytics() {
            const res = await fetch('api/analytics.php');
            const data = await res.json();
            if (!data.success) return;

            let totalReg = 0, totalVer = 0, totalToday = 0;
            const sb = document.getElementById('analyticsSchoolBody');
            sb.innerHTML = '';
            data.school_stats.forEach(s => {
                totalReg += parseInt(s.total_registered || 0);
                totalVer += parseInt(s.total_verified || 0);
                sb.innerHTML += `<tr>
                    <td><strong>${esc(s.name)}</strong></td>
                    <td>${esc(s.address)}</td>
                    <td><span class="badge badge-blue">${s.total_registered}</span></td>
                    <td><span class="badge badge-black">${s.total_verified}</span></td>
                    <td><span class="badge badge-red">${s.total_pending}</span></td>
                </tr>`;
            });

            const ob = document.getElementById('analyticsOperatorBody');
            ob.innerHTML = '';
            data.operator_stats.forEach(o => {
                totalToday += parseInt(o.today_entries || 0);
                ob.innerHTML += `<tr>
                    <td><strong>${esc(o.name)}</strong></td>
                    <td>${esc(o.username)}</td>
                    <td><span class="badge badge-blue">${o.today_entries}</span></td>
                    <td>${o.total_entries}</td>
                </tr>`;
            });

            document.getElementById('statTotalStudents').innerText = totalReg;
            document.getElementById('statVerifiedStudents').innerText = totalVer;
            document.getElementById('statTodayEntries').innerText = totalToday;
        }

        async function loadSchools() {
            const res = await fetch('api/schools.php');
            const data = await res.json();
            const tbody = document.getElementById('schoolsBody');
            tbody.innerHTML = '';
            data.schools.forEach(s => {
                tbody.innerHTML += `<tr>
                    <td><strong>${esc(s.name)}</strong></td>
                    <td>${esc(s.address)}</td>
                    <td>${s.total_students}</td>
                    <td>${s.verified_students}</td>
                    <td>
                        <button class="btn btn-red btn-sm" onclick="deleteSchool(${s.id})">Delete</button>
                    </td>
                </tr>`;
            });
        }

        async function loadSchoolsDropdown() {
            const res = await fetch('api/schools.php');
            const data = await res.json();
            const sel = document.getElementById('filterSchool');
            const current = sel.value;
            sel.innerHTML = '<option value="0">All Schools</option>';
            data.schools.forEach(s => {
                sel.innerHTML += `<option value="${s.id}">${esc(s.name)}</option>`;
            });
            sel.value = current;
        }

        document.getElementById('schoolForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const fields = Array.from(document.querySelectorAll('.school-field-cb:checked')).map(cb => cb.value);
            const payload = {
                id: document.getElementById('schoolId').value,
                name: document.getElementById('schoolName').value,
                address: document.getElementById('schoolAddress').value,
                contact_phone: document.getElementById('schoolPhone').value,
                required_fields: fields
            };
            const res = await fetch('api/schools.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            alert(data.message);
            resetSchoolForm();
            loadSchools();
        });

        function resetSchoolForm() {
            document.getElementById('schoolId').value = 0;
            document.getElementById('schoolForm').reset();
        }

        async function deleteSchool(id) {
            if (!confirm('Delete this school and all its students?')) return;
            await fetch('api/schools.php?id=' + id, { method: 'DELETE' });
            loadSchools();
        }

        async function loadStudents() {
            const schoolId = document.getElementById('filterSchool').value;
            const search = encodeURIComponent(document.getElementById('searchStudent').value);
            const res = await fetch(`api/students.php?school_id=${schoolId}&search=${search}`);
            const data = await res.json();
            const tbody = document.getElementById('studentsBody');
            tbody.innerHTML = '';
            data.students.forEach(st => {
                const img = st.photo_path ? `<img src="${esc(st.photo_path)}" class="student-thumb">` : 'No Photo';
                const statusBadge = st.is_verified == 1
                    ? '<span class="badge badge-blue">Verified</span>'
                    : '<span class="badge badge-red">Pending</span>';
                tbody.innerHTML += `<tr>
                    <td>${img}</td>
                    <td><strong>${esc(st.name)}</strong></td>
                    <td>${esc(st.school_name)}</td>
                    <td>${esc(st.father_name || '-')}</td>
                    <td>${esc(st.class_section || '-')} / ${esc(st.roll_number || '-')}</td>
                    <td>${esc(st.mobile || '-')}</td>
                    <td>${statusBadge}</td>
                    <td>
                        <button class="btn btn-blue-light btn-sm" onclick="toggleVerify(${st.id}, ${st.is_verified == 1 ? 0 : 1})">
                            ${st.is_verified == 1 ? 'Unverify' : 'Verify'}
                        </button>
                        <button class="btn btn-red btn-sm" onclick="deleteStudent(${st.id})">Delete</button>
                    </td>
                </tr>`;
            });
        }

        async function toggleVerify(id, status) {
            await fetch('api/students.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ action: 'verify', id, is_verified: status })
            });
            loadStudents();
        }

        async function deleteStudent(id) {
            if (!confirm('Delete this student?')) return;
            await fetch('api/students.php?id=' + id, { method: 'DELETE' });
            loadStudents();
        }

        function exportExcel() {
            const schoolId = document.getElementById('filterSchool').value;
            window.location.href = 'export_excel.php?school_id=' + schoolId;
        }

        function exportPDF() {
            const schoolId = document.getElementById('filterSchool').value;
            window.open('export_pdf.php?school_id=' + schoolId, '_blank');
        }

        async function loadOperators() {
            const res = await fetch('api/operators.php');
            const data = await res.json();
            const tbody = document.getElementById('operatorsBody');
            tbody.innerHTML = '';
            data.operators.forEach(op => {
                const badge = op.is_active == 1
                    ? '<span class="badge badge-blue">Active</span>'
                    : '<span class="badge badge-red">Inactive</span>';
                tbody.innerHTML += `<tr>
                    <td><strong>${esc(op.name)}</strong></td>
                    <td>${esc(op.username)}</td>
                    <td>${esc(op.phone || '-')}</td>
                    <td>${op.today_entries}</td>
                    <td>${op.total_entries}</td>
                    <td>${badge}</td>
                    <td>
                        <button class="btn btn-cream btn-sm" onclick="toggleOperator(${op.id})">
                            ${op.is_active == 1 ? 'Deactivate' : 'Activate'}
                        </button>
                    </td>
                </tr>`;
            });
        }

        document.getElementById('operatorForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                name: document.getElementById('opName').value,
                username: document.getElementById('opUsername').value,
                password: document.getElementById('opPassword').value,
                phone: document.getElementById('opPhone').value
            };
            const res = await fetch('api/operators.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            alert(data.message);
            if (data.success) {
                document.getElementById('operatorForm').reset();
                loadOperators();
            }
        });

        async function toggleOperator(id) {
            await fetch('api/operators.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ action: 'toggle', id })
            });
            loadOperators();
        }

        function esc(str) {
            if (!str) return '';
            return String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        loadAnalytics();
    </script>
        </main>
    </div>
</body>
</html>
