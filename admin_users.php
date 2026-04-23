<?php
require 'config.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Проверка прав администратора
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user['role'] !== 'admin') {
    header("Location: orders.php");
    exit;
}

$success_message = '';
$error_message = '';

// Обработка удаления пользователя
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    // Не даем удалить самого себя
    if($delete_id != $user_id) {
        // Сначала удаляем все заказы пользователя
        $delete_orders = $conn->prepare("DELETE FROM orders WHERE user_id = ?");
        $delete_orders->bind_param("i", $delete_id);
        $delete_orders->execute();
        
        // Затем удаляем пользователя
        $delete_user = $conn->prepare("DELETE FROM users WHERE id = ?");
        $delete_user->bind_param("i", $delete_id);
        
        if($delete_user->execute()) {
            $success_message = "Пользователь успешно удален";
        } else {
            $error_message = "Ошибка при удалении пользователя";
        }
    } else {
        $error_message = "Нельзя удалить самого себя";
    }
}

// Получаем список пользователей
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

include 'header.php';
?>

<div class="admin-page">
    <div class="admin-header">
        <h1 class="admin-title">Управление пользователями</h1>
        <a href="admin.php" class="back-btn">← Назад</a>
    </div>
    
    <?php if($success_message): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-error"><?= $error_message ?></div>
    <?php endif; ?>
    
    <?php if($users && $users->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Роль</th>
                    <th>Дата регистрации</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while($user = $users->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['name'] ?: '—') ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <span class="user-role <?= $user['role'] == 'admin' ? 'role-admin' : 'role-user' ?>">
                            <?= $user['role'] == 'admin' ? 'Администратор' : 'Пользователь' ?>
                        </span>
                    </td>
                    <td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                            <a href="?delete=<?= $user['id'] ?>" 
                               class="delete-btn" 
                               onclick="return confirm('Вы уверены? Все заказы пользователя также будут удалены.')">
                                Удалить
                            </a>
                        <?php else: ?>
                            <span style="color: #888; font-size: 13px;">Это вы</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <p>Нет пользователей</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>