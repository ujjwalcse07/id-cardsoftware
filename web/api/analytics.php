<?php
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    jsonResponse(['status' => 'ok']);
}

$pdo = getDB();
$operatorId = isset($_GET['operator_id']) ? (int)$_GET['operator_id'] : 0;

// School-wise analytics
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

// Operator-wise today's entry count
$operatorStats = $pdo->query("
    SELECT u.id, u.name, u.username,
           SUM(CASE WHEN DATE(st.created_at) = CURDATE() THEN 1 ELSE 0 END) AS today_entries,
           COUNT(st.id) AS total_entries
    FROM users u
    LEFT JOIN students st ON st.operator_id = u.id
    WHERE u.role = 'operator'
    GROUP BY u.id
    ORDER BY today_entries DESC
")->fetchAll();

$myTodayCount = 0;
if ($operatorId > 0) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE operator_id = ? AND DATE(created_at) = CURDATE()");
    $stmt->execute([$operatorId]);
    $myTodayCount = (int)$stmt->fetchColumn();
}

jsonResponse([
    'success'        => true,
    'school_stats'   => $schoolStats,
    'operator_stats' => $operatorStats,
    'my_today_count' => $myTodayCount
]);
