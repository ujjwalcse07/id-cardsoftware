<?php
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    jsonResponse(['status' => 'ok']);
}

try {
$pdo = getDB();
ensureSchema($pdo);
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $schoolId   = isset($_GET['school_id']) ? (int)$_GET['school_id'] : 0;
    $operatorId = isset($_GET['operator_id']) ? (int)$_GET['operator_id'] : 0;
    $status     = $_GET['status'] ?? '';
    $search     = trim($_GET['search'] ?? '');
    $today      = isset($_GET['today']) && $_GET['today'] == '1';

    $where = [];
    $params = [];

    if ($schoolId > 0) {
        $where[] = "st.school_id = ?";
        $params[] = $schoolId;
    }
    if ($operatorId > 0) {
        $where[] = "st.operator_id = ?";
        $params[] = $operatorId;
    }
    if ($status === 'verified') {
        $where[] = "st.is_verified = 1";
    } elseif ($status === 'pending') {
        $where[] = "st.is_verified = 0";
    }
    if ($today) {
        $where[] = "DATE(st.created_at) = CURDATE()";
    }
    if ($search !== '') {
        $where[] = "(st.name LIKE ? OR st.roll_number LIKE ? OR st.mobile LIKE ? OR st.father_name LIKE ?)";
        $like = "%$search%";
        array_push($params, $like, $like, $like, $like);
    }

    $sql = "SELECT st.*, sc.name AS school_name, u.name AS operator_name
            FROM students st
            JOIN schools sc ON sc.id = st.school_id
            JOIN users u ON u.id = st.operator_id";
    if ($where) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    $sql .= " ORDER BY st.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $students = $stmt->fetchAll();

    jsonResponse(['success' => true, 'students' => $students]);
}

if ($method === 'POST') {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true) ?: [];
    } else {
        $input = $_POST;
    }

    $action = $input['action'] ?? 'save';

    if ($action === 'verify') {
        $id = (int)($input['id'] ?? 0);
        $verifiedBy = (int)($input['verified_by'] ?? ($_SESSION['user']['id'] ?? 1));
        $status = isset($input['is_verified']) ? (int)$input['is_verified'] : 1;
        if ($id <= 0) {
            jsonResponse(['success' => false, 'message' => 'Invalid student ID'], 400);
        }
        $stmt = $pdo->prepare("UPDATE students SET is_verified = ?, verified_by = ?, verified_at = NOW() WHERE id = ?");
        $stmt->execute([$status, $verifiedBy, $id]);
        jsonResponse(['success' => true, 'message' => $status ? 'Student verified' : 'Verification removed']);
    }

    if ($action === 'bulk_verify') {
        $schoolId = (int)($input['school_id'] ?? 0);
        $verifiedBy = (int)($input['verified_by'] ?? ($_SESSION['user']['id'] ?? 1));
        if ($schoolId > 0) {
            $stmt = $pdo->prepare("UPDATE students SET is_verified = 1, verified_by = ?, verified_at = NOW() WHERE school_id = ? AND is_verified = 0");
            $stmt->execute([$verifiedBy, $schoolId]);
        } else {
            $stmt = $pdo->prepare("UPDATE students SET is_verified = 1, verified_by = ?, verified_at = NOW() WHERE is_verified = 0");
            $stmt->execute([$verifiedBy]);
        }
        jsonResponse(['success' => true, 'message' => 'All pending students verified!']);
    }

    $id           = (int)($input['id'] ?? 0);
    $schoolId     = (int)($input['school_id'] ?? 0);
    $operatorId   = (int)($input['operator_id'] ?? ($_SESSION['user']['id'] ?? 1));
    $name         = trim($input['name'] ?? '');
    $dob          = !empty($input['dob']) ? $input['dob'] : null;
    $fatherName   = trim($input['father_name'] ?? '');
    $motherName   = trim($input['mother_name'] ?? '');
    $classSection = trim($input['class_section'] ?? '');
    $rollNumber   = trim($input['roll_number'] ?? '');
    $mobile       = trim($input['mobile'] ?? '');
    $address      = trim($input['address'] ?? '');
    $bloodGroup   = trim($input['blood_group'] ?? '');

    if ($schoolId <= 0 || $name === '') {
        jsonResponse(['success' => false, 'message' => 'School and Student Name are required'], 400);
    }

    $photoPath = saveStudentPhoto($input['photo_base64'] ?? null, $_FILES['photo'] ?? []);

    if ($id > 0) {
        if ($photoPath !== null) {
            $stmt = $pdo->prepare("UPDATE students SET school_id=?, name=?, dob=?, father_name=?, mother_name=?, class_section=?, roll_number=?, mobile=?, address=?, blood_group=?, photo_path=? WHERE id=?");
            $stmt->execute([$schoolId, $name, $dob, $fatherName, $motherName, $classSection, $rollNumber, $mobile, $address, $bloodGroup, $photoPath, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE students SET school_id=?, name=?, dob=?, father_name=?, mother_name=?, class_section=?, roll_number=?, mobile=?, address=?, blood_group=? WHERE id=?");
            $stmt->execute([$schoolId, $name, $dob, $fatherName, $motherName, $classSection, $rollNumber, $mobile, $address, $bloodGroup, $id]);
        }
        jsonResponse(['success' => true, 'message' => 'Student updated successfully', 'id' => $id, 'photo_path' => $photoPath]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO students (school_id, operator_id, name, dob, father_name, mother_name, class_section, roll_number, mobile, address, blood_group, photo_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$schoolId, $operatorId, $name, $dob, $fatherName, $motherName, $classSection, $rollNumber, $mobile, $address, $bloodGroup, $photoPath]);
        $newId = (int)$pdo->lastInsertId();
        $scStmt = $pdo->prepare("SELECT school_code FROM schools WHERE id = ?");
        $scStmt->execute([$schoolId]);
        $scCode = trim($scStmt->fetchColumn() ?: '');
        if ($scCode === '') $scCode = 'SCH' . str_pad($schoolId, 2, '0', STR_PAD_LEFT);
        $uniqueId = strtoupper($scCode) . '-' . str_pad($newId, 4, '0', STR_PAD_LEFT);
        $pdo->prepare("UPDATE students SET unique_id = ? WHERE id = ?")->execute([$uniqueId, $newId]);
        jsonResponse(['success' => true, 'message' => 'Student added successfully', 'id' => $newId, 'unique_id' => $uniqueId, 'photo_path' => $photoPath]);
    }
}

if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        jsonResponse(['success' => false, 'message' => 'Invalid student ID'], 400);
    }
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    jsonResponse(['success' => true, 'message' => 'Student deleted']);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()], 500);
}
