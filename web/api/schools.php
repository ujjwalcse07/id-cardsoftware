<?php
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    jsonResponse(['status' => 'ok']);
}

$pdo = getDB();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("
        SELECT s.*,
               (SELECT COUNT(*) FROM students st WHERE st.school_id = s.id) AS total_students,
               (SELECT COUNT(*) FROM students st WHERE st.school_id = s.id AND st.is_verified = 1) AS verified_students
        FROM schools s
        ORDER BY s.id DESC
    ");
    $schools = $stmt->fetchAll();
    foreach ($schools as &$sc) {
        $sc['required_fields'] = $sc['required_fields'] ? json_decode($sc['required_fields'], true) : array_keys(getAllIdCardFields());
    }
    jsonResponse(['success' => true, 'schools' => $schools]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $id = isset($input['id']) ? (int)$input['id'] : 0;
    $name = trim($input['name'] ?? '');
    $address = trim($input['address'] ?? '');
    $contact_phone = trim($input['contact_phone'] ?? '');
    $school_code = strtoupper(trim($input['school_code'] ?? ''));
    $fields = $input['required_fields'] ?? array_keys(getAllIdCardFields());
    if (is_string($fields)) {
        $fields = json_decode($fields, true) ?: array_keys(getAllIdCardFields());
    }
    $fieldsJson = json_encode(array_values($fields));

    if ($name === '' || $address === '') {
        jsonResponse(['success' => false, 'message' => 'School name and address are required'], 400);
    }

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE schools SET name = ?, address = ?, contact_phone = ?, school_code = ?, required_fields = ? WHERE id = ?");
        $stmt->execute([$name, $address, $contact_phone, $school_code ?: null, $fieldsJson, $id]);
        jsonResponse(['success' => true, 'message' => 'School updated', 'id' => $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO schools (name, address, contact_phone, school_code, required_fields) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $address, $contact_phone, $school_code ?: null, $fieldsJson]);
        jsonResponse(['success' => true, 'message' => 'School added', 'id' => (int)$pdo->lastInsertId()]);
    }
}

if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        jsonResponse(['success' => false, 'message' => 'Invalid school ID'], 400);
    }
    $stmt = $pdo->prepare("DELETE FROM schools WHERE id = ?");
    $stmt->execute([$id]);
    jsonResponse(['success' => true, 'message' => 'School deleted']);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
