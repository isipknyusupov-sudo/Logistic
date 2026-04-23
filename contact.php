<?php
require 'config.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$success_message = '';
$error_message = '';

// Обработка отправки формы
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? 'general');
    $message = trim($_POST['message'] ?? '');
    
    // Валидация
    if(empty($name) || empty($email) || empty($message)) {
        $error_message = 'Пожалуйста, заполните все обязательные поля';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Пожалуйста, введите корректный email';
    } else {
        
        // СОХРАНЯЕМ В БАЗУ ДАННЫХ
        $insert = $conn->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("sssss", $name, $email, $phone, $subject, $message);
        
        if($insert->execute()) {
            $success_message = 'Спасибо за обращение! Мы свяжемся с вами в ближайшее время.';
            $_POST = array(); // Очищаем форму
        } else {
            $error_message = 'Ошибка при сохранении сообщения. Пожалуйста, попробуйте позже.';
        }
        $insert->close();
    }
}

include 'header.php';
?>

<style>
.contact-page {
    max-width: 1200px;
    margin: 0 auto;
}

.contact-header {
    text-align: center;
    margin-bottom: 60px;
}

.contact-title {
    font-size: 48px;
    font-weight: 300;
    letter-spacing: -1px;
    color: #111;
    margin-bottom: 20px;
}

.contact-description {
    font-size: 18px;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 60px;
}

/* Контактная информация */
.contact-info {
    background: #ffffff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 40px;
}

.contact-info h2 {
    font-size: 24px;
    font-weight: 300;
    margin-bottom: 30px;
    color: #111;
}

.info-items {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
}

.info-icon {
    width: 48px;
    height: 48px;
    background: #f5f5f5;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.info-icon svg {
    width: 24px;
    height: 24px;
    stroke: #0D2B4E;
    stroke-width: 1.5;
    fill: none;
}

.info-content h3 {
    font-size: 16px;
    font-weight: 500;
    margin-bottom: 8px;
    color: #111;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-content p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 4px;
}

.info-content a {
    color: #0D2B4E;
    text-decoration: none;
    border-bottom: 1px solid transparent;
    transition: border-color 0.2s ease;
}

.info-content a:hover {
    border-bottom-color: #0D2B4E;
}

/* Форма обратной связи */
.contact-form {
    background: #ffffff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 40px;
}

