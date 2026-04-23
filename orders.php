<?php
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

include 'header.php';
?>

<div class="orders-page">
    <!-- Заголовок с приветствием -->
    <div class="orders-header">
        <h1 class="orders-title">Мои заказы</h1>
        <p class="orders-subtitle">История ваших доставок</p>
    </div>

    <?php if($result->num_rows > 0): ?>
        <?php
        // Считаем статистику
        $total_orders = $result->num_rows;
        $active_orders = 0;
        $delivered_orders = 0;
        
        // Сбрасываем указатель результата
        $result->data_seek(0);
        
        while($order = $result->fetch_assoc()) {
            // Приводим статус к нижнему регистру для сравнения
            $status_lower = strtolower(trim($order['status']));
            
            if(strpos($status_lower, 'доставлен') !== false || 
               strpos($status_lower, 'доставлено') !== false ||
               $status_lower === 'доставлен') {
                $delivered_orders++;
            } else {
                $active_orders++;
            }
        }
        
        // Сбрасываем указатель снова для вывода заказов
        $result->data_seek(0);
        ?>
        
        <!-- Статистика -->
        <div class="orders-stats">
            <div class="stat-card">
                <span class="stat-value"><?= $total_orders ?></span>
                <span class="stat-label">Всего заказов</span>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?= $active_orders ?></span>
                <span class="stat-label">Активных</span>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?= $delivered_orders ?></span>
                <span class="stat-label">Доставлено</span>
            </div>
        </div>

        <!-- Сетка заказов (карточки) -->
        <div class="orders-grid">
            <?php while($order = $result->fetch_assoc()): 
                // Определяем цвет статуса
                $status_color = 'status-created';
                $status_text = htmlspecialchars($order['status']);
                $status_lower = strtolower($status_text);
                
                if(strpos($status_lower, 'доставлен') !== false || 
                   strpos($status_lower, 'доставлено') !== false) {
                    $status_color = 'status-delivered';
                } elseif(strpos($status_lower, 'пути') !== false || 
                         strpos($status_lower, 'транзит') !== false) {
                    $status_color = 'status-transit';
                }
            ?>
                <div class="order-card">
                    <!-- Шапка карточки с трек-номером -->
                    <div class="order-card-header">
                        <div class="order-tracking">
                            <span class="order-tracking-label">Трек-номер</span>
                            <span class="order-tracking-number">#<?= htmlspecialchars($order['track_number']) ?></span>
                        </div>
                        <span class="order-status <?= $status_color ?>"><?= $status_text ?></span>
                    </div>

                    <!-- Основная информация -->
                    <div class="order-card-body">
                        <div class="order-route">
                            <div class="route-point">
                                <div class="route-dot route-dot-start"></div>
                                <div class="route-info">
                                    <span class="route-label">Откуда</span>
                                    <span class="route-city"><?= htmlspecialchars($order['from_city'] ?: 'Не указано') ?></span>
                                    <span class="route-address"><?= htmlspecialchars($order['from_address'] ?: '') ?></span>
                                </div>
                            </div>
                            
                            <div class="route-line-vertical"></div>
                            
                            <div class="route-point">
                                <div class="route-dot <?= (strpos($status_lower, 'доставлен') !== false) ? 'route-dot-delivered' : 'route-dot-end' ?>"></div>
                                <div class="route-info">
                                    <span class="route-label">Куда</span>
                                    <span class="route-city"><?= htmlspecialchars($order['to_city'] ?: 'Не указано') ?></span>
                                    <span class="route-address"><?= htmlspecialchars($order['to_address'] ?: '') ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Детали заказа -->
                        <div class="order-details">
                            <div class="order-detail-item">
                                <span class="detail-label">Вес</span>
                                <span class="detail-value"><?= htmlspecialchars($order['weight'] ?? '0') ?> кг</span>
                            </div>
                            <div class="order-detail-item">
                                <span class="detail-label">Дата</span>
                                <span class="detail-value"><?= date('d.m.Y', strtotime($order['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Действия -->
                    <div class="order-card-footer">
                        <a href="track.php?track=<?= $order['track_number'] ?>" class="order-action-btn">
                            <?php if(strpos($status_lower, 'доставлен') !== false): ?>
                                Просмотреть
                            <?php else: ?>
                                Отследить
                            <?php endif; ?>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 12L10 8L6 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    <?php else: ?>
        <!-- Пустое состояние -->
        <div class="empty-state">
            <div class="empty-state-icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z" stroke="#888" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 21V5C16 3.89543 15.1046 3 14 3H10C8.89543 3 8 3.89543 8 5V21" stroke="#888" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3 class="empty-state-title">У вас пока нет заказов</h3>
            <p class="empty-state-description">Создайте первый заказ и мы доставим его в лучшем виде</p>
            <a href="create_order.php" class="empty-state-btn">Создать заказ</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>