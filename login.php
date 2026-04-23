<?php
require 'config.php';
require 'vendor/autoload.php';

use PragmaRX\Google2FA\Google2FA;

include 'header.php';

$google2fa = new Google2FA();

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $code = $_POST['code'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password,$user['password'])) {

        $valid = $google2fa->verifyKey($user['google_secret'], $code);

        if($valid){
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "Неверный код Google Authenticator!";
        }

    } else {
        echo "Неверный email или пароль!";
    }
}
?>

<h2>Авторизация</h2>

<form method="POST">
    Email:<br>
    <input type="email" name="email"><br><br>

    Пароль:<br>
    <input type="password" name="password"><br><br>

    Код Google Auth:<br>
    <input type="text" name="code"><br><br>

    <button type="submit">Войти</button>
</form>

<?php include 'footer.php'; ?>