.contact-form h2 {
    font-size: 24px;
    font-weight: 300;
    margin-bottom: 30px;
    color: #111;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #555;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-family: 'Inter', sans-serif;
    font-size: 15px;
    transition: all 0.2s ease;
    background: #fafafa;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #0D2B4E;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(13, 43, 78, 0.05);
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.required-field::after {
    content: '*';
    color: #e53e3e;
    margin-left: 4px;
}

.submit-btn {
    width: 100%;
    padding: 16px;
    background: #0D2B4E;
    color: white;
    border: 1px solid #0D2B4E;
    border-radius: 40px;
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 10px;
}

.submit-btn:hover {
    background: transparent;
    color: #0D2B4E;
}

/* Карта */
.map-container {
    background: #ffffff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 60px;
}

.map-container h2 {
    font-size: 24px;
    font-weight: 300;
    margin-bottom: 30px;
    color: #111;
}

.map-placeholder {
    background: #f5f5f5;
    border-radius: 12px;
    height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #888;
    font-size: 16px;
    border: 1px solid #eaeaea;
    position: relative;
    overflow: hidden;
}

.map-placeholder iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* Уведомления */
.alert {
    padding: 16px 24px;
    border-radius: 40px;
    margin-bottom: 30px;
    font-size: 14px;
    text-align: center;
}

.alert-success {
    background: #e8f5e8;
    color: #1e7e1e;
    border: 1px solid #b8e0b8;
}

.alert-error {
    background: #fff5f5;
    color: #c00;
    border: 1px solid #ffcdcd;
}

/* Часы работы */
.working-hours {
    margin-top: 30px;
    padding-top: 30px;
    border-top: 1px solid #f0f0f0;
}

.working-hours h3 {
    font-size: 16px;
    font-weight: 500;
    margin-bottom: 15px;
    color: #111;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.hours-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    color: #666;
}

.hours-item span:first-child {
    font-weight: 500;
    color: #555;
}

/* Адаптивность */
@media screen and (max-width: 768px) {
    .contact-title {
        font-size: 36px;
    }
    
    .contact-description {
        font-size: 16px;
    }
    
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .contact-info,
    .contact-form {
        padding: 30px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .map-placeholder {
        height: 300px;
    }
}

@media screen and (max-width: 480px) {
    .contact-title {
        font-size: 28px;
    }
    
    .contact-info,
    .contact-form {
        padding: 25px;
    }
    
    .info-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .info-icon {
        width: 40px;
        height: 40px;
    }
    
    .info-icon svg {
        width: 20px;
        height: 20px;
    }
    
    .map-placeholder {
        height: 250px;
    }
}
</style>

<div class="contact-page">
    <!-- Заголовок -->
    <div class="contact-header">
        <h1 class="contact-title">Контакты</h1>
        <p class="contact-description">
            Свяжитесь с нами любым удобным способом. Мы всегда рады помочь!
        </p>
    </div>

    <!-- Уведомления -->
    <?php if($success_message): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-error"><?= $error_message ?></div>
    <?php endif; ?>

    <!-- Контактная информация и форма -->
    <div class="contact-grid">
        <!-- Левая колонка - контактная информация -->
        <div class="contact-info">
            <h2>Связаться с нами</h2>
            
            <div class="info-items">
                <!-- Адрес -->
                <div class="info-item">
                    <div class="info-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 21C15.5 17.4 19 14.1764 19 10.2C19 6.22355 15.866 3 12 3C8.13401 3 5 6.22355 5 10.2C5 14.1764 8.5 17.4 12 21Z" stroke="currentColor" stroke-width="1.5"/>
                            <circle cx="12" cy="10" r="2" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <div class="info-content">
                        <h3>Офис</h3>
                        <p>г. Москва, ул. Тверская 15</p>
                        <p>Бизнес-центр "Платформа", офис 405</p>
                    </div>
                </div>
                
                <!-- Телефон -->
                <div class="info-item">
                    <div class="info-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M22 16.92V19C22.001 19.7465 21.7922 20.4789 21.4018 21.1084C21.0113 21.7379 20.4581 22.2369 19.8028 22.544C19.1475 22.8511 18.4195 22.9524 17.7061 22.8349C16.9927 22.7174 16.3281 22.3864 15.8 21.89C13.7599 19.9791 12.0136 17.7755 10.62 15.35C9.74734 13.8814 9.04851 12.307 8.54 10.66C8.26378 9.69141 8.12899 8.68797 8.14 7.68C8.13499 6.95519 8.28579 6.23716 8.58234 5.57653C8.87888 4.91589 9.31399 4.3306 9.855 3.86C10.3866 3.36756 11.0302 3.01061 11.7348 2.81927C12.4393 2.62794 13.1808 2.60837 13.8947 2.76211C14.6087 2.91585 15.2724 3.23808 15.8323 3.69906C16.3922 4.16003 16.8288 4.74407 17.1 5.4C17.5609 6.42888 17.8889 7.51148 18.08 8.62" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="info-content">
                        <h3>Телефон</h3>
                        <p><a href="tel:+74951234567">+7 (903) 686-65-99</a></p>
                        <p>Ежедневно с 9:00 до 21:00</p>
                    </div>
                </div>
                
                <!-- Email -->
                <div class="info-item">
                    <div class="info-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="2" y="4" width="20" height="16" rx="3" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M22 7L12 14L2 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="info-content">
                        <h3>Email</h3>
                        <p><a href="mailto:info@logistics.ru">info@logistics.ru</a></p>
                        <p><a href="mailto:support@logistics.ru">support@logistics.ru</a></p>
                    </div>
                </div>
                
                <!-- Мессенджеры -->
                <div class="info-item">
                    <div class="info-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 11.5C21 16.1944 17.1944 20 12.5 20C11.4 20 10.2 19.7 9.2 19.2L3 21L4.8 14.8C4.3 13.8 4 12.7 4 11.5C4 6.80558 7.80558 3 12.5 3C17.1944 3 21 6.80558 21 11.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="info-content">
                        <h3>Мессенджеры</h3>
                        <p><a href="#">WhatsApp: +7 (903) 686-65-99</a></p>
                        <p><a href="#">Telegram: @logistics_support</a></p>
                    </div>
                </div>
            </div>
            
            <!-- Часы работы -->
            <div class="working-hours">
                <h3>Часы работы</h3>
                <div class="hours-item">
                    <span>Понедельник - Пятница</span>
                    <span>9:00 - 20:00</span>
                </div>
                <div class="hours-item">
                    <span>Суббота</span>
                    <span>10:00 - 18:00</span>
                </div>
                <div class="hours-item">
                    <span>Воскресенье</span>
                    <span>Выходной</span>
                </div>
            </div>
        </div>
        
        <!-- Правая колонка - форма обратной связи -->
        <div class="contact-form">
            <h2>Написать нам</h2>
            
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label class="required-field">Имя</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="+7 (999) 123-45-67">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="required-field">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Тема обращения</label>
                    <select name="subject">
                        <option value="general" <?= (isset($_POST['subject']) && $_POST['subject'] == 'general') ? 'selected' : '' ?>>Общий вопрос</option>
                        <option value="order" <?= (isset($_POST['subject']) && $_POST['subject'] == 'order') ? 'selected' : '' ?>>Вопрос по заказу</option>
                        <option value="support" <?= (isset($_POST['subject']) && $_POST['subject'] == 'support') ? 'selected' : '' ?>>Техническая поддержка</option>
                        <option value="partnership" <?= (isset($_POST['subject']) && $_POST['subject'] == 'partnership') ? 'selected' : '' ?>>Сотрудничество</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="required-field">Сообщение</label>
                    <textarea name="message" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                </div>
                
                <button type="submit" name="send_message" class="submit-btn">
                    Отправить сообщение
                </button>
            </form>
        </div>
    </div>
    
    <!-- Карта -->
    <div class="map-container">
        <h2>Как нас найти</h2>
        <div class="map-placeholder">
            <!-- Здесь можно вставить iframe с картой -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2245.752582629414!2d37.60652831590126!3d55.75582699839999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b54a5a4c5c5c5d%3A0x5c5c5c5c5c5c5c5c!2z0JzQvtGB0LrQstCwLCDQoNC-0YHRgdC40Y8!5e0!3m2!1sru!2s!4v1620000000000!5m2!1sru!2s" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
