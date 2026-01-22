<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем и очищаем данные
    $fio = mysqli_real_escape_string($conn, trim($_POST['fio']));
    $login = mysqli_real_escape_string($conn, trim($_POST['login']));
    $telephone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $password_confirm = $_POST['password-confirm'];
    
    // Простая валидация
    if (empty($fio) || empty($login) || empty($telephone) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Все поля обязательны для заполнения";
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    if ($password !== $password_confirm) {
        $_SESSION['error'] = "Пароли не совпадают";
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Пароль должен быть не менее 6 символов";
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    // Проверяем уникальность логина и email
    $check_query = "SELECT id FROM user WHERE login = '$login' OR email = '$email'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Пользователь с таким логином или email уже существует";
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    // Регистрируем пользователя
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $insert_query = "INSERT INTO user (fio, login, phone, email, password) 
                    VALUES ('$fio', '$login', '$telephone', '$email', '$hashed_password')";
    
    if (mysqli_query($conn, $insert_query)) {
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['user_login'] = $login;
        $_SESSION['user_fio'] = $fio;

        $_SESSION['success'] = "Регистрация успешна!";

        header('Location: index.php');
        exit();
    } else {
        $_SESSION['error'] = "Ошибка при регистрации";
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
}
?>