<?php
session_start();

// Добавьте этот код для отображения ошибок
if (isset($_SESSION['error'])) {
    echo '<div class="notification notification-error">' . $_SESSION['error'] . 
         '<button class="notification-close" onclick="this.parentElement.remove()">×</button></div>';
    unset($_SESSION['error']);
}
if (isset($_SESSION['success'])) {
    echo '<div class="notification notification-success">' . $_SESSION['success'] . 
         '<button class="notification-close" onclick="this.parentElement.remove()">×</button></div>';
    unset($_SESSION['success']);
}

// Подключение к базе данных для получения данных слайдера
require_once 'config.php';

// Получаем именно слайдерные услуги по их service_id
$slider_items = [];
try {
    $stmt = mysqli_prepare($conn, "SELECT * FROM insurance_products WHERE service_id IN ('kasko_slider_1', 'kasko_slider_2', 'kasko_slider_3') AND is_active = TRUE");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $slider_items = mysqli_fetch_all($result, MYSQLI_ASSOC);
} catch (Exception $e) {
    // В случае ошибки используем заглушки
    $slider_items = [];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Страховая компания "Гелиос"</title>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <div  class="logo">
                <h1>ГЕЛИОС</h1>
                <p>Страховая компания</p>
            </div>
            
            <nav class="nav">
                <a href="index.php" class="nav-link active">Главная</a>
                <a href="catalog.php" class="nav-link">Каталог</a>
                <a href="o_nas.php" class="nav-link">О нас</a>
                <a href="kontacty.php" class="nav-link">Контакты</a>
            </nav>
            <!-- Обновить блок auth-buttons в header -->
            <div class="auth-buttons">
                <button class="btn-login" onclick="openLoginModal()">Войти</button>
                <button class="btn-register" onclick="openRegisterModal()">Регистрация</button>
            </div>
        </header>

        <main class="main">
            <section class="hero">
                <div class="hero-content">
                    <h2>Надёжная защита <br>вашего имущества</h2>
                    <p>Более 15 лет обеспечиваем спокойствие и уверенность</p>
                </div>
            </section>

            <!-- Bootstrap слайдер -->
            <?php if (!empty($slider_items)): ?>
            <section class="promo-slider-section">
                <div class="promo-slider-container">
                    <div id="promoCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <?php foreach ($slider_items as $index => $item): ?>
                                <button type="button" data-bs-target="#promoCarousel" 
                                        data-bs-slide-to="<?= $index ?>" 
                                        class="<?= $index === 0 ? 'active' : '' ?>" 
                                        aria-label="Slide <?= $index + 1 ?>"></button>
                            <?php endforeach; ?>
                        </div>
                        <div class="carousel-inner">
                            <?php foreach ($slider_items as $index => $item): ?>
                                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                    <?php if (!empty($item['image_data'])): ?>
                                        <?php
                                            $image_data = $item['image_data'];
                                            $image_type = $item['image_type'] ?? 'image/jpeg';
                                            $base64_image = base64_encode($image_data);
                                        ?>
                                        <img src="data:<?= $image_type ?>;base64,<?= $base64_image ?>" 
                                             class="d-block w-100" 
                                             alt="<?= htmlspecialchars($item['title']) ?>"
                                             style="height: 400px; object-fit: cover;">
                                    <?php else: ?>
                                        <!-- Заглушки для изображений -->
                                        <div class="d-block w-100 slider-placeholder" style="height: 400px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                                            <?= htmlspecialchars($item['title']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Стандартные кнопки Bootstrap -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </section>
            <?php endif; ?>
            
            
            <section class="services-preview">
                <br><br><h3>Наши услуги</h3>
                <div class="services-grid">
                    <div class="service-card">
                        <h4>ОСАГО</h4>
                        <p>Обязательная автогражданская ответственность</p>
                    </div>
                    <div class="service-card">
                        <h4>КАСКО</h4>
                        <p>Полная защита вашего автомобиля</p>
                    </div>
                    <div class="service-card">
                        <h4>Имущество</h4>
                        <p>Страхование недвижимости и имущества</p>
                    </div>
                </div>
            </section>

            <section class="reviews-section">
                <h3>Отзывы наших клиентов</h3>
    
                <form class="review-form" action="review_handler.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="review-name">Ваше имя:</label>
                            <input type="text" id="review-name" name="review-name" required>
                        </div>
                        <div class="form-group">
                            <label>Оценка: <span style="color: red;">*</span></label>
                                <div class="rating">
                                    <input type="radio" id="star5" name="rating" value="5" required>
                                    <label for="star5">★</label>
                                    <input type="radio" id="star4" name="rating" value="4" required>
                                    <label for="star4">★</label>
                                    <input type="radio" id="star3" name="rating" value="3" required>
                                    <label for="star3">★</label>
                                    <input type="radio" id="star2" name="rating" value="2" required>
                                    <label for="star2">★</label>
                                    <input type="radio" id="star1" name="rating" value="1" required>
                                    <label for="star1">★</label>
                                </div>
                            <small style="color: #666;">Обязательно выберите оценку</small>
                        </div>
                    </div>
        
                    <div class="form-group">
                        <label for="review-text">Текст отзыва:</label>
                        <textarea id="review-text" name="review-text" required placeholder="Поделитесь вашими впечатлениями..."></textarea>
                    </div>
        
                    <div class="checkbox">
                        <input type="checkbox" id="agree-publish" required>
                        <label for="agree-publish">Я согласен на публикацию отзыва</label>
                    </div>
        
                    <button type="submit" class="btn-primary">Отправить отзыв</button>
                </form>
    
                <div class="existing-reviews">
                    <div class="review-item">
                        <div class="review-header">
                            <span class="review-author">Анна Петрова</span>
                            <span class="review-date">15.12.2024</span>
                        </div>
                        <div class="review-rating">★★★★★</div>
                        <p>Отличный сервис! Оформила ОСАГО быстро и недорого. Сотрудники вежливые, всё объяснили.</p>
                    </div>
        
                    <div class="review-item">
                        <div class="review-header">
                            <span class="review-author">Сергей Иванов</span>
                            <span class="review-date">10.12.2024</span>
                        </div>
                        <div class="review-rating">★★★★☆</div>
                        <p>Пользуюсь услугами компании несколько лет. Никаких нареканий, выплаты производятся вовремя.</p>
                    </div>
                </div>
            </section>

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

    <!-- Остальные модальные окна остаются без изменений -->
    <!-- Модальное окно входа -->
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

    <!-- Модальное окно регистрации -->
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
</body>
</html>