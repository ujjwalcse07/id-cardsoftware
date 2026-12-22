<?php
require_once __DIR__ . '/includes/helpers.php';
requireWebAuth('admin');

$pdo = getDB();
$schoolId = isset($_GET['school_id']) ? (int)$_GET['school_id'] : 0;

$sql = "SELECT st.id, sc.name AS school_name, st.name, st.dob, st.father_name, st.mother_name,
               st.class_section, st.roll_number, st.mobile, st.address, st.blood_group,
               IF(st.is_verified=1, 'Verified', 'Pending') AS status,
               u.name AS operator_name, st.created_at
        FROM students st
        JOIN schools sc ON sc.id = st.school_id
        JOIN users u ON u.id = st.operator_id";
$params = [];
if ($schoolId > 0) {
    $sql .= " WHERE st.school_id = ?";
    $params[] = $schoolId;
}
$sql .= " ORDER BY st.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$filename = 'students_export_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
// UTF-8 BOM for Excel
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($out, [
    'ID', 'School Name', 'Student Name', 'DOB', 'Father Name', 'Mother Name',
    'Class/Section', 'Roll Number', 'Mobile', 'Address', 'Blood Group',
    'Status', 'Operator', 'Created At'
]);

foreach ($rows as $r) {
    fputcsv($out, $r);
}
fclose($out);
exit;
