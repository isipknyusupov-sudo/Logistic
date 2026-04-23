<?php
require 'config.php';

// Всегда запускаем сессию
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Если уже авторизован - редирект
if(isset($_SESSION['user_id'])){
    // Проверяем роль и перенаправляем
    if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: orders.php");
    }
    exit;
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Используем подготовленный запрос (безопасно)
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Проверяем пароль
        if(password_verify($password, $user['password'])) {
            // Успешный вход - сохраняем все данные в сессию
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'] ?? '';
            $_SESSION['user_role'] = $user['role'] ?? 'user';
            
            // Перенаправляем в зависимости от роли
            if($user['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: orders.php");
            }
            exit;
        } else {
            $error = "Неверный пароль";
        }
    } else {
        $error = "Пользователь с таким email не найден";
    }
}

include 'header.php';
?>

<div class="container">
    <h2>Вход в систему</h2>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label class="required-field">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <label class="required-field">Пароль</label>
            <input type="password" name="password" required>
        </div>
        
        <button type="submit">Войти</button>
    </form>
    
    <p>
        Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
    </p>
</div>

<?php include 'footer.php'; ?>