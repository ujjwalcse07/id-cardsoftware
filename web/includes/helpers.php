<?php
error_reporting(0);
ini_set('display_errors', '0');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/backgrounds_default.php';

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function ensureSchema(PDO $pdo): void {
    static $done = false;
    if ($done) return;
    $done = true;

    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `backgrounds` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(120) NOT NULL,
                `orientation` ENUM('landscape','portrait') NOT NULL DEFAULT 'landscape',
                `image_data` LONGTEXT NOT NULL,
                `is_default` TINYINT(1) NOT NULL DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $bgCols = $pdo->query("SHOW COLUMNS FROM `backgrounds`")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('orientation', $bgCols)) {
            $pdo->exec("ALTER TABLE `backgrounds` ADD COLUMN `orientation` ENUM('landscape','portrait') NOT NULL DEFAULT 'landscape'");
        }

        $cols = $pdo->query("SHOW COLUMNS FROM `schools`")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('background_id', $cols)) {
            $pdo->exec("ALTER TABLE `schools` ADD COLUMN `background_id` INT DEFAULT NULL");
        }
        if (!in_array('card_layout', $cols)) {
            $pdo->exec("ALTER TABLE `schools` ADD COLUMN `card_layout` LONGTEXT DEFAULT NULL");
        }
        if (!in_array('card_orientation', $cols)) {
            $pdo->exec("ALTER TABLE `schools` ADD COLUMN `card_orientation` ENUM('landscape','portrait') NOT NULL DEFAULT 'landscape'");
        }
        if (!in_array('school_code', $cols)) {
            $pdo->exec("ALTER TABLE `schools` ADD COLUMN `school_code` VARCHAR(20) DEFAULT NULL");
        }

        $stuCols = $pdo->query("SHOW COLUMNS FROM `students`")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('custom_data', $stuCols)) {
            $pdo->exec("ALTER TABLE `students` ADD COLUMN `custom_data` LONGTEXT DEFAULT NULL");
        }
        if (!in_array('unique_id', $stuCols)) {
            $pdo->exec("ALTER TABLE `students` ADD COLUMN `unique_id` VARCHAR(40) DEFAULT NULL");
        }

        $count = (int)$pdo->query("SELECT COUNT(*) FROM `backgrounds` WHERE `is_default` = 1")->fetchColumn();
        if ($count < 40) {
            $pdo->exec("DELETE FROM `backgrounds` WHERE `is_default` = 1");
            $stmt = $pdo->prepare("INSERT INTO `backgrounds` (`name`, `orientation`, `image_data`, `is_default`) VALUES (?, ?, ?, 1)");
            foreach (getDefaultBackgrounds() as $bg) {
                $stmt->execute([$bg['name'], $bg['orientation'], $bg['image_url']]);
            }
        }
    } catch (Throwable $e) {
        // Ignore migration errors if tables aren't created yet
    }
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
