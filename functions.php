<?php
function getUsersList() {
    $users_file = 'users.json';
    if (file_exists($users_file)) {
        $data = file_get_contents($users_file);
        return json_decode($data, true) ?: [];
    }
    return [];
}

function existsUser($login) {
    $users = getUsersList();
    return isset($users[$login]);
}

function checkPassword($login, $password) {
    $users = getUsersList();
    if (isset($users[$login])) {
        return password_verify($password, $users[$login]['password']);
    }
    return false;
}

function getCurrentUser() {
    return $_SESSION['user']['login'] ?? null;
}

function saveUser($login, $password, $birthday = null) {
    $users = getUsersList();
    $users[$login] = [
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'birthday' => $birthday,
        'created_at' => date('Y-m-d H:i:s')
    ];
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
}

function getDiscountTimeLeft() {
    if (!isset($_SESSION['login_time'])) {
        $_SESSION['login_time'] = time();
        return 24 * 3600; // 24 часа в секундах
    }
    
    $elapsed = time() - $_SESSION['login_time'];
    $time_left = 24 * 3600 - $elapsed;
    
    return max(0, $time_left);
}

function getDaysUntilBirthday($birthday) {
    if (!$birthday) return null;
    
    $today = new DateTime();
    $birthday_date = new DateTime($birthday);
    $birthday_date->setDate($today->format('Y'), $birthday_date->format('m'), $birthday_date->format('d'));
    
    if ($birthday_date < $today) {
        $birthday_date->modify('+1 year');
    }
    
    $interval = $today->diff($birthday_date);
    return $interval->days;
}

function isBirthdayToday($birthday) {
    if (!$birthday) return false;
    
    $today = new DateTime();
    $birthday_date = new DateTime($birthday);
    
    return $today->format('m-d') === $birthday_date->format('m-d');
}
?>