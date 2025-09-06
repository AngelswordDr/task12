<?php
require_once 'functions.php';
session_start();

if (!getCurrentUser()) {
    header('Location: login.php');
    exit;
}

$current_user = getCurrentUser();
$users = getUsersList();
$user_data = $users[$current_user];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет - SPA-Салон</title>
    <style>
        body { font-family: Arial; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .profile-card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .btn { background: #3498db; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 5px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-card">
            <h2>Личный кабинет</h2>
            <p><strong>Логин:</strong> <?= $current_user ?></p>
            <?php if ($user_data['birthday']): ?>
                <p><strong>Дата рождения:</strong> <?= date('d.m.Y', strtotime($user_data['birthday'])) ?></p>
                <?php if (isBirthdayToday($user_data['birthday'])): ?>
                    <p style="color: #e74c3c; font-weight: bold;">🎂 С Днем Рождения! Сегодня для вас скидка 5%!</p>
                <?php else: ?>
                    <p>До дня рождения: <?= getDaysUntilBirthday($user_data['birthday']) ?> дней</p>
                <?php endif; ?>
            <?php endif; ?>
            <p><strong>Дата регистрации:</strong> <?= $user_data['created_at'] ?></p>
            
            <a href="index.php" class="btn">На главную</a>
            <a href="logout.php" class="btn" style="background: #e74c3c;">Выйти</a>
        </div>
    </div>
</body>
</html>