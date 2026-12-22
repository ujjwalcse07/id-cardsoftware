<?php
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    jsonResponse(['status' => 'ok']);
}

try {
    $pdo = getDB();
    ensureSchema($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $schoolId = (int)($_GET['school_id'] ?? 0);
        if ($schoolId <= 0) {
            jsonResponse(['success' => false, 'message' => 'Invalid school ID'], 400);
        }
        $stmt = $pdo->prepare("SELECT id, name, address, school_code, background_id, card_orientation, card_layout FROM schools WHERE id = ?");
        $stmt->execute([$schoolId]);
        $school = $stmt->fetch();
        if (!$school) {
            jsonResponse(['success' => false, 'message' => 'School not found'], 404);
        }
        $orientation = $school['card_orientation'] ?: 'landscape';
        $layout = $school['card_layout'] ? json_decode($school['card_layout'], true) : getDefaultCardLayout($orientation);
        jsonResponse([
            'success' => true,
            'school' => $school,
            'orientation' => $orientation,
            'layout' => $layout
        ]);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $schoolId = (int)($input['school_id'] ?? 0);
        $backgroundId = !empty($input['background_id']) ? (int)$input['background_id'] : null;
        $orientation = ($input['card_orientation'] ?? 'landscape') === 'portrait' ? 'portrait' : 'landscape';
        $layout = $input['card_layout'] ?? getDefaultCardLayout($orientation);

        if ($schoolId <= 0) {
            jsonResponse(['success' => false, 'message' => 'Select a school first'], 400);
        }

        $layoutJson = is_string($layout) ? $layout : json_encode($layout);
        $stmt = $pdo->prepare("UPDATE schools SET background_id = ?, card_orientation = ?, card_layout = ? WHERE id = ?");
        $stmt->execute([$backgroundId, $orientation, $layoutJson, $schoolId]);
        jsonResponse(['success' => true, 'message' => 'ID Card layout saved for school!']);
    }

    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()], 500);
}
