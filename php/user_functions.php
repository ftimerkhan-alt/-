<?php
// Файл: php/user_functions.php (MySQL версия)
require_once 'config.php';

function registerUser($login, $password, $full_name, $phone, $email) {
    global $db_conn;
    
    if (!$db_conn) {
        return ['error' => 'Ошибка подключения к базе данных'];
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Экранирование для MySQL
    $login = mysqli_real_escape_string($db_conn, $login);
    $full_name = mysqli_real_escape_string($db_conn, $full_name);
    $phone = mysqli_real_escape_string($db_conn, $phone);
    $email = mysqli_real_escape_string($db_conn, $email);
    
    $query = "INSERT INTO users (login, password, full_name, phone, email, role) 
              VALUES ('$login', '$hashed_password', '$full_name', '$phone', '$email', 'user')";
    
    $result = mysqli_query($db_conn, $query);
    
    if ($result) {
        return true;
    } else {
        if (mysqli_errno($db_conn) == 1062) { // 1062 - Duplicate entry
            return ['error' => 'Пользователь с таким логином уже существует'];
        } else {
            return ['error' => 'Ошибка при регистрации: ' . mysqli_error($db_conn)];
        }
    }
}

function findUserByLogin($login) {
    global $db_conn;
    
    if (!$db_conn) {
        return false;
    }
    
    $login = mysqli_real_escape_string($db_conn, $login);
    $query = "SELECT * FROM users WHERE login = '$login'";
    $result = mysqli_query($db_conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return false;
}

function userExists($login) {
    global $db_conn;
    
    if (!$db_conn) {
        return false;
    }
    
    $login = mysqli_real_escape_string($db_conn, $login);
    $query = "SELECT id FROM users WHERE login = '$login'";
    $result = mysqli_query($db_conn, $query);
    
    return ($result && mysqli_num_rows($result) > 0);
}
?>