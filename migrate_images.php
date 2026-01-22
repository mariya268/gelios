<?php
require_once 'config.php';

// Получаем все продукты с путями к изображениям
$result = mysqli_query($conn, "SELECT service_id, image_path FROM insurance_products WHERE image_path IS NOT NULL AND image_path != ''");

while ($row = mysqli_fetch_assoc($result)) {
    $service_id = $row['service_id'];
    $image_path = $row['image_path'];
    
    // Проверяем существует ли файл
    if (file_exists($image_path)) {
        $image_data = file_get_contents($image_path);
        $image_type = mime_content_type($image_path);
        
        $stmt = mysqli_prepare($conn, "UPDATE insurance_products SET image_data = ?, image_type = ? WHERE service_id = ?");
        mysqli_stmt_bind_param($stmt, "sss", $image_data, $image_type, $service_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "Изображение перенесено для услуги: $service_id<br>";
        } else {
            echo "Ошибка переноса для услуги: $service_id - " . mysqli_error($conn) . "<br>";
        }
    } else {
        echo "Файл не найден: $image_path<br>";
    }
}

echo "Миграция завершена!";
?>