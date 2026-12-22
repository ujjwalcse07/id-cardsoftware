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
    <?php include __DIR__ . '/includes/admin_sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <h2 style="color:var(--blue-primary);">Admin Dashboard</h2>
            <button class="btn btn-cream btn-sm menu-toggle-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰ Menu</button>
        </div>

        <!-- Quick Sub-Tabs -->
        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px;">
            <button class="btn btn-blue" id="subBtnStudents" onclick="switchSection('students')">🎓 Students &amp; Export</button>
            <button class="btn btn-cream" id="subBtnSchools" onclick="switchSection('schools')">🏫 Schools &amp; Fields</button>
            <button class="btn btn-cream" id="subBtnOperators" onclick="switchSection('operators')">👥 Operators</button>
        </div>

        <!-- SECTION: STUDENTS & EXPORT -->
        <div id="sec-students" class="animate-in">
            <div class="card card-cream">
                <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end; justify-content:space-between;">
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
                        <div>
                            <label style="font-size:0.85rem; font-weight:600;">School</label>
                            <select id="filterSchool" class="form-control" onchange="loadStudents()">
                                <option value="0">All Schools</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.85rem; font-weight:600;">Status</label>
                            <select id="filterStatus" class="form-control" onchange="loadStudents()">
                                <option value="">All Status</option>
                                <option value="verified">Verified</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.85rem; font-weight:600;">Sort</label>
                            <select id="sortStudents" class="form-control" onchange="renderStudentsTable()">
                                <option value="newest">Newest First</option>
                                <option value="name">Name (A-Z)</option>
                                <option value="roll">Roll Number</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.85rem; font-weight:600;">Search</label>
                            <input type="text" id="searchStudent" class="form-control" placeholder="Name, Roll, Mobile..." oninput="loadStudents()">
                        </div>
                    </div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <button class="btn btn-red" onclick="bulkVerify()">✓ Verify All Pending</button>
                        <button class="btn btn-blue" onclick="exportExcel()">Export Excel</button>
                        <button class="btn btn-black" onclick="exportPDF()">Export PDF / Print</button>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAllCb" onchange="toggleAllStudents(this.checked)"></th>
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

        <!-- SECTION: SCHOOLS -->
        <div id="sec-schools" class="hidden animate-in">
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
                            <label>School Unique Code (e.g. DAV, SXS)</label>
                            <input type="text" id="schoolCode" class="form-control" placeholder="e.g. DAV">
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

        <!-- SECTION: OPERATORS -->
        <div id="sec-operators" class="hidden animate-in">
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
    </main>
</div>

