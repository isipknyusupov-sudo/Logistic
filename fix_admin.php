<?php
require 'config.php';

echo "<h2>🔧 Диагностика и создание администратора</h2>";

// Проверяем подключение к БД
if($conn->connect_error) {
    die("❌ Ошибка подключения к БД: " . $conn->connect_error);
} else {
    echo "✅ Подключение к БД успешно<br><br>";
}

// Проверяем структуру таблицы users
$result = $conn->query("SHOW COLUMNS FROM users");
if($result) {
    echo "✅ Таблица users существует<br>";
    echo "Поля в таблице:<br>";
    $has_role = false;
    while($row = $result->fetch_assoc()) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")<br>";
        if($row['Field'] == 'role') $has_role = true;
    }
    
    // Если нет поля role, добавляем его
    if(!$has_role) {
        echo "<br>❌ Поле 'role' не найдено. Добавляем...<br>";
        $conn->query("ALTER TABLE users ADD COLUMN role VARCHAR(50) NOT NULL DEFAULT 'user'");
        echo "✅ Поле role добавлено<br>";
    }
} else {
    echo "❌ Ошибка: " . $conn->error . "<br>";
}

echo "<br>---<br><br>";

// Удаляем старого администратора если есть
$conn->query("DELETE FROM users WHERE email = 'admin@logistics.ru'");
echo "🗑️ Старый администратор удален (если был)<br>";

// Создаем нового администратора с ПРОСТЫМ паролем для проверки
$email = 'admin@logistics.ru';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$name = 'Администратор';
$role = 'admin';

$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $password, $role);

if($stmt->execute()) {
    echo "✅ АДМИНИСТРАТОР УСПЕШНО СОЗДАН!<br>";
    echo "<br>";
    echo "📧 Email: <b>admin@logistics.ru</b><br>";
    echo "🔑 Пароль: <b>admin123</b><br>";
    echo "👤 Роль: <b>admin</b><br>";
} else {
    echo "❌ Ошибка создания: " . $stmt->error . "<br>";
}

echo "<br>---<br><br>";

// Проверяем, что пользователь создался
$check = $conn->query("SELECT id, email, role FROM users WHERE email = 'admin@logistics.ru'");
if($check->num_rows > 0) {
    $user = $check->fetch_assoc();
    echo "✅ Пользователь найден в БД:<br>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Роль: " . $user['role'] . "<br>";
} else {
    echo "❌ Пользователь НЕ найден в БД!<br>";
}

echo "<br><br>";
echo "<a href='index.php' style='padding: 10px 20px; background: #0D2B4E; color: white; text-decoration: none; border-radius: 40px;'>Перейти на страницу входа</a>";
?>