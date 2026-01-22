<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Добавьте логирование для отладки
    error_log("Login attempt: " . $_POST['login']);
    
    $login = mysqli_real_escape_string($conn, trim($_POST['login']));
    $password = $_POST['password'];
    
    if (empty($login) || empty($password)) {
        $_SESSION['error'] = "Все поля обязательны для заполнения";
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    // Проверка соединения с БД
    if (!$conn) {
        $_SESSION['error'] = "Ошибка подключения к базе данных";
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    $query = "SELECT * FROM user WHERE login = '$login' OR email = '$login'";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        $_SESSION['error'] = "Ошибка запроса: " . mysqli_error($conn);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Проверяем пароль
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_fio'] = $user['fio'];

            // Загружаем корзину пользователя из базы данных
            loadUserCart($conn, $user['id']);
            
            $_SESSION['success'] = "Вы вошли успешно!";
            
            // ВОЗВРАЩАЕМСЯ НА ТУ ЖЕ СТРАНИЦУ, А НЕ НА ГЛАВНУЮ
            $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
            header('Location: ' . $referer);
            exit();
        } else {
            $_SESSION['error'] = "Неверный пароль";
        }
    } else {
        $_SESSION['error'] = "Пользователь не найден";
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

/**
 * Функция для загрузки корзины пользователя из базы данных
 */
function loadUserCart($conn, $user_id) {
    // Проверяем существование таблицы user_cart
    $table_exists = mysqli_query($conn, "SHOW TABLES LIKE 'user_cart'");
    
    if (mysqli_num_rows($table_exists) == 0) {
        error_log("Table user_cart does not exist, using session cart only");
        $_SESSION['cart'] = [];
        return;
    }
    
    // Загружаем корзину из базы данных - ИСПРАВЛЕННЫЙ ЗАПРОС
    $stmt = mysqli_prepare($conn, "SELECT uc.product_id, uc.quantity, ip.service_id, ip.title, ip.price, ip.image_data, ip.image_type 
                                  FROM user_cart uc 
                                  JOIN insurance_products ip ON uc.product_id = ip.id 
                                  WHERE uc.user_id = ? AND ip.is_active = TRUE");
    
    if (!$stmt) {
        error_log("Error preparing statement: " . mysqli_error($conn));
        $_SESSION['cart'] = [];
        return;
    }
    
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    
    if (!mysqli_stmt_execute($stmt)) {
        error_log("Error executing statement: " . mysqli_stmt_error($stmt));
        $_SESSION['cart'] = [];
        return;
    }
    
    $result = mysqli_stmt_get_result($stmt);
    
    $_SESSION['cart'] = [];
    $cart_count = 0;
    
    while ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['cart'][$row['service_id']] = [
            'title' => $row['title'],
            'price' => floatval($row['price']),
            'quantity' => $row['quantity'],
            'image_data' => $row['image_data'],
            'image_type' => $row['image_type'] ?? 'image/jpeg',
            'product_id' => $row['product_id']
        ];
        $cart_count += $row['quantity'];
    }
    
    mysqli_stmt_close($stmt);
    
    error_log("Loaded cart for user $user_id: $cart_count items");
}
?>