<!-- VIEW & EDIT STUDENT MODAL -->
<div id="studentModal" class="modal-backdrop hidden">
    <div class="modal-box">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 style="color:var(--blue-primary);">Student Details &amp; Edit</h3>
            <button class="btn btn-cream btn-sm" onclick="closeStudentModal()">✕</button>
        </div>
        <div style="display:flex; gap:16px; align-items:center; margin-bottom:16px; padding:12px; background:var(--cream-bg); border-radius:10px;">
            <img id="mPhoto" src="" style="width:76px; height:88px; object-fit:cover; border-radius:8px; border:1px solid #ccc;" alt="Photo">
            <div style="font-size:0.88rem;">
                <div><strong>School:</strong> <span id="mSchoolName"></span></div>
                <div><strong>Added By:</strong> <span id="mOperatorName"></span></div>
                <div><strong>Created:</strong> <span id="mCreated"></span></div>
            </div>
        </div>
        <form id="editStudentForm">
            <input type="hidden" id="mId">
            <input type="hidden" id="mSchoolId">
            <div class="form-grid">
                <div class="form-group"><label>Student Name *</label><input type="text" id="mName" class="form-control" required></div>
                <div class="form-group"><label>Date of Birth *</label><input type="date" id="mDob" class="form-control" required></div>
                <div class="form-group"><label>Father's Name *</label><input type="text" id="mFather" class="form-control" required></div>
                <div class="form-group"><label>Mother's Name *</label><input type="text" id="mMother" class="form-control" required></div>
                <div class="form-group"><label>Class / Section *</label><input type="text" id="mClass" class="form-control" required></div>
                <div class="form-group"><label>Roll Number *</label><input type="text" id="mRoll" class="form-control" required></div>
                <div class="form-group"><label>Mobile *</label><input type="text" id="mMobile" class="form-control" required></div>
                <div class="form-group"><label>Blood Group (Optional)</label><input type="text" id="mBlood" class="form-control"></div>
            </div>
            <div class="form-group"><label>Address *</label><input type="text" id="mAddress" class="form-control" required></div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-cream" onclick="closeStudentModal()">Cancel</button>
                <button type="submit" class="btn btn-blue">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    let studentsCache = [];
    let schoolsCache = [];

    function switchSection(sec) {
        ['students', 'schools', 'operators'].forEach(s => {
            document.getElementById('sec-' + s).classList.toggle('hidden', s !== sec);
            const btn = document.getElementById('subBtn' + s.charAt(0).toUpperCase() + s.slice(1));
            btn.className = 'btn ' + (s === sec ? 'btn-blue' : 'btn-cream');
        });
        if (sec === 'students') { loadSchoolsDropdown(); loadStudents(); }
        if (sec === 'schools') loadSchools();
        if (sec === 'operators') loadOperators();
    }

    async function loadSchoolsDropdown() {
        const res = await fetch('api/schools.php');
        const data = await res.json();
        const sel = document.getElementById('filterSchool');
        const cur = sel.value;
        sel.innerHTML = '<option value="0">All Schools</option>';
        (data.schools || []).forEach(s => sel.innerHTML += `<option value="${s.id}">${esc(s.name)}</option>`);
        sel.value = cur;
    }

    async function loadStudents() {
        const schoolId = document.getElementById('filterSchool').value;
        const status = document.getElementById('filterStatus').value;
        const search = encodeURIComponent(document.getElementById('searchStudent').value);
        const res = await fetch(`api/students.php?school_id=${schoolId}&status=${status}&search=${search}`);
        const data = await res.json();
        studentsCache = data.students || [];
        renderStudentsTable();
    }

    function renderStudentsTable() {
        const sortBy = document.getElementById('sortStudents').value;
        const list = [...studentsCache];
        if (sortBy === 'name') list.sort((a, b) => (a.name || '').localeCompare(b.name || ''));
        if (sortBy === 'roll') list.sort((a, b) => (a.roll_number || '').localeCompare(b.roll_number || ''));

        const tbody = document.getElementById('studentsBody');
        tbody.innerHTML = '';
        list.forEach(st => {
            const img = st.photo_path ? `<img src="${esc(st.photo_path)}" class="student-thumb">` : 'No Photo';
            const badge = st.is_verified == 1
                ? '<span class="badge badge-blue">Verified</span>'
                : '<span class="badge badge-red">Pending</span>';
            tbody.innerHTML += `<tr>
                <td><input type="checkbox" class="stu-cb" value="${st.id}"></td>
                <td>${img}</td>
                <td><strong>${esc(st.name)}</strong><br><small style="color:var(--red-accent);">${esc(st.unique_id || '')}</small></td>
                <td>${esc(st.school_name)}</td>
                <td>${esc(st.father_name || '-')}</td>
                <td>${esc(st.class_section || '-')} / ${esc(st.roll_number || '-')}</td>
                <td>${esc(st.mobile || '-')}</td>
                <td>${badge}</td>
                <td style="display:flex; gap:6px; flex-wrap:wrap;">
                    <button class="btn btn-black btn-sm" onclick="openStudentModal(${st.id})">View Details</button>
                    <button class="btn btn-blue-light btn-sm" onclick="toggleVerify(${st.id}, ${st.is_verified == 1 ? 0 : 1})">
                        ${st.is_verified == 1 ? 'Unverify' : 'Verify'}
                    </button>
                    <button class="btn btn-red btn-sm" onclick="deleteStudent(${st.id})">Delete</button>
                </td>
            </tr>`;
        });
    }

    function toggleAllStudents(checked) {
        document.querySelectorAll('.stu-cb').forEach(cb => cb.checked = checked);
    }

    function getExportParams() {
        const selectedIds = Array.from(document.querySelectorAll('.stu-cb:checked')).map(cb => cb.value);
        if (selectedIds.length > 0) {
            return 'ids=' + encodeURIComponent(selectedIds.join(','));
        }
        const schoolId = document.getElementById('filterSchool').value;
        const status = document.getElementById('filterStatus').value;
        const search = encodeURIComponent(document.getElementById('searchStudent').value);
        return `school_id=${schoolId}&status=${status}&search=${search}`;
    }

    function openStudentModal(id) {
        const st = studentsCache.find(s => s.id == id);
        if (!st) return;
        document.getElementById('mId').value = st.id;
        document.getElementById('mSchoolId').value = st.school_id;
        document.getElementById('mPhoto').src = st.photo_path || '';
        document.getElementById('mSchoolName').innerText = st.school_name || '';
        document.getElementById('mOperatorName').innerText = st.operator_name || '';
        document.getElementById('mCreated').innerText = st.created_at || '';
        document.getElementById('mName').value = st.name || '';
        document.getElementById('mDob').value = st.dob || '';
        document.getElementById('mFather').value = st.father_name || '';
        document.getElementById('mMother').value = st.mother_name || '';
        document.getElementById('mClass').value = st.class_section || '';
        document.getElementById('mRoll').value = st.roll_number || '';
        document.getElementById('mMobile').value = st.mobile || '';
        document.getElementById('mBlood').value = st.blood_group || '';
        document.getElementById('mAddress').value = st.address || '';
        document.getElementById('studentModal').classList.remove('hidden');
    }

    function closeStudentModal() {
        document.getElementById('studentModal').classList.add('hidden');
    }

    document.getElementById('editStudentForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            id: document.getElementById('mId').value,
            school_id: document.getElementById('mSchoolId').value,
            name: document.getElementById('mName').value,
            dob: document.getElementById('mDob').value,
            father_name: document.getElementById('mFather').value,
            mother_name: document.getElementById('mMother').value,
            class_section: document.getElementById('mClass').value,
            roll_number: document.getElementById('mRoll').value,
            mobile: document.getElementById('mMobile').value,
            blood_group: document.getElementById('mBlood').value,
            address: document.getElementById('mAddress').value
        };
        const res = await fetch('api/students.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        showToast(data.message, !data.success);
        if (data.success) { closeStudentModal(); loadStudents(); }
    });

    async function toggleVerify(id, status) {
        const res = await fetch('api/students.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'verify', id, is_verified: status })
        });
        const data = await res.json();
        showToast(data.message, !data.success);
        loadStudents();
    }

    async function bulkVerify() {
        if (!confirm('Verify all pending students in the selected filter?')) return;
        const schoolId = document.getElementById('filterSchool').value;
        const res = await fetch('api/students.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'bulk_verify', school_id: schoolId })
        });
        const data = await res.json();
        showToast(data.message, !data.success);
        loadStudents();
    }

    async function deleteStudent(id) {
        if (!confirm('Delete this student?')) return;
        await fetch('api/students.php?id=' + id, { method: 'DELETE' });
        showToast('Student deleted');
        loadStudents();
    }

    function exportExcel() {
        window.location.href = 'export_excel.php?' + getExportParams();
    }

    function exportPDF() {
        window.open('export_pdf.php?' + getExportParams(), '_blank');
    }

    function addCustomField() {
        const inp = document.getElementById('customFieldInput');
        const val = inp.value.trim();
        if (!val) return;
        const key = val.toLowerCase().replace(/[^a-z0-9]+/g, '_');
        const lbl = document.createElement('label');
        lbl.style.cssText = 'font-weight:normal; display:flex; align-items:center; gap:5px;';
        lbl.innerHTML = `<input type="checkbox" class="school-field-cb" value="${esc(key)}" checked> ${esc(val)}`;
        document.getElementById('fieldsContainer').appendChild(lbl);
        inp.value = '';
    }

    async function loadSchools() {
        const res = await fetch('api/schools.php');
        const data = await res.json();
        schoolsCache = data.schools || [];
        const tbody = document.getElementById('schoolsBody');
        tbody.innerHTML = '';
        schoolsCache.forEach(s => {
            tbody.innerHTML += `<tr>
                <td><strong>${esc(s.name)}</strong><br><small style="color:var(--blue-primary);">${esc(s.school_code || '')}</small></td>
                <td>${esc(s.address)}</td>
                <td>${s.total_students}</td>
                <td>${s.verified_students}</td>
                <td style="display:flex; gap:6px; flex-wrap:wrap;">
                    <button class="btn btn-blue btn-sm" onclick="viewSchoolStudents(${s.id})">Students</button>
                    <button class="btn btn-black btn-sm" onclick="editSchool(${s.id})">Edit</button>
                    <button class="btn btn-red btn-sm" onclick="deleteSchool(${s.id})">Delete</button>
                </td>
            </tr>`;
        });
    }

    function editSchool(id) {
        const s = schoolsCache.find(x => x.id == id);
        if (!s) return;
        document.getElementById('schoolId').value = s.id;
        document.getElementById('schoolName').value = s.name || '';
        document.getElementById('schoolCode').value = s.school_code || '';
        document.getElementById('schoolPhone').value = s.contact_phone || '';
        document.getElementById('schoolAddress').value = s.address || '';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function viewSchoolStudents(id) {
        switchSection('students');
        setTimeout(() => {
            document.getElementById('filterSchool').value = id;
            loadStudents();
        }, 150);
    }

    document.getElementById('schoolForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fields = Array.from(document.querySelectorAll('.school-field-cb:checked')).map(cb => cb.value);
        const res = await fetch('api/schools.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                id: document.getElementById('schoolId').value,
                name: document.getElementById('schoolName').value,
                school_code: document.getElementById('schoolCode').value,
                address: document.getElementById('schoolAddress').value,
                contact_phone: document.getElementById('schoolPhone').value,
                required_fields: fields
            })
        });
        const data = await res.json();
        showToast(data.message, !data.success);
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
        showToast('School deleted');
        loadSchools();
    }

    async function loadOperators() {
        const res = await fetch('api/operators.php');
        const data = await res.json();
        const tbody = document.getElementById('operatorsBody');
        tbody.innerHTML = '';
        (data.operators || []).forEach(op => {
            const badge = op.is_active == 1 ? '<span class="badge badge-blue">Active</span>' : '<span class="badge badge-red">Inactive</span>';
            tbody.innerHTML += `<tr>
                <td><strong>${esc(op.name)}</strong></td>
                <td>${esc(op.username)}</td>
                <td>${esc(op.phone || '-')}</td>
                <td>${op.today_entries}</td>
                <td>${op.total_entries}</td>
                <td>${badge}</td>
                <td><button class="btn btn-cream btn-sm" onclick="toggleOperator(${op.id})">${op.is_active == 1 ? 'Deactivate' : 'Activate'}</button></td>
            </tr>`;
        });
    }

    document.getElementById('operatorForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const res = await fetch('api/operators.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                name: document.getElementById('opName').value,
                username: document.getElementById('opUsername').value,
                password: document.getElementById('opPassword').value,
                phone: document.getElementById('opPhone').value
            })
        });
        const data = await res.json();
        showToast(data.message, !data.success);
        if (data.success) { document.getElementById('operatorForm').reset(); loadOperators(); }
    });

    async function toggleOperator(id) {
        await fetch('api/operators.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ action: 'toggle', id })
        });
        loadOperators();
    }

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    loadSchoolsDropdown();
    loadStudents();
</script>
</body>
</html>
