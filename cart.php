<?php
session_start();
require_once 'config.php';

// Устанавливаем заголовок JSON для всех ответов
header('Content-Type: application/json; charset=utf-8');

// Включаем вывод ошибок для отладки
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Функция для отправки JSON ответа
function sendJsonResponse($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Функция для логирования
function logMessage($message) {
    error_log("CART: " . $message);
}

logMessage("=== CART.PHP STARTED ===");
logMessage("Request method: " . $_SERVER['REQUEST_METHOD']);
logMessage("POST data: " . print_r($_POST, true));
logMessage("GET data: " . print_r($_GET, true));
logMessage("Session user_id: " . ($_SESSION['user_id'] ?? 'not set'));

// Инициализация корзины в сессии
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Проверяем соединение с БД
if (!$conn) {
    logMessage("Database connection failed");
    sendJsonResponse(['success' => false, 'error' => 'Ошибка подключения к базе данных']);
}

// Вспомогательные функции
function getCartCount($conn, $user_id) {
    $stmt = mysqli_prepare($conn, "SELECT SUM(quantity) as total FROM user_cart WHERE user_id = ?");
    if (!$stmt) return 0;
    
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    return $row['total'] ?? 0;
}

function loadCartFromDatabase($conn, $user_id) {
    $stmt = mysqli_prepare($conn, "SELECT uc.product_id, uc.quantity, ip.service_id, ip.title, ip.price, ip.image_data, ip.image_type 
                                  FROM user_cart uc 
                                  JOIN insurance_products ip ON uc.product_id = ip.id 
                                  WHERE uc.user_id = ? AND ip.is_active = TRUE");
    if (!$stmt) {
        $_SESSION['cart'] = [];
        return;
    }
    
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $_SESSION['cart'] = [];
    while ($row = mysqli_fetch_assoc($result)) {
        // Не передаем BLOB данные изображений в JSON ответ
        $_SESSION['cart'][$row['service_id']] = [
            'title' => $row['title'],
            'price' => floatval($row['price']),
            'quantity' => $row['quantity'],
            'image_data' => null, // Не передаем BLOB данные
            'has_image' => !empty($row['image_data']), // Флаг наличия изображения
            'image_type' => $row['image_type'] ?? 'image/jpeg',
            'product_id' => $row['product_id']
        ];
    }
    mysqli_stmt_close($stmt);
}

function getProductInfo($conn, $service_id) {
    $stmt = mysqli_prepare($conn, "SELECT id, title, price FROM insurance_products WHERE service_id = ? AND is_active = TRUE");
    if (!$stmt) {
        return null;
    }
    
    mysqli_stmt_bind_param($stmt, "s", $service_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    return $product;
}

// Получение содержимого корзины
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['get_cart'])) {
    logMessage("Processing get_cart request");
    
    $user_id = $_SESSION['user_id'] ?? null;
    
    if ($user_id) {
        // Загружаем корзину из базы данных
        loadCartFromDatabase($conn, $user_id);
    }
    
    $cart_total = 0;
    $cart_count = 0;
    $cart_items = [];
    
    foreach ($_SESSION['cart'] as $service_id => $item) {
        $cart_total += $item['price'] * $item['quantity'];
        $cart_count += $item['quantity'];
        
        // Создаем упрощенный объект без BLOB данных
        $cart_items[$service_id] = [
            'title' => $item['title'],
            'price' => $item['price'],
            'quantity' => $item['quantity'],
            'has_image' => $item['has_image'] ?? false,
            'product_id' => $item['product_id'] ?? null
        ];
    }
    
    logMessage("Sending cart data: " . count($cart_items) . " items, total: $cart_total");
    
    sendJsonResponse([
        'success' => true,
        'cart_items' => $cart_items,
        'cart_total' => $cart_total,
        'cart_count' => $cart_count,
        'is_logged_in' => !is_null($user_id)
    ]);
}

// Добавление товара в корзину
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    logMessage("Processing add_to_cart request");
    
    $service_id = trim($_POST['service_id'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 1);
    $user_id = $_SESSION['user_id'] ?? null;
    
    logMessage("Add to cart - Service ID: '$service_id', User ID: " . ($user_id ?? 'null'));
    
    // Проверяем авторизацию
    if (!$user_id) {
        logMessage("User not logged in for adding to cart");
        sendJsonResponse([
            'success' => false, 
            'error' => 'Для добавления товаров в корзину необходимо авторизоваться',
            'is_logged_in' => false
        ]);
    }
    
    if (empty($service_id)) {
        sendJsonResponse(['success' => false, 'error' => 'Не указан идентификатор услуги']);
    }
    
    // Получаем информацию о товаре
    $product = getProductInfo($conn, $service_id);
    
    if (!$product) {
        logMessage("Product not found for service_id: $service_id");
        sendJsonResponse([
            'success' => false, 
            'error' => 'Товар не найден'
        ]);
    }
    
    logMessage("Product found: " . $product['title'] . ", ID: " . $product['id']);
    
    // Сохраняем в базу данных
    $stmt = mysqli_prepare($conn, "INSERT INTO user_cart (user_id, product_id, quantity) VALUES (?, ?, ?) 
                                 ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)");
    if (!$stmt) {
        logMessage("Failed to prepare insert query: " . mysqli_error($conn));
        sendJsonResponse(['success' => false, 'error' => 'Ошибка подготовки запроса INSERT']);
    }
    
    mysqli_stmt_bind_param($stmt, "iii", $user_id, $product['id'], $quantity);
    
    if (mysqli_stmt_execute($stmt)) {
        // Обновляем сессию
        if (isset($_SESSION['cart'][$service_id])) {
            $_SESSION['cart'][$service_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$service_id] = [
                'title' => $product['title'],
                'price' => floatval($product['price']),
                'quantity' => $quantity,
                'has_image' => false,
                'product_id' => $product['id']
            ];
        }
        
        // Рассчитываем общее количество товаров в корзине
        $cart_count = getCartCount($conn, $user_id);
        
        logMessage("Product added to cart successfully. New count: $cart_count");
        
        sendJsonResponse([
            'success' => true, 
            'cart_count' => $cart_count,
            'message' => 'Товар добавлен в корзину',
            'is_logged_in' => true
        ]);
    } else {
        $error = mysqli_error($conn);
        logMessage("Database error: " . $error);
        sendJsonResponse([
            'success' => false, 
            'error' => 'Ошибка при добавлении товара в корзину'
        ]);
    }
}

// Обновление количества товара
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $service_id = trim($_POST['service_id'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $user_id = $_SESSION['user_id'] ?? null;
    
    if (!$user_id) {
        sendJsonResponse(['success' => false, 'error' => 'Необходима авторизация', 'is_logged_in' => false]);
    }
    
    if (isset($_SESSION['cart'][$service_id])) {
        $product_id = $_SESSION['cart'][$service_id]['product_id'] ?? null;
        
        if ($quantity <= 0) {
            // Удаляем из базы
            if ($product_id) {
                $stmt = mysqli_prepare($conn, "DELETE FROM user_cart WHERE user_id = ? AND product_id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }
            unset($_SESSION['cart'][$service_id]);
        } else {
            // Обновляем в базе
            if ($product_id) {
                $stmt = mysqli_prepare($conn, "UPDATE user_cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "iii", $quantity, $user_id, $product_id);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }
            $_SESSION['cart'][$service_id]['quantity'] = $quantity;
        }
        
        // Обновляем счетчик корзины
        $cart_count = getCartCount($conn, $user_id);
        
        sendJsonResponse([
            'success' => true,
            'cart_count' => $cart_count,
            'is_logged_in' => true
        ]);
    } else {
        sendJsonResponse(['success' => false, 'error' => 'Товар не найден в корзине']);
    }
}

// Удаление товара из корзины
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_cart'])) {
    $service_id = trim($_POST['service_id'] ?? '');
    $user_id = $_SESSION['user_id'] ?? null;
    
    if (!$user_id) {
        sendJsonResponse(['success' => false, 'error' => 'Необходима авторизация', 'is_logged_in' => false]);
    }
    
    if (isset($_SESSION['cart'][$service_id])) {
        $product_id = $_SESSION['cart'][$service_id]['product_id'] ?? null;
        if ($product_id) {
            $stmt = mysqli_prepare($conn, "DELETE FROM user_cart WHERE user_id = ? AND product_id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
        unset($_SESSION['cart'][$service_id]);
        
        // Обновляем счетчик корзины
        $cart_count = getCartCount($conn, $user_id);
        
        sendJsonResponse([
            'success' => true,
            'cart_count' => $cart_count,
            'is_logged_in' => true
        ]);
    } else {
        sendJsonResponse(['success' => false, 'error' => 'Товар не найден в корзине']);
    }
}

// Если запрос не распознан
logMessage("Unknown request");
sendJsonResponse(['success' => false, 'error' => 'Неизвестный запрос']);
?>