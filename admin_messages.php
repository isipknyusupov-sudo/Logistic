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

// Проверяем наличие таблицы contacts
$contacts_exists = $conn->query("SHOW TABLES LIKE 'contacts'")->num_rows > 0;

// Если таблицы нет, создаем её
if(!$contacts_exists) {
    $conn->query("
        CREATE TABLE IF NOT EXISTS `contacts` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(255) NOT NULL,
            `email` varchar(255) NOT NULL,
            `phone` varchar(50) DEFAULT NULL,
            `subject` varchar(100) DEFAULT 'general',
            `message` text NOT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            `status` varchar(50) DEFAULT 'new',
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
}

// Обработка удаления сообщения
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    $delete = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $delete->bind_param("i", $delete_id);
    
    if($delete->execute()) {
        $success_message = "Сообщение удалено";
    }
}

// Получаем сообщения
$messages = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");

include 'header.php';
?>

<div class="admin-page">
    <div class="admin-header">
        <h1 class="admin-title">Сообщения</h1>
        <a href="admin.php" class="back-btn">← Назад</a>
    </div>
    
    <?php if($success_message): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>
    
    <?php if($messages && $messages->num_rows > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 25px;">
            <?php while($msg = $messages->fetch_assoc()): ?>
            <div style="background: white; border: 1px solid #f0f0f0; border-radius: 16px; padding: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <span style="font-size: 12px; color: #888;"><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></span>
                    <span style="padding: 4px 12px; background: #f0f5ff; color: #0D2B4E; border-radius: 40px; font-size: 11px; font-weight: 500; text-transform: uppercase;"><?= $msg['subject'] ?></span>
                </div>
                
                <div style="font-weight: 500; margin-bottom: 5px;"><?= htmlspecialchars($msg['name'] ?: 'Без имени') ?></div>
                <div style="font-size: 13px; color: #0D2B4E; margin-bottom: 15px;">
                    <?= htmlspecialchars($msg['email']) ?>
                    <?php if($msg['phone']): ?> • <?= htmlspecialchars($msg['phone']) ?><?php endif; ?>
                </div>
                
                <div style="color: #555; line-height: 1.6; margin-bottom: 20px; padding: 15px; background: #fafafa; border-radius: 8px;">
                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                </div>
                
                <div style="display: flex; justify-content: flex-end;">
                    <a href="?delete=<?= $msg['id'] ?>" 
                       style="padding: 6px 16px; background: transparent; border: 1px solid #e53e3e; border-radius: 40px; color: #e53e3e; text-decoration: none; font-size: 12px;"
                       onclick="return confirm('Удалить сообщение?')">Удалить</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 60px; background: #fafafa; border-radius: 16px; color: #888;">
            Пока нет сообщений
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>