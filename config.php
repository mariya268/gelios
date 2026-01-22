<?php
// config.php - конфигурация базы данных
$servername = "MySQL-8.0";
$database = "masha"; 
$username = "root";
$password = "uqMB)O]LD*_aiw]8";

// Создаем соединение
$conn = mysqli_connect($servername, $username, $password, $database);

// Проверяем соединение
if (!$conn) {
    die("Ошибка подключения к базе данных");
}

// Устанавливаем кодировку
mysqli_set_charset($conn, "utf8mb4");
?>