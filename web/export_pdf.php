<?php
require_once __DIR__ . '/includes/helpers.php';
requireWebAuth('admin');

$pdo = getDB();
$schoolId = isset($_GET['school_id']) ? (int)$_GET['school_id'] : 0;

$sql = "SELECT st.*, sc.name AS school_name, sc.address AS school_address
        FROM students st
        JOIN schools sc ON sc.id = st.school_id";
$params = [];
if ($schoolId > 0) {
    $sql .= " WHERE st.school_id = ?";
    $params[] = $schoolId;
}
$sql .= " ORDER BY st.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students PDF Export - <?= APP_NAME ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 20px; color: #111827; background: #fff; }
        .no-print { margin-bottom: 20px; display: flex; gap: 10px; }
        .btn { padding: 8px 16px; background: #1E3A8A; color: #fff; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: 600; }
        .btn-red { background: #DC2626; }
        .cards-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .id-card { border: 2px solid #1E3A8A; border-radius: 8px; padding: 12px; page-break-inside: avoid; background: #FDFBF7; }
        .id-header { background: #1E3A8A; color: #fff; padding: 8px; border-radius: 4px; text-align: center; margin-bottom: 10px; }
        .id-header h3 { margin: 0; font-size: 1rem; }
        .id-header p { margin: 2px 0 0; font-size: 0.75rem; opacity: 0.9; }
        .id-body { display: flex; gap: 12px; align-items: flex-start; }
        .id-photo { width: 85px; height: 100px; object-fit: cover; border: 1px solid #111827; border-radius: 4px; background: #eee; }
        .id-details { font-size: 0.82rem; line-height: 1.45; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn" onclick="window.print()">Print / Save as PDF</button>
        <a href="admin.php" class="btn btn-red">Back to Admin</a>
    </div>

    <div class="cards-grid">
        <?php foreach ($students as $s): ?>
            <div class="id-card">
                <div class="id-header">
                    <h3><?= htmlspecialchars($s['school_name']) ?></h3>
                    <p><?= htmlspecialchars($s['school_address']) ?></p>
                </div>
                <div class="id-body">
                    <?php if (!empty($s['photo_path'])): ?>
                        <img src="<?= htmlspecialchars($s['photo_path']) ?>" class="id-photo" alt="Photo">
                    <?php else: ?>
                        <div class="id-photo" style="display:flex;align-items:center;justify-content:center;font-size:0.7rem;">No Photo</div>
                    <?php endif; ?>
                    <div class="id-details">
                        <strong>Name:</strong> <?= htmlspecialchars($s['name']) ?><br>
                        <strong>Father:</strong> <?= htmlspecialchars($s['father_name'] ?: '-') ?><br>
                        <strong>Mother:</strong> <?= htmlspecialchars($s['mother_name'] ?: '-') ?><br>
                        <strong>DOB:</strong> <?= htmlspecialchars($s['dob'] ?: '-') ?> | <strong>Blood:</strong> <?= htmlspecialchars($s['blood_group'] ?: '-') ?><br>
                        <strong>Class:</strong> <?= htmlspecialchars($s['class_section'] ?: '-') ?> | <strong>Roll:</strong> <?= htmlspecialchars($s['roll_number'] ?: '-') ?><br>
                        <strong>Mobile:</strong> <?= htmlspecialchars($s['mobile'] ?: '-') ?><br>
                        <strong>Address:</strong> <?= htmlspecialchars($s['address'] ?: '-') ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
