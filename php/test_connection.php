<?php
// Файл: test_connection.php
// Назначение: Проверка подключения к БД и вывод данных из таблицы users

// Включаем отображение ошибок для отладки
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключаем файл с настройками соединения
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест подключения к БД</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        h1 {
            color: #333;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h1>Тест подключения к базе данных "Корочки.есть"</h1>

    <?php
    // Проверяем, установлено ли соединение
    if (!$db_conn) {
        echo '<div class="error">';
        echo '<strong>Ошибка:</strong> Подключение к базе данных отсутствует.';
        echo '</div>';
    } else {
        echo '<div class="success">';
        echo '<strong>Успех:</strong> Подключение к базе данных установлено!';
        echo '</div>';

        // Выполняем запрос к таблице users
        $query = "SELECT id, login, full_name, phone, email, role, created_at FROM users ORDER BY id";
        $result = mysqli_query($db_conn, $query);

        if (!$result) {
            echo '<div class="error">';
            echo '<strong>Ошибка запроса:</strong> ' . mysqli_error($db_conn);
            echo '</div>';
        } else {
            $rows_count = mysqli_num_rows($result);
            echo "<p>Найдено пользователей: <strong>$rows_count</strong></p>";

            if ($rows_count > 0) {
                // Выводим данные в таблицу
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>ID</th>';
                echo '<th>Логин</th>';
                echo '<th>ФИО</th>';
                echo '<th>Телефон</th>';
                echo '<th>Email</th>';
                echo '<th>Роль</th>';
                echo '<th>Дата регистрации</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['login']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['role']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<p>Таблица users пуста.</p>';
            }

            // Освобождаем ресурсы
            mysqli_free_result($result);
        }

        // Дополнительная проверка: выводим структуру таблиц
        echo '<h2>Проверка связанных таблиц</h2>';

        // Проверяем таблицу payment_methods
        $query_pm = "SELECT * FROM payment_methods";
        $result_pm = mysqli_query($db_conn, $query_pm);
        
        if ($result_pm && mysqli_num_rows($result_pm) > 0) {
            echo '<h3>Способы оплаты:</h3>';
            echo '<ul>';
            while ($row = mysqli_fetch_assoc($result_pm)) {
                echo '<li>' . htmlspecialchars($row['id']) . ' - ' . htmlspecialchars($row['name']) . '</li>';
            }
            echo '</ul>';
            mysqli_free_result($result_pm);
        }

        // Проверяем количество заявок
        $query_app = "SELECT COUNT(*) as count FROM applications";
        $result_app = mysqli_query($db_conn, $query_app);
        if ($result_app) {
            $row = mysqli_fetch_assoc($result_app);
            $app_count = $row['count'];
            echo "<p>Количество заявок в базе: <strong>$app_count</strong></p>";
            mysqli_free_result($result_app);
        }

        // Закрываем соединение
        mysqli_close($db_conn);
    }
    ?>

    <p><strong>Информация о подключении:</strong></p>
    <ul>
        <li>Хост: localhost</li>
        <li>Порт: 3306</li>
        <li>База данных: korochki_portal</li>
        <li>Пользователь: root</li>
        <li>Тип БД: MySQL</li>
    </ul>
</body>
</html>