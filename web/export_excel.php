<?php
require_once __DIR__ . '/includes/helpers.php';
requireWebAuth('admin');

$pdo = getDB();
ensureSchema($pdo);

$schoolId = isset($_GET['school_id']) ? (int)$_GET['school_id'] : 0;
$status   = $_GET['status'] ?? '';
$search   = trim($_GET['search'] ?? '');
$idsRaw   = trim($_GET['ids'] ?? '');

$where = [];
$params = [];

if ($idsRaw !== '') {
    $idList = array_filter(array_map('intval', explode(',', $idsRaw)));
    if ($idList) {
        $placeholders = implode(',', array_fill(0, count($idList), '?'));
        $where[] = "st.id IN ($placeholders)";
        $params = array_merge($params, $idList);
    }
} else {
    if ($schoolId > 0) { $where[] = "st.school_id = ?"; $params[] = $schoolId; }
    if ($status === 'verified') $where[] = "st.is_verified = 1";
    elseif ($status === 'pending') $where[] = "st.is_verified = 0";
    if ($search !== '') {
        $where[] = "(st.name LIKE ? OR st.roll_number LIKE ? OR st.mobile LIKE ? OR st.father_name LIKE ?)";
        $like = "%$search%";
        array_push($params, $like, $like, $like, $like);
    }
}

$sql = "SELECT st.id, st.unique_id, sc.name AS school_name, st.name, st.dob, st.father_name, st.mother_name,
               st.class_section, st.roll_number, st.mobile, st.address, st.blood_group,
               IF(st.is_verified=1, 'Verified', 'Pending') AS status,
               u.name AS operator_name, st.created_at
        FROM students st
        JOIN schools sc ON sc.id = st.school_id
        JOIN users u ON u.id = st.operator_id";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY st.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$filename = 'students_export_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($out, [
    'ID', 'Unique ID', 'School Name', 'Student Name', 'DOB', 'Father Name', 'Mother Name',
    'Class/Section', 'Roll Number', 'Mobile', 'Address', 'Blood Group',
    'Status', 'Operator', 'Created At'
]);

foreach ($rows as $r) {
    fputcsv($out, $r);
}
fclose($out);
exit;
