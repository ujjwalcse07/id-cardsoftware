<?php
error_reporting(0);
ini_set('display_errors', '0');
require_once __DIR__ . '/../config/db.php';

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function getAllIdCardFields(): array {
    return [
        'name'          => 'Student Name',
        'dob'           => 'Date of Birth',
        'father_name'   => "Father's Name",
        'mother_name'   => "Mother's Name",
        'class_section' => 'Class / Section',
        'roll_number'   => 'Roll Number',
        'mobile'        => 'Mobile Number',
        'address'       => 'Address',
        'blood_group'   => 'Blood Group',
    ];
}

function saveStudentPhoto(?string $base64OrEmpty, array $fileArray = []): ?string {
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // 1. Handle multipart file upload (from Web form or Android Multipart)
    if (!empty($fileArray['tmp_name']) && is_uploaded_file($fileArray['tmp_name'])) {
        $ext = strtolower(pathinfo($fileArray['name'], PATHINFO_EXTENSION)) ?: 'jpg';
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $ext = 'jpg';
        }
        $filename = 'stu_' . uniqid('', true) . '.' . $ext;
        $dest = UPLOAD_DIR . $filename;
        if (move_uploaded_file($fileArray['tmp_name'], $dest)) {
            return UPLOAD_URL . $filename;
        }
    }

    // 2. Handle Base64 image string (from Web Camera or Android Base64)
    if (!empty($base64OrEmpty)) {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64OrEmpty, $type)) {
            $data = substr($base64OrEmpty, strpos($base64OrEmpty, ',') + 1);
            $ext = strtolower($type[1]);
        } else {
            $data = $base64OrEmpty;
            $ext = 'jpg';
        }
        $decoded = base64_decode($data);
        if ($decoded !== false) {
            $filename = 'stu_' . uniqid('', true) . '.' . $ext;
            file_put_contents(UPLOAD_DIR . $filename, $decoded);
            return UPLOAD_URL . $filename;
        }
    }

    return null;
}

function requireWebAuth(?string $role = null): array {
    if (empty($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }
    if ($role !== null && $_SESSION['user']['role'] !== $role) {
        header('Location: index.php?error=unauthorized');
        exit;
    }
    return $_SESSION['user'];
}
