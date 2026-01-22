<?php
session_start();
require_once 'config.php';

if (isset($_POST['service_id'])) {
    $service_id = $_POST['service_id'];
    
    $stmt = mysqli_prepare($conn, "SELECT * FROM insurance_products WHERE service_id = ? AND is_active = TRUE");
    mysqli_stmt_bind_param($stmt, "s", $service_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $service = mysqli_fetch_assoc($result);
    
    if ($service) {
        // Декодируем JSON поля
        $coverage = json_decode($service['coverage'] ?? '[]', true);
        $benefits = json_decode($service['benefits'] ?? '[]', true);
        $features = json_decode($service['features'] ?? '[]', true);
        
        if (!is_array($coverage)) $coverage = [];
        if (!is_array($benefits)) $benefits = [];
        if (!is_array($features)) $features = [];
        
        // Форматируем цену как одно число
        $formatted_price = number_format($service['price'], 0, '', ' ') . ' ₽';
        
        echo '
        <div class="service-modal-header">
            <h3>'.htmlspecialchars($service['title']).'</h3>
        </div>
        <div class="service-modal-body">
            <div class="service-image-large">';
            
        // Отображение изображения из BLOB
        if (!empty($service['image_data'])) {
            $image_data = $service['image_data'];
            $image_type = $service['image_type'] ?? 'image/jpeg';
            $base64_image = base64_encode($image_data);
            echo '<img src="data:'.$image_type.';base64,'.$base64_image.'" 
                     alt="'.htmlspecialchars($service['title']).'">';
        } else {
            echo '<div class="no-image-large">
                    Нет изображения
                  </div>';
        }
            
        echo '
            </div>
            
            <div class="service-short-description">
                <p>'.htmlspecialchars($service['short_description']).'</p>
            </div>
            
            <div class="service-full-description">
                <h4>Полное описание</h4>
                <p>'.htmlspecialchars($service['full_description']).'</p>
            </div>';
            
        if (!empty($features)) {
            echo '
            <div class="service-features">
                <h4>Основные характеристики:</h4>
                <ul>
                    '.implode('', array_map(function($item) { 
                        return '<li>'.htmlspecialchars($item).'</li>'; 
                    }, $features)).'
                </ul>
            </div>';
        }
            
        if (!empty($coverage)) {
            echo '
            <div class="service-coverage">
                <h4>Что покрывает страховка:</h4>
                <ul>
                    '.implode('', array_map(function($item) { 
                        return '<li>'.htmlspecialchars($item).'</li>'; 
                    }, $coverage)).'
                </ul>
            </div>';
        }
            
        if (!empty($benefits)) {
            echo '
            <div class="service-benefits">
                <h4>Преимущества:</h4>
                <ul>
                    '.implode('', array_map(function($item) { 
                        return '<li>'.htmlspecialchars($item).'</li>'; 
                    }, $benefits)).'
                </ul>
            </div>';
        }
            
        echo '
            <div class="service-final-price">
                <h4>Стоимость:</h4>
                <div class="price">'.$formatted_price.'</div>
            </div>
            
            <div class="service-modal-actions">
                <button class="btn-buy-large" 
                    onclick="addToCart(\''.htmlspecialchars($service['service_id']).'\', \''.htmlspecialchars($service['title']).'\', '.$service['price'].')">
                    Добавить в корзину
                </button>
            </div>
        </div>';
    } else {
        echo '<div class="service-not-found">
                <p>Услуга не найдена.</p>
              </div>';
    }
} else {
    echo '<div class="service-not-found">
            <p>Не указан идентификатор услуги.</p>
          </div>';
}
?>