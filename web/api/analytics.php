<?php
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    jsonResponse(['status' => 'ok']);
}

$pdo = getDB();
ensureSchema($pdo);
$operatorId = isset($_GET['operator_id']) ? (int)$_GET['operator_id'] : 0;
$detailOpId = isset($_GET['detail_operator_id']) ? (int)$_GET['detail_operator_id'] : 0;
$customDate = trim($_GET['custom_date'] ?? '');

$schoolStats = $pdo->query("
    SELECT s.id, s.name, s.address,
           COUNT(st.id) AS total_registered,
           SUM(CASE WHEN st.is_verified = 1 THEN 1 ELSE 0 END) AS total_verified,
           SUM(CASE WHEN st.is_verified = 0 AND st.id IS NOT NULL THEN 1 ELSE 0 END) AS total_pending
    FROM schools s
    LEFT JOIN students st ON st.school_id = s.id
    GROUP BY s.id
    ORDER BY total_registered DESC
")->fetchAll();

$operatorStats = $pdo->query("
    SELECT u.id, u.name, u.username, u.phone, u.is_active,
           SUM(CASE WHEN DATE(st.created_at) = CURDATE() THEN 1 ELSE 0 END) AS today_entries,
           SUM(CASE WHEN st.is_verified = 1 THEN 1 ELSE 0 END) AS total_verified,
           SUM(CASE WHEN st.is_verified = 0 AND st.id IS NOT NULL THEN 1 ELSE 0 END) AS total_pending,
           COUNT(st.id) AS total_entries
    FROM users u
    LEFT JOIN students st ON st.operator_id = u.id
    WHERE u.role = 'operator'
    GROUP BY u.id
    ORDER BY today_entries DESC
")->fetchAll();

$myTodayCount = 0;
$myTodayVerified = 0;
$myTodayPending = 0;
$myLast5Days = [];
$myCustomDate = null;

$targetOp = $detailOpId > 0 ? $detailOpId : $operatorId;
$operatorProfile = null;

if ($targetOp > 0) {
    $uStmt = $pdo->prepare("SELECT id, name, username, phone, is_active, created_at FROM users WHERE id = ?");
    $uStmt->execute([$targetOp]);
    $operatorProfile = $uStmt->fetch();

    $tStmt = $pdo->prepare("
        SELECT COUNT(*) AS total,
               SUM(CASE WHEN is_verified = 1 THEN 1 ELSE 0 END) AS verified,
               SUM(CASE WHEN is_verified = 0 THEN 1 ELSE 0 END) AS pending
        FROM students
        WHERE operator_id = ? AND DATE(created_at) = CURDATE()
    ");
    $tStmt->execute([$targetOp]);
    $tRow = $tStmt->fetch();
    $myTodayCount    = (int)($tRow['total'] ?? 0);
    $myTodayVerified = (int)($tRow['verified'] ?? 0);
    $myTodayPending  = (int)($tRow['pending'] ?? 0);

    $dStmt = $pdo->prepare("
        SELECT DATE_FORMAT(created_at, '%d-%m-%Y') AS entry_date,
               COUNT(*) AS total,
               SUM(CASE WHEN is_verified = 1 THEN 1 ELSE 0 END) AS verified,
               SUM(CASE WHEN is_verified = 0 THEN 1 ELSE 0 END) AS pending
        FROM students
        WHERE operator_id = ? AND created_at >= DATE_SUB(CURDATE(), INTERVAL 4 DAY)
        GROUP BY DATE(created_at), DATE_FORMAT(created_at, '%d-%m-%Y')
        ORDER BY DATE(created_at) DESC
    ");
    $dStmt->execute([$targetOp]);
    $myLast5Days = $dStmt->fetchAll();

    if ($customDate !== '') {
        $cStmt = $pdo->prepare("
            SELECT COUNT(*) AS total,
                   SUM(CASE WHEN is_verified = 1 THEN 1 ELSE 0 END) AS verified,
                   SUM(CASE WHEN is_verified = 0 THEN 1 ELSE 0 END) AS pending
            FROM students
            WHERE operator_id = ? AND DATE(created_at) = ?
        ");
        $cStmt->execute([$targetOp, $customDate]);
        $myCustomDate = $cStmt->fetch();
    }
}

jsonResponse([
    'success'          => true,
    'school_stats'     => $schoolStats,
    'operator_stats'   => $operatorStats,
    'operator_profile' => $operatorProfile,
    'my_today_count'   => $myTodayCount,
    'my_today_verified'=> $myTodayVerified,
    'my_today_pending' => $myTodayPending,
    'my_last_5_days'   => $myLast5Days,
    'custom_date_stats'=> $myCustomDate
]);
