<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['review-name']));
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $text = mysqli_real_escape_string($conn, trim($_POST['review-text']));
    
    // Отладочная информация
    error_log("Review submission:");
    error_log("Name: $name");
    error_log("Rating: $rating");
    error_log("Text: $text");
    
    // Проверка обязательных полей
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Укажите ваше имя";
    }
    
    if ($rating < 1 || $rating > 5) {
        $errors[] = "Выберите оценку от 1 до 5 звезд";
    }
    
    if (empty($text)) {
        $errors[] = "Напишите текст отзыва";
    }
    
    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    // Сохранение в базу данных
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    $session_id = session_id();
    
    $query = "INSERT INTO reviews (user_id, name, rating, text, session, created_at) 
             VALUES ('$user_id', '$name', '$rating', '$text', '$session_id', NOW())";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Спасибо за ваш отзыв!";
    } else {
        error_log("Database error: " . mysqli_error($conn));
        $_SESSION['error'] = "Ошибка при сохранении отзыва. Пожалуйста, попробуйте позже.";
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
?>