<?php
session_start();

// إعدادات الاتصال بقاعدة البيانات
$host = "localhost";
$db   = "simple_site";
$user = "root";  // غيّر حسب إعداداتك
$pass = "";      // كلمة المرور الخاصة بك
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// أمان الجلسة
ini_set('session.cookie_httponly', 1);
if (isset($_SERVER['HTTPS'])) ini_set('session.cookie_secure', 1);
?>
