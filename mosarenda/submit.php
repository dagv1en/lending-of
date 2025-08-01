<?php
require_once 'config.php';

// Если функция sanitize не определена, создаем ее
if (!function_exists('sanitize')) {
    function sanitize($input) {
        if (is_array($input)) {
            return array_map('sanitize', $input);
        }
        
        // Удаляем лишние пробелы
        $input = trim($input);
        
        // Преобразуем специальные символы в HTML-сущности
        $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        return $input;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $db = getDBConnection();
        
        // Санитизация данных
        $firstName = sanitize($_POST['first_name']);
        $lastName = sanitize($_POST['last_name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $property = sanitize($_POST['property']);

        // Проверка обязательных полей
        if (empty($firstName) || empty($phone)) {
            throw new Exception("Имя и телефон обязательны для заполнения");
        }

        // Подготовленный запрос
        $stmt = $db->prepare("INSERT INTO bookings (first_name, last_name, email, phone, property) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $firstName, $lastName, $email, $phone, $property);

        if ($stmt->execute()) {
            // Успешная отправка
            echo json_encode(['status' => 'success']);
        } else {
            throw new Exception("Ошибка базы данных: " . $stmt->error);
        }
        
        $stmt->close();
        $db->close();
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo "Метод не разрешен";
}
?>