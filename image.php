<?php
session_start();
require_once 'config.php';

if (isset($_GET['service_id'])) {
    $service_id = $_GET['service_id'];
    
    $stmt = mysqli_prepare($conn, "SELECT image_data, image_type FROM insurance_products WHERE service_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $service_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $service = mysqli_fetch_assoc($result);
    
    if ($service && $service['image_data']) {
        header("Content-Type: " . $service['image_type']);
        echo $service['image_data'];
    } else {
        // Заглушка для отсутствующего изображения
        header("Content-Type: image/svg+xml");
        echo '<svg width="400" height="300" xmlns="http://www.w3.org/2000/svg">
                <rect width="100%" height="100%" fill="#f0f0f0"/>
                <text x="50%" y="50%" text-anchor="middle" dy=".3em" font-family="Arial" font-size="16" fill="#999">Нет изображения</text>
              </svg>';
    }
}
?>