<?php
require 'config.php';

// Старт сессии, если еще не стартована
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Проверка авторизации
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// Обработка POST-запроса
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user_id = intval($_SESSION['user_id']);

    // Добавьте delivery_type в запрос
$delivery_type = trim($_POST['delivery_type'] ?? 'auto');

$stmt = $conn->prepare("
    INSERT INTO orders 
    (user_id, track_number, status, created_at, from_city, from_address, to_city, to_address, weight, delivery_type)
    VALUES (?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?)
");

    // Фильтрация и базовая валидация
    $from_city = trim($_POST['from_city'] ?? '');
    $from_address = trim($_POST['from_address'] ?? '');
    $to_city = trim($_POST['to_city'] ?? '');
    $to_address = trim($_POST['to_address'] ?? '');
    $weight = floatval($_POST['weight'] ?? 0);
    
    // Временно не используем delivery_type, пока не добавим в БД
    // $delivery_type = trim($_POST['delivery_type'] ?? 'auto');

    // Проверка обязательных полей
    if(empty($from_city) || empty($from_address) || empty($to_city) || empty($to_address) || $weight <= 0){
        die("Ошибка: все поля обязательны и вес должен быть больше 0.");
    }

    // Генерация уникального трек-номера (6 цифр как в существующих записях)
    do {
        $track_number = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $check_stmt = $conn->prepare("SELECT id FROM orders WHERE track_number = ?");
        $check_stmt->bind_param("s", $track_number);
        $check_stmt->execute();
        $check_stmt->store_result();
    } while($check_stmt->num_rows > 0);

    $status = "Заказ создан"; // Статус как в существующих записях
    $sender_name = ""; // Пустые значения, так как в форме их нет
    $receiver_name = "";

    // Вставка заказа - используем только существующие поля
    $stmt = $conn->prepare("
        INSERT INTO orders 
        (user_id, track_number, status, created_at, sender_name, receiver_name, from_city, to_city, weight, from_address, to_address)
        VALUES (?, ?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?)
    ");

    if(!$stmt){
        die("Ошибка подготовки запроса: " . $conn->error);
    }

    $stmt->bind_param(
        "issssssdss", // i - integer, s - string, d - double
        $user_id,
        $track_number,
        $status,
        $sender_name,
        $receiver_name,
        $from_city,
        $to_city,
        $weight,
        $from_address,
        $to_address
    );

    if($stmt->execute()){
        header("Location: orders.php");
        exit;
    } else {
        die("Ошибка при сохранении заказа: " . $stmt->error);
    }

} else {
    header("Location: create_order.php");
    exit;
}