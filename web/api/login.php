<?php
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    jsonResponse(['status' => 'ok']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$username = trim($input['username'] ?? '');
$password = $input['password'] ?? '';

if ($username === '' || $password === '') {
    jsonResponse(['success' => false, 'message' => 'Username and password are required'], 400);
}

$pdo = getDB();
$stmt = $pdo->prepare("SELECT id, name, username, password_hash, role, phone, is_active FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    jsonResponse(['success' => false, 'message' => 'Invalid username or password'], 401);
}

if ((int)$user['is_active'] !== 1) {
    jsonResponse(['success' => false, 'message' => 'Account is deactivated. Contact Admin.'], 403);
}

unset($user['password_hash']);
$_SESSION['user'] = $user;

jsonResponse([
    'success' => true,
    'message' => 'Login successful',
    'user'    => $user
]);
