<?php
require_once 'config.php';

// Проверка авторизации
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

$db = getDBConnection(); // Используем функцию из config.php

// Удаление записи
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->query("DELETE FROM bookings WHERE id = $id");
}

$result = $db->query("SELECT * FROM bookings ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="SVG/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="admin.css">
    <!-- Новые стили -->
    <style>
        /* Стили для кнопки выхода */
        .logout-btn {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #ff5252, #d32f2f);
            color: white !important;
            text-decoration: none;
            border-radius: 50px;
            margin-left: 20px;
            font-weight: 700;
            box-shadow: 0 4px 8px rgba(211, 47, 47, 0.3);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Manrope', sans-serif;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(211, 47, 47, 0.4);
            background: linear-gradient(135deg, #ff6b6b, #e53935);
        }

        /* Стили для формы смены пароля */
        .password-change-container {
            margin: 30px auto;
            padding: 25px;
            border-radius: 12px;
            max-width: 500px;
            background: #ffffff;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            transition: box-shadow 0.4s ease;
        }

        .password-change-container:hover {
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
        }

        .password-change-container h3 {
            margin-top: 0;
            color: #2c3e50;
            font-size: 1.4rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .password-change-container input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin: 12px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
            box-sizing: border-box;
            font-family: 'Manrope', sans-serif;
        }

        .password-change-container input[type="password"]:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
        }

        .password-change-container button[type="submit"] {
            width: 100%;
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: transform 0.3s, background 0.3s;
            margin-top: 10px;
            font-family: 'Manrope', sans-serif;
        }

        .password-change-container button[type="submit"]:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #66BB6A, #388E3C);
        }

        /* Анимация строк таблицы */
        .adminRow:not(.header) {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .adminRow:not(.header):hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        /* Стили для кнопки удаления */
        .adminRow .adminColumn button {
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .adminRow .adminColumn button:hover {
            background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
            color: white;
        }
        </style>

<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>МосАрендаAdminTable</title>
</head>
<body>
     <header>
        <div class="headerInner">
            <div class="container">
                <div class="headerInfo">
                    <div class="headerLogo">
                        <img class="headerLogoImg" src="SVG/logo.svg" alt="">
                        <div class="headerLogoText">МосАренда</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <a href="index.html" class="headerInnerBackToPage">На сайт</a>
                        <a href="logout.php" class="logout-btn">Выйти</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container">
        <div class="filters">
            <input type="text" id="searchInput" placeholder="Поиск...">
            <select id="propertyFilter">
                <option value="">Все объекты</option>
                <?php 
                $properties = $db->query("SELECT DISTINCT property FROM bookings");
                while($prop = $properties->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($prop['property']) ?>">
                    <?= htmlspecialchars($prop['property']) ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="adminbody">
            <div class="adminRow header">
                <p class="adminColumn">ID</p>
                <p class="adminColumn">Имя</p>
                <p class="adminColumn">Фамилия</p>
                <p class="adminColumn">Телефон</p>
                <p class="adminColumn">Объект</p>
                <p class="adminColumn">Дата</p>
                <p class="adminColumn">Действия</p>
            </div>
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="adminRow">
                <p class="adminColumn"><?= $row['id'] ?></p>
                <p class="adminColumn"><?= htmlspecialchars($row['first_name']) ?></p>
                <p class="adminColumn"><?= htmlspecialchars($row['last_name']) ?></p>
                <p class="adminColumn"><?= htmlspecialchars($row['phone']) ?></p>
                <p class="adminColumn"><?= htmlspecialchars($row['property']) ?></p>
                <p class="adminColumn"><?= date('d.m.Y H:i', strtotime($row['created_at'])) ?></p>
                <p class="adminColumn">
                    <button onclick="confirmDelete(<?= $row['id'] ?>)">Удалить</button>
                </p>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('searchInput');
        const propertyFilter = document.getElementById('propertyFilter');
        const rows = document.querySelectorAll('.adminRow:not(.header)');
        
        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const propertyValue = propertyFilter.value;
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('.adminColumn');
                const rowText = Array.from(cells).map(cell => cell.textContent.toLowerCase()).join(' ');
                const matchesSearch = rowText.includes(searchTerm);
                const matchesProperty = propertyValue === '' || 
                    cells[4].textContent === propertyValue;
                
                row.style.display = (matchesSearch && matchesProperty) ? '' : 'none';
            });
        }
        
        searchInput.addEventListener('input', filterTable);
        propertyFilter.addEventListener('change', filterTable);
    });
    </script>
    <div class="password-change-container">
        <h3>Смена пароля администратора</h3>
        <form method="POST" action="change_password.php">
            <input type="password" name="current_password" placeholder="Текущий пароль" required>
            <input type="password" name="new_password" placeholder="Новый пароль" required>
            <button type="submit">Изменить пароль</button>
        </form>
    </div>
</body>
</html>
</div>
</body>
</html>