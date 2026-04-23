<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "logistics";

$conn = new mysqli($host, $user, $pass, $db);

// Генерация CSRF-токена
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Проверка CSRF-токена
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

error_reporting(E_ALL);
ini_set('display_errors', 0); // Не показывать ошибки пользователям
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
?>
