<?php
require 'config.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(isset($_SESSION['user_id'])){
    header("Location: orders.php");
    exit;
}

$message = "";

// Проверка сложности пароля
if (strlen($_POST['password']) < 6) {
    $message = "Пароль должен быть не менее 6 символов";
}

if(isset($_POST['register'])){
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $message = "Пользователь с таким email уже существует";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $password);

        if($stmt->execute()){
            header("Location: index.php");
            exit;
        } else {
            $message = "Ошибка регистрации";
        }
    }
}

include 'header.php';
?>

<div class="container">
    <h2>Регистрация</h2>

    <?php if($message): ?>
        <div class="alert alert-error"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit" name="register">Зарегистрироваться</button>
    </form>

    <p>
        Уже есть аккаунт? <a href="index.php">Войти</a>
    </p>
</div>

<?php include 'footer.php'; ?>