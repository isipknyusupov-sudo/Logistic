<?php
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

if(!isset($_GET['track'])){
    header("Location: orders.php");
    exit;
}

$track = $_GET['track'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE track_number=? AND user_id=?");
$stmt->bind_param("si", $track, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: orders.php");
    exit;
}

$order = $result->fetch_assoc();

// Определяем статус для отображения
$current_status = $order['status'];
$status_lower = strtolower($current_status);

if(strpos($status_lower, 'доставлен') !== false) {
    $status_class = 'status-delivered';
    $status_text = 'Доставлен';
    $progress = 100;
} elseif(strpos($status_lower, 'пути') !== false) {
    $status_class = 'status-transit';
    $status_text = 'В пути';
    $progress = 60;
} else {
    $status_class = 'status-created';
    $status_text = 'Заказ создан';
    $progress = 20;
}

include 'header.php';
?>

<style>
/* Дополнительные стили для track.php */
.tracking-page {
    max-width: 1200px;
    margin: 0 auto;
}

/* Шапка с трек-номером */
.tracking-header {
    background: #ffffff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.tracking-header-left h1 {
    font-size: 28px;
    font-weight: 300;
    color: #111;
    margin-bottom: 8px;
}

.tracking-header-left p {
    color: #888;
    font-size: 14px;
}

.tracking-status-badge {
    font-size: 14px;
    font-weight: 500;
    padding: 10px 24px;
    border-radius: 40px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-created {
    background: #f0f5ff;
    color: #0D2B4E;
}

.status-transit {
    background: #fff3e6;
    color: #b85e00;
}

.status-delivered {
    background: #e8f5e8;
    color: #1e7e1e;
}

/* Сетка */
.tracking-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

/* Карточки */
.tracking-card {
    background: #ffffff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 30px;
}

.tracking-card h2 {
    font-size: 18px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #111;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f0f0f0;
}

/* Прогресс бар */
.progress-container {
    margin: 40px 0;
}

.progress-bar {
    position: relative;
    height: 2px;
    background: #f0f0f0;
    margin: 30px 0 20px;
}

.progress-fill {
    position: absolute;
    height: 2px;
    background: #0D2B4E;
    width: 0%;
    transition: width 0.3s ease;
}

.progress-dot {
    position: absolute;
    top: -8px;
    width: 18px;
    height: 18px;
    background: #0D2B4E;
    border-radius: 50%;
    left: 0%;
    transform: translateX(-50%);
    transition: left 0.3s ease;
    box-shadow: 0 2px 8px rgba(13, 43, 78, 0.2);
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
}

.progress-step {
    text-align: center;
    flex: 1;
    position: relative;
}

.progress-step span {
    display: block;
    font-size: 13px;
    color: #888;
}

.progress-step.active span {
    color: #0D2B4E;
    font-weight: 500;
}

.progress-step.completed span {
    color: #10b981;
}

/* Маршрут */
.route-display {
    background: #fafafa;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}

.route-point {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 15px;
}

.route-point:last-child {
    margin-bottom: 0;
}

.route-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-top: 4px;
    flex-shrink: 0;
}

.route-dot-start {
    background: #0D2B4E;
    box-shadow: 0 0 0 3px rgba(13, 43, 78, 0.1);
}

.route-dot-end {
    background: <?= ($progress == 100) ? '#10b981' : '#888' ?>;
    box-shadow: <?= ($progress == 100) ? '0 0 0 3px rgba(16, 185, 129, 0.1)' : '0 0 0 3px rgba(136, 136, 136, 0.1)' ?>;
}

.route-content {
    flex: 1;
}

.route-label {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #888;
    margin-bottom: 5px;
}

.route-city {
    display: block;
    font-size: 16px;
    font-weight: 500;
    color: #111;
    margin-bottom: 4px;
}

.route-address {
    display: block;
    font-size: 13px;
    color: #666;
}

/* Информационные строки */
.info-row {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #f5f5f5;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: #888;
    font-size: 14px;
}

.info-value {
    color: #111;
    font-weight: 500;
    font-size: 14px;
}

/* Стоимость */
.cost-display {
    text-align: center;
    padding: 20px;
    background: #fafafa;
    border-radius: 12px;
    margin: 20px 0;
}

.cost-amount {
    font-size: 42px;
    font-weight: 300;
    color: #0D2B4E;
    line-height: 1.2;
    margin-bottom: 5px;
}

.cost-label {
    font-size: 13px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Кнопки */
.tracking-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.tracking-btn {
    padding: 14px 28px;
    border-radius: 40px;
    font-size: 13px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-decoration: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid #0D2B4E;
    cursor: pointer;
}

.tracking-btn-primary {
    background: #0D2B4E;
    color: white;
}

.tracking-btn-primary:hover {
    background: transparent;
    color: #0D2B4E;
}

.tracking-btn-secondary {
    background: transparent;
    color: #0D2B4E;
}

.tracking-btn-secondary:hover {
    background: #0D2B4E;
    color: white;
}

/* Адаптивность */
@media screen and (max-width: 768px) {
    .tracking-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .tracking-header {
        flex-direction: column;
        align-items: flex-start;
        padding: 25px;
    }
    
    .tracking-header-left h1 {
        font-size: 24px;
    }
    
    .tracking-actions {
        flex-direction: column;
    }
    
    .tracking-btn {
        width: 100%;
    }
    
    .progress-steps {
        flex-direction: column;
        gap: 20px;
    }
}

@media screen and (max-width: 480px) {
    .tracking-card {
        padding: 20px;
    }
    
    .cost-amount {
        font-size: 36px;
    }
    
    .route-city {
        font-size: 14px;
    }
    
    .route-address {
        font-size: 12px;
    }
}
</style>

<div class="tracking-page">
    <!-- Шапка с трек-номером -->
    <div class="tracking-header">
        <div class="tracking-header-left">
            <h1>Заказ #<?= htmlspecialchars($order['track_number']) ?></h1>
            <p>Создан: <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>
        </div>
        <div class="tracking-status-badge <?= $status_class ?>">
            <?= $status_text ?>
        </div>
    </div>

    <!-- Основная сетка -->
    <div class="tracking-grid">
        <!-- Левая колонка - информация о доставке -->
        <div class="tracking-card">
            <h2>Информация о доставке</h2>
            
            <!-- Прогресс доставки -->
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $progress ?>%;"></div>
                    <div class="progress-dot" style="left: <?= $progress ?>%;"></div>
                </div>
                
                <div class="progress-steps">
                    <div class="progress-step <?= ($progress >= 20) ? 'active' : '' ?> <?= ($progress >= 100) ? 'completed' : '' ?>">
                        <span>Создан</span>
                    </div>
                    <div class="progress-step <?= ($progress >= 60) ? 'active' : '' ?> <?= ($progress >= 100) ? 'completed' : '' ?>">
                        <span>В пути</span>
                    </div>
                    <div class="progress-step <?= ($progress >= 100) ? 'active completed' : '' ?>">
                        <span>Доставлен</span>
                    </div>
                </div>
            </div>
            
            <!-- Маршрут -->
            <div class="route-display">
                <div class="route-point">
                    <div class="route-dot route-dot-start"></div>
                    <div class="route-content">
                        <span class="route-label">Откуда</span>
                        <span class="route-city">
                            <?= !empty($order['from_city']) ? htmlspecialchars($order['from_city']) : 
                               (!empty($order['sender_city']) ? htmlspecialchars($order['sender_city']) : 'Не указано') ?>
                        </span>
                        <span class="route-address">
                            <?= !empty($order['from_address']) ? htmlspecialchars($order['from_address']) : '' ?>
                        </span>
                    </div>
                </div>
                
                <div class="route-point">
                    <div class="route-dot route-dot-end"></div>
                    <div class="route-content">
                        <span class="route-label">Куда</span>
                        <span class="route-city">
                            <?= !empty($order['to_city']) ? htmlspecialchars($order['to_city']) : 
                               (!empty($order['receiver_city']) ? htmlspecialchars($order['receiver_city']) : 'Не указано') ?>
                        </span>
                        <span class="route-address">
                            <?= !empty($order['to_address']) ? htmlspecialchars($order['to_address']) : '' ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Детали заказа -->
            <div class="info-row">
                <span class="info-label">Вес груза</span>
                <span class="info-value"><?= htmlspecialchars($order['weight'] ?? '0') ?> кг</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Тип перевозки</span>
                <span class="info-value">
                    <?php 
                    $delivery_type = $order['delivery_type'] ?? 'auto';
                    switch($delivery_type) {
                        case 'avia': echo 'Авиаперевозка'; break;
                        case 'rail': echo 'Железнодорожная'; break;
                        default: echo 'Автотранспорт';
                    }
                    ?>
                </span>
            </div>
            
            <?php if(!empty($order['track_number'])): ?>
            <div class="info-row">
                <span class="info-label">Трек-номер</span>
                <span class="info-value"><?= htmlspecialchars($order['track_number']) ?></span>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Правая колонка - стоимость и дополнительная информация -->
        <div>
            <div class="tracking-card">
                <h2>Стоимость доставки</h2>
                
                <?php
                // Расчет стоимости
                $base_price = 500;
                $price_per_kg = 50;
                $weight = floatval($order['weight'] ?? 0);
                $total_price = $base_price + ($weight * $price_per_kg);
                ?>
                
                <div class="cost-display">
                    <div class="cost-amount"><?= number_format($total_price, 0, ',', ' ') ?> ₽</div>
                    <div class="cost-label">Итоговая стоимость</div>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Базовая ставка</span>
                    <span class="info-value"><?= number_format($base_price, 0, ',', ' ') ?> ₽</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Стоимость за 1 кг</span>
                    <span class="info-value"><?= number_format($price_per_kg, 0, ',', ' ') ?> ₽</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Вес груза</span>
                    <span class="info-value"><?= $weight ?> кг</span>
                </div>
            </div>
            
            <!-- Дополнительная информация -->
            <div class="tracking-card" style="margin-top: 20px;">
                <h2>Дополнительно</h2>
                
                <div class="info-row">
                    <span class="info-label">Ожидаемая дата</span>
                    <span class="info-value"><?= date('d.m.Y', strtotime('+3 days', strtotime($order['created_at']))) ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">ID заказа</span>
                    <span class="info-value">#<?= $order['id'] ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Кнопки действий -->
    <div class="tracking-actions">
        <a href="orders.php" class="tracking-btn tracking-btn-secondary">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Назад к заказам
        </a>
        
        <?php if($progress == 100): ?>
        <a href="create_order.php" class="tracking-btn tracking-btn-primary">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            Создать новый заказ
        </a>
        <?php endif; ?>
    </div>
</div>

<script>
// Анимация движения ползунка при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    const progressFill = document.querySelector('.progress-fill');
    const progressDot = document.querySelector('.progress-dot');
    const targetProgress = <?= $progress ?>;
    
    if (!progressFill || !progressDot) return;
    
    // Устанавливаем начальные значения
    progressFill.style.width = '0%';
    progressDot.style.left = '0%';
    
    let currentProgress = 0;
    
    // Анимация
    const animation = setInterval(function() {
        currentProgress += 1;
        
        if (currentProgress >= targetProgress) {
            currentProgress = targetProgress;
            clearInterval(animation);
        }
        
        progressFill.style.width = currentProgress + '%';
        progressDot.style.left = currentProgress + '%';
        
    }, 20);
});
</script>

<?php include 'footer.php'; ?>