<?php
require 'config.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Проверка авторизации
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// Проверяем роль пользователя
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

// Получаем статистику
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];

// Проверяем наличие таблицы contacts
$contacts_exists = $conn->query("SHOW TABLES LIKE 'contacts'")->num_rows > 0;
if($contacts_exists) {
    $total_messages = $conn->query("SELECT COUNT(*) as count FROM contacts")->fetch_assoc()['count'];
} else {
    $total_messages = 0;
}

// Получаем последние 5 заказов
$recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

include 'header.php';
?>

<div class="admin-page">
    <div class="admin-header">
        <h1 class="admin-title">Панель управления</h1>
        <p class="admin-subtitle">Добро пожаловать, администратор</p>
    </div>
    
    <!-- Статистика -->
    <div class="admin-stats">
        <a href="admin_users.php" class="stat-card">
            <div class="stat-value"><?= $total_users ?></div>
            <div class="stat-label">Пользователей</div>
        </a>
        
        <a href="admin_orders.php" class="stat-card">
            <div class="stat-value"><?= $total_orders ?></div>
            <div class="stat-label">Заказов</div>
        </a>
        
        <a href="admin_messages.php" class="stat-card">
            <div class="stat-value"><?= $total_messages ?></div>
            <div class="stat-label">Сообщений</div>
        </a>
    </div>
    
    <!-- Последние заказы и быстрые действия -->
    <div class="admin-grid">
        <div class="admin-card">
            <h2>Последние заказы <a href="admin_orders.php">Все заказы →</a></h2>
            
            <?php if($recent_orders && $recent_orders->num_rows > 0): ?>
                <?php while($order = $recent_orders->fetch_assoc()): 
                    $status_class = 'status-created';
                    $status_lower = strtolower($order['status']);
                    
                    if(strpos($status_lower, 'доставлен') !== false) {
                        $status_class = 'status-delivered';
                    } elseif(strpos($status_lower, 'пути') !== false) {
                        $status_class = 'status-transit';
                    }
                ?>
                    <div class="recent-item">
                        <div class="recent-info">
                            <div class="recent-title">#<?= htmlspecialchars($order['track_number']) ?></div>
                            <div class="recent-meta"><?= htmlspecialchars($order['from_city'] ?: '—') ?> → <?= htmlspecialchars($order['to_city'] ?: '—') ?></div>
                        </div>
                        <span class="recent-status <?= $status_class ?>"><?= htmlspecialchars($order['status']) ?></span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="recent-item">
                    <div class="recent-info">
                        <div class="recent-title">Нет заказов</div>
                    </div>
                </div>
            <?php endif; ?>
            
            <a href="admin_orders.php" class="view-all-btn">Управление заказами</a>
        </div>
        
        <div class="admin-card">
            <h2>Быстрые действия</h2>
            
            <div class="quick-actions">
                <a href="create_order.php" class="quick-action-btn">
                     Создать новый заказ
                </a>
                <a href="admin_users.php" class="quick-action-btn">
                     Управление пользователями
                </a>
                <a href="admin_messages.php" class="quick-action-btn">
                     Просмотр сообщений
                </a>
                <a href="orders.php" class="quick-action-btn">
                     Мои заказы
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.admin-page {
    max-width: 1200px;
    margin: 0 auto;
}
.admin-header {
    margin-bottom: 40px;
}
.admin-title {
    font-size: 48px;
    font-weight: 300;
    letter-spacing: -1px;
    color: #111;
    margin-bottom: 10px;
}
.admin-subtitle {
    color: #666;
    font-size: 16px;
}
.admin-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-bottom: 50px;
}
.stat-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 30px;
    transition: all 0.3s ease;
    text-decoration: none;
    color: inherit;
    display: block;
}
.stat-card:hover {
    border-color: #0D2B4E;
    transform: translateY(-2px);
}
.stat-value {
    font-size: 48px;
    font-weight: 300;
    color: #0D2B4E;
    margin-bottom: 10px;
}
.stat-label {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #888;
}
.admin-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}
.admin-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 30px;
}
.admin-card h2 {
    font-size: 20px;
    font-weight: 400;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.admin-card h2 a {
    color: #0D2B4E;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
}
.recent-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #f5f5f5;
}
.recent-item:last-child {
    border-bottom: none;
}
.recent-title {
    font-weight: 500;
    color: #111;
    margin-bottom: 5px;
}
.recent-meta {
    font-size: 12px;
    color: #888;
}
.recent-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 40px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
}
.status-created { background: #f0f5ff; color: #0D2B4E; }
.status-transit { background: #fff3e6; color: #b85e00; }
.status-delivered { background: #e8f5e8; color: #1e7e1e; }
.view-all-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 24px;
    background: transparent;
    border: 1px solid #0D2B4E;
    border-radius: 40px;
    color: #0D2B4E;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    text-transform: uppercase;
    transition: all 0.2s ease;
}
.view-all-btn:hover {
    background: #0D2B4E;
    color: white;
}

/* ===== ВСЕ 4 КНОПКИ ОДИНАКОВЫЕ ===== */
.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.quick-action-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 20px;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    background: #f5f5f5;
    color: #555;
    border: 1px solid #e0e0e0;
    transition: all 0.2s ease;
}
.quick-action-btn:hover {
    background: #0D2B4E;
    color: white;
    border-color: #0D2B4E;
}

@media screen and (max-width: 768px) {
    .admin-title { font-size: 36px; }
    .admin-stats { grid-template-columns: 1fr; }
    .admin-grid { grid-template-columns: 1fr; }
    .stat-value { font-size: 36px; }
}
@media screen and (max-width: 480px) {
    .admin-title { font-size: 28px; }
    .admin-card { padding: 20px; }
    .recent-item { flex-direction: column; align-items: flex-start; gap: 10px; }
}
</style>

<?php include 'footer.php'; ?>