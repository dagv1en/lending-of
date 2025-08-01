<?php
// Настройки сессии
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Настройки администратора
define('ADMIN_LOGIN', 'admin');
define('ADMIN_PASSWORD', 'admin123'); // Простой статический пароль

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mos_arenda');

// Подключение к БД
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            die("Ошибка подключения к базе данных");
        }
        
        $conn->set_charset("utf8mb4");
    }
    
    return $conn;
}
?>