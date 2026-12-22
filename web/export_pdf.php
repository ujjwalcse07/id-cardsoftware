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

$sql = "SELECT st.*, sc.name AS school_name, sc.address AS school_address, sc.school_code,
               sc.card_orientation, sc.card_layout, bg.image_data AS bg_image
        FROM students st
        JOIN schools sc ON sc.id = st.school_id
        LEFT JOIN backgrounds bg ON bg.id = sc.background_id";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY st.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$baseHost = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students PDF Export - <?= APP_NAME ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 16px; color: #111827; background: #fff; }
        .no-print { margin-bottom: 18px; display: flex; gap: 10px; }
        .btn { padding: 8px 16px; background: #1E3A8A; color: #fff; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-weight: 600; }
        .btn-red { background: #DC2626; }
        .cards-grid { display: flex; flex-wrap: wrap; gap: 16px; }
        .id-card {
            width: 340px;
            height: 215px;
            position: relative;
            background-size: cover;
            background-position: center;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .id-card.portrait { width: 215px; height: 340px; }
        .id-field { position: absolute; white-space: nowrap; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn" onclick="window.print()">Print / Save as PDF</button>
        <a href="admin.php" class="btn btn-red">Back to Admin</a>
    </div>

    <div class="cards-grid">
        <?php foreach ($students as $s):
            $ori = ($s['card_orientation'] ?? 'landscape') === 'portrait' ? 'portrait' : 'landscape';
            $defaultBg = '';
            foreach (getDefaultBackgrounds() as $b) {
                if ($b['orientation'] === $ori) { $defaultBg = $b['image_url']; break; }
            }
            $bg = !empty($s['bg_image']) ? $s['bg_image'] : $defaultBg;
            $layout = !empty($s['card_layout']) ? (json_decode($s['card_layout'], true) ?: getDefaultCardLayout($ori)) : getDefaultCardLayout($ori);

            $uid = $s['unique_id'] ?: ('SCH' . str_pad($s['school_id'], 2, '0', STR_PAD_LEFT) . '-' . str_pad($s['id'], 4, '0', STR_PAD_LEFT));
            $verifyUrl = $baseHost . dirname($_SERVER['PHP_SELF']) . '/verify.php?uid=' . urlencode($uid);
            $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=" . urlencode($verifyUrl);

            $values = [
                'school_name'   => $s['school_name'],
                'school_addr'   => $s['school_address'],
                'unique_id'     => 'ID: ' . $uid,
                'name'          => $s['name'],
                'father_name'   => 'Father: ' . ($s['father_name'] ?: '-'),
                'mother_name'   => 'Mother: ' . ($s['mother_name'] ?: '-'),
                'dob'           => 'DOB: ' . ($s['dob'] ?: '-'),
                'class_section' => 'Class: ' . ($s['class_section'] ?: '-'),
                'roll_number'   => 'Roll: ' . ($s['roll_number'] ?: '-'),
                'mobile'        => 'Mob: ' . ($s['mobile'] ?: '-'),
                'blood_group'   => $s['blood_group'] ?: '',
                'address'       => 'Addr: ' . ($s['address'] ?: '-'),
            ];
        ?>
            <div class="id-card <?= $ori ?>" style="background-image: url('<?= htmlspecialchars($bg) ?>');">
                <?php foreach ($layout as $key => $cfg):
                    if (empty($cfg['visible'])) continue;
                    $x = (int)($cfg['x'] ?? 0);
                    $y = (int)($cfg['y'] ?? 0);
                    $size = (int)($cfg['size'] ?? 10);
                    $color = htmlspecialchars($cfg['color'] ?? '#111827');

                    if ($key === 'photo'):
                        $h = (int)($size * 1.15);
                        if (!empty($s['photo_path'])): ?>
                            <img src="<?= htmlspecialchars($s['photo_path']) ?>" class="id-field" style="left:<?=$x?>px; top:<?=$y?>px; width:<?=$size?>px; height:<?=$h?>px; object-fit:cover; border:1.5px solid <?=$color?>; border-radius:4px;">
                        <?php endif;
                    elseif ($key === 'qr_code'): ?>
                        <img src="<?= $qrUrl ?>" class="id-field" style="left:<?=$x?>px; top:<?=$y?>px; width:<?=$size?>px; height:<?=$size?>px; background:#fff; padding:2px; border-radius:3px;">
                    <?php else:
                        $val = ($key === 'custom_text') ? ($cfg['text'] ?? '') : ($values[$key] ?? '');
                        if ($val === '') continue;
                        $fw = !empty($cfg['bold']) ? '700' : '500'; ?>
                        <div class="id-field" style="left:<?=$x?>px; top:<?=$y?>px; font-size:<?=$size?>px; color:<?=$color?>; font-weight:<?=$fw?>;">
                            <?= htmlspecialchars($val) ?>
                        </div>
                    <?php endif;
                endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
