<?php
session_start();

// Подключение к базе данных
require_once 'config.php';

// Функция для получения продуктов по категории
function getProductsByCategory($conn, $category, $search = '') {
    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $stmt = mysqli_prepare($conn, "SELECT * FROM insurance_products WHERE (category = ? OR ? = 'all') AND is_active = TRUE AND (title LIKE ? OR short_description LIKE ? OR full_description LIKE ?)");
        $search_param = "%$search%";
        mysqli_stmt_bind_param($stmt, "sssss", $category, $category, $search_param, $search_param, $search_param);
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM insurance_products WHERE category = ? AND is_active = TRUE");
        mysqli_stmt_bind_param($stmt, "s", $category);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Вспомогательная функция для названий категорий
function getCategoryName($category) {
    $names = [
        'osago' => 'ОСАГО',
        'kasko' => 'КАСКО', 
        'property' => 'Имущество',
        'health' => 'Здоровье'
    ];
    return $names[$category] ?? $category;
}

// Получаем все категории для вкладок
$categories = ['osago', 'kasko', 'property', 'health'];
$search_query = $_GET['search'] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог услуг - Страховая компания "Гелиос"</title>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <div class="logo-text">
                    <h1>ГЕЛИОС</h1>
                    <p>Страховая компания</p>
                </div>
            </div>
            <nav class="nav">
                <a href="index.php" class="nav-link">Главная</a>
                <a href="catalog.php" class="nav-link active">Каталог</a>
                <a href="o_nas.php" class="nav-link">О нас</a>
                <a href="kontacty.php" class="nav-link">Контакты</a>
            </nav>
            <div class="auth-buttons">
                <button class="btn-login" onclick="openLoginModal()">Войти</button>
                <button class="btn-register" onclick="openRegisterModal()">Регистрация</button>
            </div>
        </header>

        <main class="main">
            <h2 class="page-title">Каталог страховых услуг</h2>
            
            <!-- Поиск по каталогу -->
            <div class="search-container">
                <form method="GET" action="catalog.php" class="search-form">
                    <div class="search-input-group">
                        <input type="text" name="search" id="search" 
                               value="<?= htmlspecialchars($search_query) ?>" 
                               placeholder="Поиск страховых услуг..." 
                               class="search-input">
                        <button type="submit" class="search-button">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 19L13 13M15 8C15 11.866 11.866 15 8 15C4.13401 15 1 11.866 1 8C1 4.13401 4.13401 1 8 1C11.866 1 15 4.13401 15 8Z" stroke="white" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="tabs-container">
                <div class="tabs-header">
                    <button class="tab-btn active" data-tab="osago">ОСАГО</button>
                    <button class="tab-btn" data-tab="kasko">КАСКО</button>
                    <button class="tab-btn" data-tab="property">Имущество</button>
                    <button class="tab-btn" data-tab="health">Здоровье</button>
                </div>

                <div class="tabs-content">
                    <?php 
                    $active_tab_set = false;
                    
                    foreach ($categories as $index => $category): 
                        $products = getProductsByCategory($conn, $category, $search_query);
                        $has_products = $products && count($products) > 0;
                        
                        // Показывать вкладку только если есть продукты или идет поиск
                        if ($has_products || empty($search_query)):
                            $is_active = (!$active_tab_set && ($has_products || $index === 0));
                            if ($is_active) $active_tab_set = true;
                    ?>
                    <div class="tab-pane <?= $is_active ? 'active' : '' ?>" id="<?= $category ?>">
                        <?php if (!empty($search_query)): ?>
                            <div class="search-results-info">
                                <strong>Результаты поиска для: "<?= htmlspecialchars($search_query) ?>"</strong>
                                <?php if (!$has_products): ?>
                                    <p>В категории "<?= getCategoryName($category) ?>" ничего не найдено.</p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="services-grid">
                            <?php if ($has_products): ?>
                                <?php foreach ($products as $product):
                                    // Декодируем JSON поля
                                    $features = json_decode($product['features'] ?? '[]', true);
                                    if (!is_array($features)) {
                                        $features = [];
                                    }
                                    
                                    // Форматируем цену как одно число
                                    $formatted_price = number_format($product['price'], 0, '', ' ') . ' ₽';
                                ?>
                                <div class="service-card-tab" data-service="<?php echo htmlspecialchars($product['service_id']); ?>">
                                    <div class="service-image">
                                        <?php if (!empty($product['image_data'])): ?>
                                            <?php
                                                $image_data = $product['image_data'];
                                                $image_type = $product['image_type'] ?? 'image/jpeg';
                                                $base64_image = base64_encode($image_data);
                                            ?>
                                            <img src="data:<?= $image_type ?>;base64,<?= $base64_image ?>" 
                                                alt="<?= htmlspecialchars($product['title']) ?>">
                                        <?php else: ?>
                                            <div class="no-image">
                                                Нет изображения
                                            </div>
                                        <?php endif; ?>
                                        <div class="service-overlay">
                                            <p><?= htmlspecialchars($product['short_description']) ?></p>
                                        </div>
                                    </div>
                                    <h3><?= htmlspecialchars($product['title']) ?></h3>
                                    <p class="service-short-description"><?= htmlspecialchars($product['short_description']) ?></p>
                                    <?php if (!empty($features)): ?>
                                    <ul>
                                        <?php foreach (array_slice($features, 0, 3) as $feature): ?>
                                        <li><?= htmlspecialchars($feature) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php endif; ?>
                                    <div class="price"><?= $formatted_price ?></div>
                                    <div class="service-actions">
                                        <button class="btn-details" onclick="openServiceModal('<?= htmlspecialchars($product['service_id']) ?>')">Подробнее</button>
                                        <!-- ИСПРАВЛЕННАЯ КНОПКА - убраны лишние параметры -->
                                        <button class="btn-buy" data-service-id="<?= htmlspecialchars($product['service_id']) ?>">
                                            В корзину
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="no-products">
                                    <p>В этой категории пока нет услуг.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; endforeach; ?>
                    
                    <?php if (!empty($search_query) && !$active_tab_set): ?>
                        <div class="no-results">
                            <h3>Ничего не найдено</h3>
                            <p>Попробуйте изменить поисковый запрос</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>

        <footer class="footer">
    <div class="footer-content">
        <p>&copy; 1991 Страховая компания "Гелиос". Все права защищены.</p>
        <p>ООО "БИП.РУ" ОГРН 1227700720576</p>
        <div class="footer-links">
            <a class="footer-link" onclick="openPrivacyModal()">Политика конфиденциальности</a>
            <!-- Можно добавить другие ссылки -->
        </div>
    </div>
</footer>
    </div>

    <!-- Модальное окно детальной информации об услуге -->
    <div id="serviceModal" class="modal">
        <div class="modal-content service-modal-content">
            <span class="close" onclick="closeServiceModal()">&times;</span>
            <div id="serviceModalContent">
                <!-- Контент будет заполняться динамически -->
            </div>
        </div>
    </div>

    <!-- Остальные модальные окна (логин и регистрация) -->
    <!-- Вход -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeLoginModal()">&times;</span>
            <h3>Вход в личный кабинет</h3>
            <form class="auth-form" action="login_handler.php" method="POST">
                <div class="form-group">
                    <label for="login">Email или логин:</label>
                    <input type="text" id="login" name="login" >
                </div>
                <div class="form-group">
                    <label for="password">Пароль:</label>
                    <input type="password" id="password" name="password" >
                </div>
                <button type="submit" class="btn-primary">Войти</button>
                <div class="auth-links">
                    <a href="#" class="forgot-password">Забыли пароль?</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Регистрация -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeRegisterModal()">&times;</span>
            <h3>Регистрация</h3>
            <form class="auth-form" action="register_handler.php" method="POST">
                <div class="form-group">
                    <label for="reg-fio">ФИО:</label>
                    <input type="text" id="reg-fio" name="fio">
                </div>
                <div class="form-group">
                    <label for="reg-login">Логин:</label>
                    <input type="text" id="reg-login" name="login">
                </div>
                <div class="form-group">
                    <label for="reg-phone">Телефон:</label>
                    <input type="tel" id="reg-phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="reg-email">Email:</label>
                    <input type="email" id="reg-email" name="email">
                </div>
                <div class="form-group">
                    <label for="reg-password">Пароль:</label>
                    <input type="password" id="reg-password" name="password">
                </div>
                <div class="form-group">
                    <label for="reg-password-confirm">Подтвердите пароль:</label>
                    <input type="password" id="reg-password-confirm" name="password-confirm">
                </div>
                <div class="form-group checkbox">
                    <input type="checkbox" id="agree-terms" required>
                    <label for="agree-terms">Я согласен с условиями обработки данных</label>
                </div>
                <button type="submit" class="btn-primary">Зарегистрироваться</button>
            </form>
        </div>
    </div>

    <!-- Плавающая кнопка корзины -->
    <div class="floating-cart">
        <button class="cart" id="cartButton">
            <svg class="cart__image" width="24" height="24" viewBox="0 0 24 24" fill="white">
                <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1.003 1.003 0 0020 4H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
            </svg>
            <div class="cart__num" id="cartCount">0</div>
        </button>
    </div>

    <!-- Модальное окно корзины -->
    <div id="cartModal" class="modal">
        <div class="modal-content cart-modal-content">
            <span class="close" onclick="closeCartModal()">&times;</span>
            <h3>Корзина</h3>
            <div id="cartItems" class="cart-items">
                <!-- Содержимое корзины будет здесь -->
            </div>
            <div id="cartTotal" class="cart-total"></div>
            <div class="cart-actions">
                <button class="btn-primary" onclick="checkout()">Оформить заказ</button>
                <button class="btn-login" onclick="closeCartModal()">Продолжить покупки</button>
            </div>
        </div>
    </div>


    <!-- Модальное окно политики конфиденциальности -->
<div id="privacyModal" class="modal">
    <div class="modal-content privacy-modal-content">
        <span class="close" onclick="closePrivacyModal()">&times;</span>
        <h3>Политика конфиденциальности</h3>
        <div class="privacy-content">
            <!-- Содержимое будет вставлено через JavaScript -->
        </div>
        <div class="privacy-actions">
            <button class="btn-primary" onclick="downloadPrivacyPDF()">Скачать PDF</button>
            <button class="btn-login" onclick="openPrivacyInNewWindow()">Открыть в новом окне</button>
            <button class="btn-login" onclick="closePrivacyModal()">Закрыть</button>
        </div>
    </div>
</div>


    <script src="script.js"></script>
    <script>
        // Инициализация после загрузки DOM
        document.addEventListener('DOMContentLoaded', function() {
            // Обработчик для вкладок
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');
            
            tabBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    tabBtns.forEach(b => b.classList.remove('active'));
                    tabPanes.forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    const tabId = this.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });

            // Обработчик для кнопок "В корзину" - ИСПРАВЛЕННАЯ ВЕРСИЯ
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-buy')) {
                    e.preventDefault();
                    const serviceCard = e.target.closest('.service-card-tab');
                    if (serviceCard) {
                        const serviceId = serviceCard.getAttribute('data-service');
                        const title = serviceCard.querySelector('h3').textContent;
                        const priceText = serviceCard.querySelector('.price').textContent;
                        const price = parseFloat(priceText.replace(/[^\d]/g, ''));
                        console.log('Adding to cart via click:', serviceId, title, price);
                        addToCart(serviceId, title, price);
                    }
                }
            });
        });

        // Функция для открытия модального окна с информацией об услуге
        function openServiceModal(serviceId) {
            // Отправляем AJAX запрос для получения данных об услуге
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'get_service_details.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                if (this.status === 200) {
                    document.getElementById('serviceModalContent').innerHTML = this.responseText;
                    document.getElementById('serviceModal').style.display = 'block';
                    document.body.style.overflow = 'hidden';
                }
            };
            
            xhr.send('service_id=' + encodeURIComponent(serviceId));
        }

        function closeServiceModal() {
            document.getElementById('serviceModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    </script>
</body>
</html>