<?php
require_once 'functions.php';
session_start();

$current_user = getCurrentUser();
$users = getUsersList();
$user_data = $current_user ? $users[$current_user] : null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>SPA-Салон "Релакс"</title>
</head>
<body>
    <div class="container">
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <?php if ($current_user): ?>
                    <li><a href="profile.php">Личный кабинет</a></li>
                    <li><a href="logout.php">Выйти</a></li>
                <?php else: ?>
                    <li><a href="login.php">Войти</a></li>
                    <li><a href="register.php">Регистрация</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="page">
            <div class="welcome-banner">
                <h1>Добро пожаловать в SPA-Салон "Релакс"</h1>
                <p>Ваш оазис спокойствия и красоты в центре города</p>
            </div>

            <?php if ($current_user): ?>
                <?php
                $time_left = getDiscountTimeLeft();
                $hours = floor($time_left / 3600);
                $minutes = floor(($time_left % 3600) / 60);
                $seconds = $time_left % 60;
                ?>
                <div class="discount-timer">
                    <h3>🎁 Ваша персональная скидка 15%</h3>
                    <p>До конца акции: <?= sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds) ?></p>
                </div>

                <?php if ($user_data && isset($user_data['birthday'])): ?>
                    <?php if (isBirthdayToday($user_data['birthday'])): ?>
                        <div class="birthday-alert">
                            <h3>🎂 С Днем Рождения!</h3>
                            <p>Сегодня для вас действует дополнительная скидка 5% на все услуги!</p>
                        </div>
                    <?php else: ?>
                        <?php $days_until_birthday = getDaysUntilBirthday($user_data['birthday']); ?>
                        <div style="background: #74b9ff; color: white; padding: 1rem; border-radius: 10px; text-align: center;">
                            <p>До вашего дня рождения осталось: <?= $days_until_birthday ?> дней</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>

            <h2>Акционные предложения</h2>
            <div class="services-grid">
                <div class="service-card">
                    <h3>💆‍♀️ Массаж всего тела</h3>
                    <p>Расслабляющий массаж с аромамаслами</p>
                    <p><strong>Цена: 3000 руб.</strong></p>
                    <?php if ($current_user): ?><p style="color: #e74c3c;"><strong>Со скидкой: 2550 руб.</strong></p><?php endif; ?>
                </div>
                
                <div class="service-card">
                    <h3>🧖‍♀️ СПА-программа</h3>
                    <p>Комплексный уход за телом и лицом</p>
                    <p><strong>Цена: 5000 руб.</strong></p>
                    <?php if ($current_user): ?><p style="color: #e74c3c;"><strong>Со скидкой: 4250 руб.</strong></p><?php endif; ?>
                </div>
                
                <div class="service-card">
                    <h3>💅 Уход за руками</h3>
                    <p>Маникюр и парафинотерапия</p>
                    <p><strong>Цена: 2000 руб.</strong></p>
                    <?php if ($current_user): ?><p style="color: #e74c3c;"><strong>Со скидкой: 1700 руб.</strong></p><?php endif; ?>
                </div>
            </div>

            <?php if (!$current_user): ?>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="register.php" class="btn">Зарегистрироваться и получить скидку</a>
                    <a href="login.php" class="btn">Войти в личный кабинет</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>