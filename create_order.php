<?php
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

include 'header.php';
?>

<div class="create-page">
    <h1 class="page-title">Создание заказа</h1>

    <form action="save_order.php" method="POST">
        <div class="form-grid">
            <div>
                <div class="section">
                    <h3>Отправление</h3>
                    <div class="input-group">
                        <label>Город отправления</label>
                        <input type="text" name="from_city" required>
                    </div>
                    <div class="input-group">
                        <label>Адрес отправления</label>
                        <input type="text" name="from_address" required>
                    </div>
                </div>

                <div class="section">
                    <h3>Получение</h3>
                    <div class="input-group">
                        <label>Город назначения</label>
                        <input type="text" name="to_city" required>
                    </div>
                    <div class="input-group">
                        <label>Адрес доставки</label>
                        <input type="text" name="to_address" required>
                    </div>
                </div>

                <div class="section">
                    <h3>Информация о грузе</h3>
                    <div class="input-group">
                        <label>Вес (кг)</label>
                        <input type="number" name="weight" id="weight" required>
                    </div>
                    <div class="input-group">
                        <label>Тип перевозки</label>
                        <select name="delivery_type" id="delivery_type">
                            <option value="auto">Автотранспорт</option>
                            <option value="avia">Авиаперевозка</option>
                            <option value="rail">Железнодорожная</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Создать заказ</button>
            </div>

            <div class="side-box">
                <div class="section" style="border: none; padding: 0;">
                    <h3>Расчёт стоимости</h3>
                    <div style="margin-bottom: 10px;">Базовая ставка: 500 ₽</div>
                    <div style="margin-bottom: 20px;">Стоимость за 1 кг: 50 ₽</div>
                    <div class="price-box">
                        <span id="totalPrice">500</span> ₽
                    </div>
                </div>

                <div class="section" style="border: none; padding: 0; margin-top: 30px;">
                    <h3>Срок доставки</h3>
                    <div style="color: #555;">3–5 рабочих дней</div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function calculatePrice(){
    let weight = document.getElementById("weight").value;
    let base = 500;
    let pricePerKg = 50;

    if(weight > 0){
        let total = base + (weight * pricePerKg);
        document.getElementById("totalPrice").innerText = total;
    }
}

document.getElementById("weight").addEventListener("input", calculatePrice);
</script>

<?php include 'footer.php'; ?>