<?php
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    jsonResponse(['status' => 'ok']);
}

$pdo = getDB();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("
        SELECT u.id, u.name, u.username, u.phone, u.is_active, u.created_at,
               (SELECT COUNT(*) FROM students st WHERE st.operator_id = u.id AND DATE(st.created_at) = CURDATE()) AS today_entries,
               (SELECT COUNT(*) FROM students st WHERE st.operator_id = u.id) AS total_entries
        FROM users u
        WHERE u.role = 'operator'
        ORDER BY u.id DESC
    ");
    jsonResponse(['success' => true, 'operators' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $action = $input['action'] ?? 'create';

    if ($action === 'toggle') {
        $id = (int)($input['id'] ?? 0);
        $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ? AND role = 'operator'")->execute([$id]);
        jsonResponse(['success' => true, 'message' => 'Operator status updated']);
    }

    $name     = trim($input['name'] ?? '');
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';
    $phone    = trim($input['phone'] ?? '');

    if ($name === '' || $username === '' || $password === '') {
        jsonResponse(['success' => false, 'message' => 'Name, username, and password are required'], 400);
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, username, password_hash, role, phone) VALUES (?, ?, ?, 'operator', ?)");
        $stmt->execute([$name, $username, $hash, $phone]);
        jsonResponse(['success' => true, 'message' => 'Operator created', 'id' => (int)$pdo->lastInsertId()]);
    } catch (PDOException $e) {
        jsonResponse(['success' => false, 'message' => 'Username already exists'], 409);
    }
}

jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
