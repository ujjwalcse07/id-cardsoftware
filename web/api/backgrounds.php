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
        $orientation = $_GET['orientation'] ?? '';
        if ($orientation === 'landscape' || $orientation === 'portrait') {
            $stmt = $pdo->prepare("SELECT id, name, orientation, image_data, is_default, created_at FROM backgrounds WHERE orientation = ? ORDER BY is_default DESC, id DESC");
            $stmt->execute([$orientation]);
            $rows = $stmt->fetchAll();
        } else {
            $rows = $pdo->query("SELECT id, name, orientation, image_data, is_default, created_at FROM backgrounds ORDER BY is_default DESC, id DESC")->fetchAll();
        }
        jsonResponse(['success' => true, 'backgrounds' => $rows]);
    }

    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $name = trim($input['name'] ?? '');
        $orientation = ($input['orientation'] ?? 'landscape') === 'portrait' ? 'portrait' : 'landscape';
        $imageData = trim($input['image_data'] ?? '');

        if ($name === '' || $imageData === '') {
            jsonResponse(['success' => false, 'message' => 'Background name and image are required'], 400);
        }

        $stmt = $pdo->prepare("INSERT INTO backgrounds (name, orientation, image_data, is_default) VALUES (?, ?, ?, 0)");
        $stmt->execute([$name, $orientation, $imageData]);
        jsonResponse(['success' => true, 'message' => 'Background added successfully', 'id' => (int)$pdo->lastInsertId()]);
    }

    if ($method === 'DELETE') {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(['success' => false, 'message' => 'Invalid background ID'], 400);
        }
        $stmt = $pdo->prepare("DELETE FROM backgrounds WHERE id = ? AND is_default = 0");
        $stmt->execute([$id]);
        jsonResponse(['success' => true, 'message' => 'Custom background deleted']);
    }

    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()], 500);
}
