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

// Обработка удаления заказа
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    $delete_order = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $delete_order->bind_param("i", $delete_id);
    
    if($delete_order->execute()) {
        $success_message = "Заказ успешно удален";
    } else {
        $error_message = "Ошибка при удалении заказа";
    }
}

// Обработка изменения статуса
if(isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    $update = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $update->bind_param("si", $new_status, $order_id);
    
    if($update->execute()) {
        $success_message = "Статус заказа обновлен";
    } else {
        $error_message = "Ошибка при обновлении статуса";
    }
}

// Получаем список заказов с информацией о пользователях
$orders = $conn->query("
    SELECT o.*, u.email as user_email, u.name as user_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");

include 'header.php';
?>

<div class="admin-page">
    <div class="admin-header">
        <h1 class="admin-title">Управление заказами</h1>
        <a href="admin.php" class="back-btn">← Назад</a>
    </div>
    
    <?php if($success_message): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-error"><?= $error_message ?></div>
    <?php endif; ?>
    
    <?php if($orders && $orders->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Трек-номер</th>
                    <th>Клиент</th>
                    <th>Маршрут</th>
                    <th>Вес</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td>
                        <a href="track.php?track=<?= $order['track_number'] ?>" class="track-link" target="_blank">
                            <?= $order['track_number'] ?>
                        </a>
                    </td>
                    <td>
                        <?= htmlspecialchars($order['user_name'] ?: '—') ?>
                        <div style="font-size: 11px; color: #888;"><?= htmlspecialchars($order['user_email']) ?></div>
                    </td>
                    <td>
                        <?= htmlspecialchars($order['from_city'] ?: '—') ?> →<br>
                        <?= htmlspecialchars($order['to_city'] ?: '—') ?>
                    </td>
                    <td><?= $order['weight'] ?> кг</td>
                    <td>
                        <form method="POST" style="display: flex; align-items: center; gap: 5px;">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <select name="status" class="status-select" style="padding: 6px; border-radius: 8px; border: 1px solid #e0e0e0;">
                                <option value="Заказ создан" <?= $order['status'] == 'Заказ создан' ? 'selected' : '' ?>>Заказ создан</option>
                                <option value="В пути" <?= $order['status'] == 'В пути' ? 'selected' : '' ?>>В пути</option>
                                <option value="Доставлен" <?= $order['status'] == 'Доставлен' ? 'selected' : '' ?>>Доставлен</option>
                            </select>
                            <button type="submit" name="update_status" class="update-btn" style="padding: 6px 12px; background: #0D2B4E; color: white; border: none; border-radius: 40px; cursor: pointer;">✓</button>
                        </form>
                    </td>
                    <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                    <td>
                        <a href="?delete=<?= $order['id'] ?>" 
                           class="delete-btn" 
                           onclick="return confirm('Удалить заказ #<?= $order['track_number'] ?>?')">
                            Удалить
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <p>Нет заказов</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>