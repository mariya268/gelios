<?php
// upload_slider_images.php - скрипт для загрузки изображений слайдера
require_once 'config.php';

$images = [
    [
        'service_id' => 'kasko_slider_1',
        'image_path' => 'C:\OSPanel\home\gelios\public\images\kasko_slider_1.jfif' // Укажите реальный путь
    ],
    [
        'service_id' => 'kasko_slider_2', 
        'image_path' => 'C:\OSPanel\home\gelios\public\images\kasko_slider_2.png'
    ],
    [
        'service_id' => 'kasko_slider_3',
        'image_path' => 'C:\OSPanel\home\gelios\public\images\kasko_slider_3.jpg'
    ]
];

foreach ($images as $image) {
    if (file_exists($image['image_path'])) {
        $image_data = file_get_contents($image['image_path']);
        $image_type = mime_content_type($image['image_path']);
        
        $stmt = mysqli_prepare($conn, "UPDATE insurance_products SET image_data = ?, image_type = ? WHERE service_id = ?");
        mysqli_stmt_bind_param($stmt, "sss", $image_data, $image_type, $image['service_id']);
        mysqli_stmt_execute($stmt);
        
        echo "Изображение для {$image['service_id']} загружено<br>";
    }
}
?>