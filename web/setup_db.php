<?php
require_once __DIR__ . '/config/db.php';

$pdo = getDB();

$pdo->exec("
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'operator') NOT NULL DEFAULT 'operator',
    `phone` VARCHAR(20) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$pdo->exec("
CREATE TABLE IF NOT EXISTS `schools` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(200) NOT NULL,
    `address` TEXT NOT NULL,
    `contact_phone` VARCHAR(20) DEFAULT NULL,
    `required_fields` JSON DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$pdo->exec("
CREATE TABLE IF NOT EXISTS `students` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `school_id` INT NOT NULL,
    `operator_id` INT NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `dob` DATE DEFAULT NULL,
    `father_name` VARCHAR(150) DEFAULT NULL,
    `mother_name` VARCHAR(150) DEFAULT NULL,
    `class_section` VARCHAR(50) DEFAULT NULL,
    `roll_number` VARCHAR(50) DEFAULT NULL,
    `mobile` VARCHAR(20) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `blood_group` VARCHAR(10) DEFAULT NULL,
    `photo_path` VARCHAR(255) DEFAULT NULL,
    `is_verified` TINYINT(1) NOT NULL DEFAULT 0,
    `verified_by` INT DEFAULT NULL,
    `verified_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`school_id`) REFERENCES `schools`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`operator_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$adminHash = password_hash('admin123', PASSWORD_BCRYPT);
$opHash    = password_hash('operator123', PASSWORD_BCRYPT);

$pdo->prepare("INSERT INTO `users` (`name`, `username`, `password_hash`, `role`, `phone`) VALUES ('System Admin', 'admin', ?, 'admin', '9999999999') ON DUPLICATE KEY UPDATE `password_hash` = VALUES(`password_hash`)")->execute([$adminHash]);
$pdo->prepare("INSERT INTO `users` (`name`, `username`, `password_hash`, `role`, `phone`) VALUES ('Demo Operator', 'operator1', ?, 'operator', '8888888888') ON DUPLICATE KEY UPDATE `password_hash` = VALUES(`password_hash`)")->execute([$opHash]);

echo "<h2>Database tables &amp; default users created successfully!</h2>";
echo "<p>Admin: <b>admin</b> / <b>admin123</b></p>";
echo "<p>Operator: <b>operator1</b> / <b>operator123</b></p>";
echo "<p><a href='index.php'>Go to Login</a></p>";
