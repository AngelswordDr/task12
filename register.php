<?php
require_once 'functions.php';
session_start();

if (getCurrentUser()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $birthday = $_POST['birthday'] ?: null;
    
    if (existsUser($login)) {
        $error = "Пользователь с таким логином уже существует";
    } else {
        saveUser($login, $password, $birthday);
        $_SESSION['user'] = ['login' => $login];
        $_SESSION['login_time'] = time();
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация - SPA-Салон</title>
    <style>
        body { font-family: Arial; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .register-form { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; }
        .form-group input { width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 5px; }
        .btn { background: #3498db; color: white; padding: 0.75rem; border: none; border-radius: 5px; width: 100%; cursor: pointer; }
        .error { color: #e74c3c; text-align: center; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="register-form">
        <h2 style="text-align: center; margin-bottom: 2rem;">Регистрация</h2>
        
        <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Логин:</label>
                <input type="text" name="login" required>
            </div>
            <div class="form-group">
                <label>Пароль:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Дата рождения (необязательно):</label>
                <input type="date" name="birthday">
            </div>
            <button type="submit" class="btn">Зарегистрироваться</button>
        </form>
        
        <p style="text-align: center; margin-top: 1rem;">
            Уже есть аккаунт? <a href="login.php">Войти</a>
        </p>
    </div>
</body>
</html>