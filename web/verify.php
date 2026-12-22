<?php
require_once __DIR__ . '/includes/helpers.php';

$uid = trim($_GET['uid'] ?? '');
$student = null;

if ($uid !== '') {
    $pdo = getDB();
    ensureSchema($pdo);
    $stmt = $pdo->prepare("
        SELECT st.*, sc.name AS school_name, sc.address AS school_address
        FROM students st
        JOIN schools sc ON sc.id = st.school_id
        WHERE st.unique_id = ? OR st.id = ?
        LIMIT 1
    ");
    $stmt->execute([$uid, (int)$uid]);
    $student = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Verification - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="brand"><?= APP_NAME ?> — ID Verification</div>
    </nav>

    <div class="container" style="max-width:520px; margin-top:32px;">
        <?php if ($student): ?>
            <div class="card animate-in" style="border-top:6px solid <?= $student['is_verified'] ? '#1E3A8A' : '#DC2626' ?>;">
                <div style="text-align:center; margin-bottom:16px;">
                    <?php if (!empty($student['photo_path'])): ?>
                        <img src="<?= htmlspecialchars($student['photo_path']) ?>" style="width:110px; height:125px; object-fit:cover; border-radius:10px; border:2px solid #1E3A8A;">
                    <?php endif; ?>
                    <h2 style="color:var(--blue-primary); margin-top:10px;"><?= htmlspecialchars($student['name']) ?></h2>
                    <div style="font-weight:700; color:#DC2626; margin:4px 0;">
                        Unique ID: <?= htmlspecialchars($student['unique_id'] ?: ('ID-' . $student['id'])) ?>
                    </div>
                    <span class="badge <?= $student['is_verified'] ? 'badge-blue' : 'badge-red' ?>">
                        <?= $student['is_verified'] ? '✓ Verified Student ID' : '⏳ Verification Pending' ?>
                    </span>
                </div>

                <table>
                    <tr><th>School</th><td><?= htmlspecialchars($student['school_name']) ?></td></tr>
                    <tr><th>Father's Name</th><td><?= htmlspecialchars($student['father_name'] ?: '-') ?></td></tr>
                    <tr><th>Mother's Name</th><td><?= htmlspecialchars($student['mother_name'] ?: '-') ?></td></tr>
                    <tr><th>Class / Roll</th><td><?= htmlspecialchars($student['class_section'] ?: '-') ?> / <?= htmlspecialchars($student['roll_number'] ?: '-') ?></td></tr>
                    <tr><th>Date of Birth</th><td><?= htmlspecialchars($student['dob'] ?: '-') ?></td></tr>
                    <tr><th>Mobile</th><td><?= htmlspecialchars($student['mobile'] ?: '-') ?></td></tr>
                    <tr><th>Blood Group</th><td><?= htmlspecialchars($student['blood_group'] ?: '-') ?></td></tr>
                    <tr><th>Address</th><td><?= htmlspecialchars($student['address'] ?: '-') ?></td></tr>
                </table>
            </div>
        <?php else: ?>
            <div class="card" style="text-align:center;">
                <h2 style="color:var(--red-accent);">ID Record Not Found</h2>
                <p style="color:var(--muted-text); margin-top:8px;">No student matched Unique ID: <strong><?= htmlspecialchars($uid) ?></strong></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
