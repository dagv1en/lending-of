<?php
require_once 'config.php';

if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header('Location: login.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Проверка совпадения новых паролей
    if ($newPassword !== $confirmPassword) {
        $message = 'Новые пароли не совпадают';
    } 
    // Проверка текущего пароля
    else if (!verifyAdmin($_SESSION['admin_username'], $currentPassword)) {
        $message = 'Текущий пароль неверен';
    } 
    // Обновление пароля
    else {
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $db = getDBConnection();
        $stmt = $db->prepare("UPDATE admins SET password_hash = ? WHERE username = ?");
        $stmt->bind_param("ss", $newHash, $_SESSION['admin_username']);
        
        if ($stmt->execute()) {
            $message = 'Пароль успешно изменен!';
        } else {
            $message = 'Ошибка при обновлении пароля: ' . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Смена пароля</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <h2>Смена пароля администратора</h2>
        <?php if($message): ?>
            <p class="<?= strpos($message, 'успешно') !== false ? 'success' : 'error' ?>"><?= $message ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <div>
                <label>Текущий пароль:</label>
                <input type="password" name="current_password" required>
            </div>
            <div>
                <label>Новый пароль:</label>
                <input type="password" name="new_password" required>
            </div>
            <div>
                <label>Подтвердите новый пароль:</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit">Сменить пароль</button>
        </form>
        <p><a href="admin.php">Вернуться в админку</a></p>
    </div>
</body>
</html>