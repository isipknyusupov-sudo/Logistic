<?php
require 'config.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Проверяем, авторизован ли пользователь
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$track_result = null;
$error = '';

// Обработка поиска по трек-номеру
if(isset($_GET['track_code']) && !empty($_GET['track_code'])) {
    $track_code = trim($_GET['track_code']);
    
    // Ищем заказ в базе данных
    $stmt = $conn->prepare("SELECT * FROM orders WHERE track_number = ?");
    $stmt->bind_param("s", $track_code);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $track_result = $result->fetch_assoc();
    } else {
        $error = "Заказ с таким номером не найден";
    }
}

include 'header.php';
?>

<div class="track-search-page">
    <div class="track-search-container">
        <h1 class="track-search-title">Отслеживание заказа</h1>
        <p class="track-search-description">Введите трек-номер вашего заказа</p>
        
        <form class="track-search-form" method="GET" action="">
            <div class="track-input-group">
                <input type="text" 
                       name="track_code" 
                       class="track-input" 
                       placeholder="Например: 266755"
                       value="<?= isset($_GET['track_code']) ? htmlspecialchars($_GET['track_code']) : '' ?>"
                       maxlength="10"
                       required>
                <button type="submit" class="track-search-btn">Найти</button>
            </div>
            <div class="track-example">
                6-значный номер из вашего заказа
            </div>
        </form>
        
        <?php if($error): ?>
            <div class="error-message">
                <?= $error ?>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if($track_result): ?>
        <div class="track-result">
            <h2 class="track-result-title">
                Заказ #<?= htmlspecialchars($track_result['track_number']) ?>
            </h2>
            
            <div class="track-info-grid">
                <div class="track-info-item">
                    <div class="track-info-label">Статус</div>
                    <div class="track-info-value">
                        <?php
                        $status_class = 'status-created';
                        $status_text = $track_result['status'];
                        if(strpos($status_text, 'достав') !== false) {
                            $status_class = 'status-delivered';
                        } elseif(strpos($status_text, 'пути') !== false) {
                            $status_class = 'status-transit';
                        }
                        ?>
                        <span class="status <?= $status_class ?>">
                            <?= htmlspecialchars($status_text) ?>
                        </span>
                    </div>
                </div>
                
                <div class="track-info-item">
                    <div class="track-info-label">Откуда</div>
                    <div class="track-info-value">
                        <?= htmlspecialchars($track_result['from_city'] ?? 'Не указано') ?>
                    </div>
                </div>
                
                <div class="track-info-item">
                    <div class="track-info-label">Куда</div>
                    <div class="track-info-value">
                        <?= htmlspecialchars($track_result['to_city'] ?? 'Не указано') ?>
                    </div>
                </div>
                
                <div class="track-info-item">
                    <div class="track-info-label">Вес груза</div>
                    <div class="track-info-value">
                        <?= htmlspecialchars($track_result['weight'] ?? '0') ?> кг
                    </div>
                </div>
                
                <div class="track-info-item">
                    <div class="track-info-label">Дата создания</div>
                    <div class="track-info-value">
                        <?= date('d.m.Y', strtotime($track_result['created_at'])) ?>
                    </div>
                </div>
                
                <div class="track-info-item">
                    <div class="track-info-label">Адрес доставки</div>
                    <div class="track-info-value">
                        <?= htmlspecialchars($track_result['to_address'] ?? 'Не указан') ?>
                    </div>
                </div>
            </div>
            
            <!-- Прогресс доставки -->
            <div class="track-progress">
                <h3 style="font-size: 16px; font-weight: 500; margin-bottom: 20px; color: #111; text-transform: uppercase; letter-spacing: 0.5px;">
                    Маршрут доставки
                </h3>
                
                <?php
                // Определяем прогресс в зависимости от статуса
                $progress = 0;
                if($track_result['status'] == 'Заказ создан') $progress = 20;
                elseif($track_result['status'] == 'В пути') $progress = 60;
                elseif(strpos($track_result['status'], 'достав') !== false) $progress = 100;
                ?>
                
                <div class="track-progress-bar">
                    <div class="track-progress-fill" style="width: <?= $progress ?>%;"></div>
                    <div class="track-progress-dot" style="left: <?= $progress ?>%;"></div>
                </div>
                
                <div class="track-cities">
                    <span><?= htmlspecialchars($track_result['from_city'] ?? 'Отправление') ?></span>
                    <span><?= htmlspecialchars($track_result['to_city'] ?? 'Назначение') ?></span>
                </div>
            </div>
            
            <div class="track-actions">
                <a href="orders.php" class="track-action-btn">К списку заказов</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>