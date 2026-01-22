<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - Страховая компания "Гелиос"</title>
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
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
            <h2 class="page-title">Контакты</h2>
            
            <div class="contacts-grid">
                <div class="contact-info">
                    <h3>Контактная информация</h3>
                    <div class="contact-item">
                        <strong>Адрес:</strong>
                        <p>105066, г. Москва, вн.тер.г. муниципальный округ Басманный, улица Нижняя Красносельская, д. 35, стр. 9, помещ. 2/7</p>
                    </div>
                    <div class="contact-item">
                        <strong>Телефон:</strong>
                        <p>+7 (495) 555-85-67</p>
                    </div>
                    <div class="contact-item">
                        <strong>Email:</strong>
                        <p>support@bip.ru</p>
                    </div>
                    <div class="contact-item">
                        <strong>Режим работы:</strong>
                        <p>Пн-Пт: 9:00-19:00<br>Сб-Вс: выходной</p>
                    </div>
                </div>

                <div class="map-container">
                    <h3>Мы на карте</h3>
                    <div class="map-placeholder">
                        <!-- Здесь будет Яндекс карта -->
                        <p style="font-size: 12px; color: #666;"><iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Acd62229221a56dc46a8eedf370517af81681dc1198a6e8bcb0eb000fdc3da195&amp;source=constructor" width="600" height = "350" frameborder="0"></iframe></p>
                    </div>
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

    <!-- Вход -->
<div id="loginModal" class="modal">
<div class="modal-content">
<form class="auth-form" action="login_handler.php" method="POST">
    <div class="form-group">
        <label for="login">Телефон или логин:</label>
        <input type="text" id="login" name="login" required>
    </div>
    <div class="form-group">
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" required>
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
<form class="auth-form" action="register_handler.php" method="POST">
    <div class="form-group">
        <label for="reg-fio">ФИО:</label>
        <input type="text" id="reg-fio" name="fio" required placeholder="Иванов Иван Иванович">
    </div>
    <div class="form-group">
        <label for="reg-login">Логин:</label>
        <input type="text" id="reg-login" name="login" required placeholder="Придумайте логин">
    </div>
    <div class="form-group">
        <label for="reg-phone">Телефон:</label>
        <input type="tel" id="reg-phone" name="phone" required placeholder="+7 (999) 999-99-99">
    </div>
    <div class="form-group">
        <label for="reg-email">Email:</label>
        <input type="email" id="reg-email" name="email" required placeholder="example@mail.ru">
    </div>
    <div class="form-group">
        <label for="reg-password">Пароль:</label>
        <input type="password" id="reg-password" name="password" required placeholder="Не менее 6 символов">
    </div>
    <div class="form-group">
        <label for="reg-password-confirm">Подтвердите пароль:</label>
        <input type="password" id="reg-password-confirm" name="password-confirm" required placeholder="Повторите пароль">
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

</body>
</html>