<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Функция для проверки, является ли пользователь администратором
function isAdmin($conn) {
    if(isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        return ($user && $user['role'] === 'admin');
    }
    return false;
}

$is_admin = false;
if(isset($conn)) {
    $is_admin = isAdmin($conn);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logistics Company</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="nav-container">
        <div class="logo">
            <a href="<?= isset($_SESSION['user_id']) ? 'orders.php' : 'index.php' ?>">
                LOGISTICS
            </a>
        </div>

        <nav>
            <a href="track_by_code.php">Отследить</a>
            <a href="contact.php">Контакты</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($is_admin): ?>
                    <a href="admin.php">Админ-панель</a>
                <?php endif; ?>
                <a href="orders.php">Мои заказы</a>
                <a href="create_order.php">Создать заказ</a>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="index.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="main">