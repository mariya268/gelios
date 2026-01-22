// Функции для работы с модальными окнами
function openLoginModal() {
    document.getElementById('loginModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function openRegisterModal() {
    document.getElementById('registerModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeRegisterModal() {
    document.getElementById('registerModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function openCartModal() {
    console.log('Opening cart modal');
    document.getElementById('cartModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
    loadCart();
}

function closeCartModal() {
    document.getElementById('cartModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function closeServiceModal() {
    document.getElementById('serviceModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Функции для политики конфиденциальности
function openPrivacyModal() {
    document.getElementById('privacyModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
    
    // Заполняем содержимое политики
    const privacyContent = document.querySelector('.privacy-content');
    if (privacyContent) {
        privacyContent.innerHTML = getPrivacyPolicyContent();
    }
}

function closePrivacyModal() {
    document.getElementById('privacyModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function downloadPrivacyPDF() {
    // Создаем временную ссылку для скачивания
    const link = document.createElement('a');
    link.href = 'privacy_policy.pdf'; // Путь к PDF файлу
    link.download = 'Политика_конфиденциальности_Гелиос.pdf';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function openPrivacyInNewWindow() {
    const newWindow = window.open('', 'Политика конфиденциальности', 'width=800,height=600,scrollbars=yes,resizable=yes');
    
    const privacyContent = `
        <!DOCTYPE html>
        <html lang="ru">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Политика конфиденциальности - Страховая компания "Гелиос"</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    line-height: 1.6; 
                    margin: 2rem; 
                    color: #333;
                    max-width: 800px;
                }
                h1 { 
                    color: #2c3e50; 
                    border-bottom: 2px solid #3498db; 
                    padding-bottom: 0.5rem; 
                    text-align: center;
                    font-size: 1.5rem;
                }
                h3 { 
                    color: #34495e; 
                    margin-top: 1.5rem; 
                    border-left: 4px solid #3498db;
                    padding-left: 1rem;
                    font-size: 1.2rem;
                }
                .actions { 
                    text-align: center; 
                    margin: 2rem 0; 
                    padding: 1rem;
                    border-top: 1px solid #ddd;
                }
                .download-btn { 
                    background: #3498db; 
                    color: white; 
                    padding: 10px 20px; 
                    border: none; 
                    border-radius: 4px; 
                    cursor: pointer; 
                    margin: 0 10px;
                    font-size: 14px;
                }
                .print-btn { 
                    background: #27ae60; 
                    color: white; 
                    padding: 10px 20px; 
                    border: none; 
                    border-radius: 4px; 
                    cursor: pointer; 
                    margin: 0 10px;
                    font-size: 14px;
                }
                .content {
                    text-align: justify;
                }
                ul {
                    margin: 1rem 0;
                    padding-left: 2rem;
                }
                li {
                    margin-bottom: 0.5rem;
                }
                @media print {
                    .actions { display: none; }
                    body { margin: 1cm; }
                }
            </style>
        </head>
        <body>
            <h1>Политика конфиденциальности</h1>
            <div class="content">
                ${getPrivacyPolicyContent()}
            </div>
            <div class="actions">
                <button class="download-btn" onclick="window.close()">Закрыть окно</button>
                <button class="print-btn" onclick="window.print()">Распечатать</button>
            </div>
        </body>
        </html>
    `;
    
    newWindow.document.write(privacyContent);
    newWindow.document.close();
}

// Функция возвращает содержимое политики конфиденциальности
function getPrivacyPolicyContent() {
    return `
        <h3>1. Общие положения</h3>
        <p>Настоящая Политика конфиденциальности персональных данных (далее – Политика конфиденциальности) действует в отношении всей информации, которую Страховая компания "Гелиос", ООО "БИП.РУ" ОГРН 1227700720576 (далее – Компания) может получить о Пользователе во время использования сайта, программ и продуктов Компании.</p>

        <h3>2. Персональные данные Пользователей, которые получает и обрабатывает Компания</h3>
        <p>2.1. В рамках настоящей Политики под «персональными данными Пользователя» понимаются:</p>
        <ul>
            <li>Персональные данные, которые Пользователь предоставляет о себе самостоятельно при регистрации (создании учётной записи) или в процессе использования Сайта, включая фамилию, имя, отчество, контактный телефон, адрес электронной почты;</li>
            <li>Данные, которые автоматически передаются Компании в процессе использования Сайта с помощью установленного на устройстве Пользователя программного обеспечения, включая IP-адрес, информацию из cookie, информацию о браузере Пользователя;</li>
            <li>Иная информация, необходимая для оказания страховых услуг в соответствии с законодательством РФ.</li>
        </ul>

        <h3>3. Цели сбора и обработки персональных данных Пользователей</h3>
        <p>3.1. Компания собирает и хранит только те персональные данные, которые необходимы для предоставления услуг:</p>
        <ul>
            <li>Идентификация Пользователя для предоставления страховых услуг;</li>
            <li>Заключение и исполнение договоров страхования;</li>
            <li>Связь с Пользователем для информирования о статусе заявок и услуг;</li>
            <li>Предоставление клиентской поддержки;</li>
            <li>Обработка запросов и заявок от Пользователя;</li>
            <li>Улучшение качества предоставляемых услуг;</li>
            <li>Информирование о новых услугах и акциях (только с согласия Пользователя).</li>
        </ul>

        <h3>4. Условия обработки персональных данных Пользователя</h3>
        <p>4.1. Обработка персональных данных Пользователя осуществляется с соблюдением принципов и правил, установленных Федеральным законом от 27.07.2006 № 152-ФЗ "О персональных данных".</p>
        <p>4.2. Обработка персональных данных осуществляется с согласия субъекта персональных данных на обработку его персональных данных.</p>
        <p>4.3. Компания принимает необходимые организационные и технические меры для защиты персональных данных Пользователя от неправомерного или случайного доступа, уничтожения, изменения, блокирования, копирования, распространения, а также от иных неправомерных действий третьих лиц.</p>

        <h3>5. Передача персональных данных</h3>
        <p>5.1. Компания не передает персональные данные Пользователей третьим лицам, за исключением случаев:</p>
        <ul>
            <li>Получения явного согласия Пользователя на передачу данных;</li>
            <li>Передачи в рамках требований законодательства Российской Федерации по запросу уполномоченных государственных органов;</li>
            <li>Передачи партнерам Компании для выполнения обязательств перед Пользователем (страховые выплаты, экспертиза и т.д.);</li>
            <li>В иных случаях, прямо предусмотренных законодательством РФ.</li>
        </ul>

        <h3>6. Изменение Пользователем персональных данных</h3>
        <p>6.1. Пользователь может в любой момент изменить (обновить, дополнить) предоставленные им персональные данные, обратившись в Компанию по контактным данным, указанным на Сайте.</p>
        <p>6.2. Пользователь может в любой момент отозвать согласие на обработку персональных данных, направив соответствующий запрос в Компанию.</p>

        <h3>7. Защита персональных данных</h3>
        <p>7.1. Компания принимает необходимые и достаточные организационные и технические меры для защиты персональных данных Пользователя от неправомерного или случайного доступа, уничтожения, изменения, блокирования, копирования, распространения, а также от иных неправомерных действий с ними третьих лиц.</p>
        <p>7.2. Защита персональных данных осуществляется с использованием современных технологий шифрования, систем контроля доступа и других средств защиты информации.</p>

        <h3>8. Cookies и отслеживание данных</h3>
        <p>8.1. Сайт Компании использует технологию cookies для сбора технической информации о Пользователе и улучшения качества предоставляемых услуг.</p>
        <p>8.2. Пользователь может отключить использование cookies в настройках своего браузера.</p>

        <h3>9. Изменение Политики конфиденциальности</h3>
        <p>9.1. Компания имеет право вносить изменения в настоящую Политику конфиденциальности. При внесении изменений в актуальной редакции указывается дата последнего обновления.</p>
        <p>9.2. Новая редакция Политики вступает в силу с момента ее размещения на Сайте, если иное не предусмотрено новой редакцией Политики.</p>

        <h3>10. Контактная информация</h3>
        <p>10.1. Все предложения или вопросы по настоящей Политике конфиденциальности следует сообщать:</p>
        <ul>
            <li>По email: privacy@gelios.ru</li>
            <li>По телефону: +7 (495) 555-85-67</li>
            <li>По адресу: 105066, г. Москва, вн.тер.г. муниципальный округ Басманный, улица Нижняя Красносельская, д. 35, стр. 9, помещ. 2/7</li>
        </ul>

        <p><strong>Дата последнего обновления:</strong> 15.12.2024</p>
        <p><strong>Реквизиты оператора:</strong> ООО "БИП.РУ" ОГРН 1227700720576</p>
    `;
}

// Закрытие модального окна при нажатии ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLoginModal();
        closeRegisterModal();
        closeCartModal();
        closeServiceModal();
        closePrivacyModal();
    }
});

// Закрытие модальных окон при клике вне их
window.addEventListener('click', function(event) {
    const modals = ['loginModal', 'registerModal', 'cartModal', 'serviceModal', 'privacyModal'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal && event.target === modal) {
            if (modalId === 'loginModal') closeLoginModal();
            if (modalId === 'registerModal') closeRegisterModal();
            if (modalId === 'cartModal') closeCartModal();
            if (modalId === 'serviceModal') closeServiceModal();
            if (modalId === 'privacyModal') closePrivacyModal();
        }
    });
});

// Глобальная переменная для отслеживания состояния добавления в корзину
let cartOperationInProgress = false;

// Основная инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    
    // Обработка вкладок для каталога
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    if (tabBtns.length > 0) {
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => b.classList.remove('active'));
                tabPanes.forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
    }

    // Инициализация корзины
    initializeCart();
    
    // Инициализация обработчиков для политики конфиденциальности
    initializePrivacyHandlers();
    
    // Валидация формы отзыва
    const reviewForm = document.querySelector('.review-form');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            const rating = document.querySelector('input[name="rating"]:checked');
            if (!rating) {
                e.preventDefault();
                alert('Пожалуйста, выберите оценку звездами!');
                return false;
            }
        });
    }
});

// Инициализация обработчиков для политики конфиденциальности
function initializePrivacyHandlers() {
    // Обработчик для ссылки в футере
    const privacyLinks = document.querySelectorAll('.footer-link');
    privacyLinks.forEach(link => {
        link.addEventListener('click', openPrivacyModal);
    });
    
    // Обработчик для галочки в форме регистрации
    const agreeTerms = document.getElementById('agree-terms');
    if (agreeTerms) {
        agreeTerms.addEventListener('click', function() {
            if (this.checked) {
                openPrivacyModal();
            }
        });
    }
    
    // Обработчик для текстовой ссылки "условиями обработки данных"
    const privacyTextLinks = document.querySelectorAll('.privacy-link');
    privacyTextLinks.forEach(link => {
        link.addEventListener('click', openPrivacyModal);
    });
}

// Инициализация корзины
function initializeCart() {
    console.log('Initializing cart...');
    
    // Загружаем начальное состояние корзины
    updateCartCount();
    
    // Обработчик для кнопки корзины
    const cartButton = document.querySelector('.cart');
    if (cartButton) {
        console.log('Cart button found');
        // Удаляем старые обработчики и добавляем новый
        cartButton.replaceWith(cartButton.cloneNode(true));
        document.querySelector('.cart').addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Cart button clicked');
            openCartModal();
        });
    } else {
        console.error('Cart button not found!');
    }
    
    // Обработчики для кнопок "В корзину"
    initializeBuyButtons();
}

// Инициализация кнопок "В корзину"
function initializeBuyButtons() {
    // Удаляем все старые обработчики
    const buyButtons = document.querySelectorAll('.btn-buy');
    buyButtons.forEach(btn => {
        btn.replaceWith(btn.cloneNode(true));
    });
    
    // Добавляем новые обработчики
    document.addEventListener('click', function(e) {
        const buyButton = e.target.closest('.btn-buy');
        if (buyButton && !buyButton.disabled && !cartOperationInProgress) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            const serviceCard = buyButton.closest('.service-card-tab');
            if (serviceCard) {
                const serviceId = serviceCard.getAttribute('data-service');
                const title = serviceCard.querySelector('h3').textContent;
                const priceText = serviceCard.querySelector('.price').textContent;
                const price = parseFloat(priceText.replace(/[^\d]/g, ''));
                
                console.log('Adding to cart:', serviceId, title, price);
                addToCartSingle(serviceId, title, price, buyButton);
            }
        }
    }, true); // Используем capture phase для приоритета
}

// Добавление товара в корзину
function addToCartSingle(serviceId, title, price, button) {
    if (cartOperationInProgress) {
        console.log('Cart operation already in progress, skipping...');
        return;
    }
    
    cartOperationInProgress = true;
    
    // Блокируем кнопку
    const originalText = button.innerHTML;
    button.innerHTML = '...';
    button.disabled = true;
    button.style.opacity = '0.6';
    button.style.cursor = 'not-allowed';
    
    console.log('Starting cart operation for:', serviceId);
    showNotification(`Добавляем "${title}" в корзину...`, 'success');
    
    // Проверяем авторизацию
    fetch('cart.php?get_cart=1')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Auth check:', data.is_logged_in);
            
            if (!data.is_logged_in) {
                showNotification('Для добавления товаров в корзину необходимо авторизоваться', 'error');
                closeCartModal();
                openLoginModal();
                throw new Error('User not logged in');
            }
            
            // Добавляем товар
            const formData = new FormData();
            formData.append('add_to_cart', '1');
            formData.append('service_id', serviceId);
            formData.append('quantity', '1');
            
            return fetch('cart.php', {
                method: 'POST',
                body: formData
            });
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Add to cart response:', data);
            
            if (data.success) {
                updateCartCount();
                showNotification(`"${title}" добавлен в корзину!`, 'success');
                
                if (document.getElementById('cartModal').style.display === 'block') {
                    loadCart();
                }
            } else {
                showNotification(data.error || 'Ошибка при добавлении в корзину', 'error');
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            if (error.message !== 'User not logged in') {
                showNotification('Ошибка при добавлении в корзину', 'error');
            }
        })
        .finally(() => {
            // Восстанавливаем кнопку через 2 секунды
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
                button.style.opacity = '1';
                button.style.cursor = 'pointer';
                cartOperationInProgress = false;
                console.log('Cart operation completed');
            }, 2000);
        });
}

// Функция для обновления счетчика корзины
function updateCartCount() {
    fetch('cart.php?get_cart=1')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            const cartCount = document.getElementById('cartCount');
            if (cartCount) {
                cartCount.textContent = data.cart_count || 0;
                console.log('Cart count updated to:', data.cart_count);
            }
        })
        .catch(error => {
            console.error('Error updating cart count:', error);
        });
}

// Обновление отображения корзины
function updateCartDisplay(data) {
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const cartActions = document.querySelector('.cart-actions');
    
    if (!cartItems || !cartTotal || !cartActions) {
        console.error('Cart elements not found');
        return;
    }
    
    console.log('Cart data for display:', data);
    
    // Проверяем, есть ли товары в корзине
    const hasItems = data.cart_items && Object.keys(data.cart_items).length > 0;
    
    if (hasItems) {
        let itemsHTML = '';
        let total = 0;
        
        Object.entries(data.cart_items).forEach(([serviceId, item]) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            
            // Используем изображение через image.php
            let imageHTML = '<div class="cart-no-image">Нет изображения</div>';
            if (item.has_image) {
                imageHTML = `<img src="image.php?service_id=${serviceId}" alt="${item.title}" class="cart-item-image">`;
            }
            
            itemsHTML += `
                <div class="cart-item" data-service-id="${serviceId}">
                    ${imageHTML}
                    <div class="cart-item-details">
                        <div class="cart-item-title">${item.title}</div>
                        <div class="cart-item-price">${formatPrice(item.price)}</div>
                    </div>
                    <div class="cart-item-controls">
                        <button class="quantity-btn" onclick="updateQuantity('${serviceId}', ${item.quantity - 1})">-</button>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" 
                               onchange="updateQuantity('${serviceId}', this.value)">
                        <button class="quantity-btn" onclick="updateQuantity('${serviceId}', ${item.quantity + 1})">+</button>
                        <button class="remove-btn" onclick="removeFromCart('${serviceId}')">🗑️</button>
                    </div>
                </div>
            `;
        });
        
        cartItems.innerHTML = itemsHTML;
        cartTotal.innerHTML = `Итого: ${formatPrice(total)}`;
        
        // Показываем кнопки оформления заказа только для авторизованных пользователей
        if (data.is_logged_in) {
            cartActions.innerHTML = `
                <button class="btn-primary" onclick="checkout()">Оформить заказ</button>
                <button class="btn-login" onclick="closeCartModal()">Продолжить покупки</button>
            `;
        } else {
            cartActions.innerHTML = `
                <button class="btn-primary" onclick="openLoginModal(); closeCartModal();">Войти для оформления</button>
                <button class="btn-login" onclick="closeCartModal()">Продолжить покупки</button>
            `;
        }
    } else {
        // Корзина пуста
        cartItems.innerHTML = '<div class="empty-cart-message">Корзина пуста</div>';
        cartTotal.innerHTML = '';
        
        cartActions.innerHTML = `
            <button class="btn-login" onclick="closeCartModal()">Продолжить покупки</button>
        `;
    }
}

// Обновление количества товара
function updateQuantity(serviceId, newQuantity) {
    newQuantity = parseInt(newQuantity);
    if (newQuantity < 1) newQuantity = 1;
    
    const formData = new FormData();
    formData.append('update_cart', '1');
    formData.append('service_id', serviceId);
    formData.append('quantity', newQuantity);
    
    fetch('cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCart();
            updateCartCount();
        }
    })
    .catch(error => {
        console.error('Error updating quantity:', error);
        showNotification('Ошибка обновления количества', 'error');
    });
}

// Удаление товара из корзины
function removeFromCart(serviceId) {
    const formData = new FormData();
    formData.append('remove_from_cart', '1');
    formData.append('service_id', serviceId);
    
    fetch('cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCart();
            updateCartCount();
            showNotification('Товар удален из корзины', 'success');
        }
    })
    .catch(error => {
        console.error('Error removing from cart:', error);
        showNotification('Ошибка удаления товара', 'error');
    });
}

// Загрузка содержимого корзины
function loadCart() {
    console.log('Loading cart content...');
    fetch('cart.php?get_cart=1')
        .then(response => {
            console.log('Cart response status:', response.status);
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Cart data received:', data);
            updateCartDisplay(data);
        })
        .catch(error => {
            console.error('Error loading cart:', error);
            showNotification('Ошибка загрузки корзины', 'error');
        });
}

// Форматирование цены
function formatPrice(price) {
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        minimumFractionDigits: 0
    }).format(price);
}

// Показ уведомлений
function showNotification(message, type) {
    // Удаляем существующие уведомления
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        ${message}
        <button class="notification-close" onclick="this.parentElement.remove()">×</button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 3000);
}

// Оформление заказа
function checkout() {
    const cartCount = document.getElementById('cartCount');
    if (!cartCount || cartCount.textContent === '0') {
        showNotification('Корзина пуста', 'error');
        return;
    }
    
    alert('Заказ оформлен! Наш менеджер свяжется с вами для уточнения деталей.');
    closeCartModal();
}

// Функция для открытия модального окна с информацией об услуге
function openServiceModal(serviceId) {
    console.log('Opening service modal for:', serviceId);
    
    fetch('get_service_details.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'service_id=' + encodeURIComponent(serviceId)
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById('serviceModalContent').innerHTML = html;
        document.getElementById('serviceModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    })
    .catch(error => {
        console.error('Error loading service details:', error);
        showNotification('Ошибка загрузки информации об услуге', 'error');
    });
}

// Дополнительная инициализация при полной загрузке страницы
window.addEventListener('load', function() {
    console.log('Page fully loaded');
    // Переинициализируем корзину
    initializeCart();
});







/*
// Функции для работы с модальными окнами
function openLoginModal() {
    document.getElementById('loginModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function openRegisterModal() {
    document.getElementById('registerModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeRegisterModal() {
    document.getElementById('registerModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function openCartModal() {
    console.log('Opening cart modal');
    document.getElementById('cartModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
    loadCart();
}

function closeCartModal() {
    document.getElementById('cartModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function closeServiceModal() {
    document.getElementById('serviceModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Закрытие модального окна при нажатии ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLoginModal();
        closeRegisterModal();
        closeCartModal();
        closeServiceModal();
    }
});

// Закрытие модальных окон при клике вне их
window.addEventListener('click', function(event) {
    const modals = ['loginModal', 'registerModal', 'cartModal', 'serviceModal'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal && event.target === modal) {
            if (modalId === 'loginModal') closeLoginModal();
            if (modalId === 'registerModal') closeRegisterModal();
            if (modalId === 'cartModal') closeCartModal();
            if (modalId === 'serviceModal') closeServiceModal();
        }
    });
});

// Глобальная переменная для отслеживания состояния добавления в корзину
let cartOperationInProgress = false;

// Основная инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    
    // Обработка вкладок для каталога
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    if (tabBtns.length > 0) {
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => b.classList.remove('active'));
                tabPanes.forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
    }

    // Инициализация корзины
    initializeCart();
    
    // Валидация формы отзыва
    const reviewForm = document.querySelector('.review-form');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            const rating = document.querySelector('input[name="rating"]:checked');
            if (!rating) {
                e.preventDefault();
                alert('Пожалуйста, выберите оценку звездами!');
                return false;
            }
        });
    }
});

// Инициализация корзины - ПЕРЕПИСАННАЯ ВЕРСИЯ
function initializeCart() {
    console.log('Initializing cart...');
    
    // Загружаем начальное состояние корзины
    updateCartCount();
    
    // Обработчик для кнопки корзины
    const cartButton = document.querySelector('.cart');
    if (cartButton) {
        console.log('Cart button found');
        // Удаляем старые обработчики и добавляем новый
        cartButton.replaceWith(cartButton.cloneNode(true));
        document.querySelector('.cart').addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Cart button clicked');
            openCartModal();
        });
    } else {
        console.error('Cart button not found!');
    }
    
    // Обработчики для кнопок "В корзину" - ПЕРЕПИСАННАЯ ВЕРСИЯ
    initializeBuyButtons();
}

// Инициализация кнопок "В корзину" - НОВАЯ ФУНКЦИЯ
function initializeBuyButtons() {
    // Удаляем все старые обработчики
    const buyButtons = document.querySelectorAll('.btn-buy');
    buyButtons.forEach(btn => {
        btn.replaceWith(btn.cloneNode(true));
    });
    
    // Добавляем новые обработчики
    document.addEventListener('click', function(e) {
        const buyButton = e.target.closest('.btn-buy');
        if (buyButton && !buyButton.disabled && !cartOperationInProgress) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            const serviceCard = buyButton.closest('.service-card-tab');
            if (serviceCard) {
                const serviceId = serviceCard.getAttribute('data-service');
                const title = serviceCard.querySelector('h3').textContent;
                const priceText = serviceCard.querySelector('.price').textContent;
                const price = parseFloat(priceText.replace(/[^\d]/g, ''));
                
                console.log('Adding to cart:', serviceId, title, price);
                addToCartSingle(serviceId, title, price, buyButton);
            }
        }
    }, true); // Используем capture phase для приоритета
}

// Добавление товара в корзину - ПЕРЕПИСАННАЯ ВЕРСИЯ
function addToCartSingle(serviceId, title, price, button) {
    if (cartOperationInProgress) {
        console.log('Cart operation already in progress, skipping...');
        return;
    }
    
    cartOperationInProgress = true;
    
    // Блокируем кнопку
    const originalText = button.innerHTML;
    button.innerHTML = '...';
    button.disabled = true;
    button.style.opacity = '0.6';
    button.style.cursor = 'not-allowed';
    
    console.log('Starting cart operation for:', serviceId);
    showNotification(`Добавляем "${title}" в корзину...`, 'success');
    
    // Проверяем авторизацию
    fetch('cart.php?get_cart=1')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Auth check:', data.is_logged_in);
            
            if (!data.is_logged_in) {
                showNotification('Для добавления товаров в корзину необходимо авторизоваться', 'error');
                closeCartModal();
                openLoginModal();
                throw new Error('User not logged in');
            }
            
            // Добавляем товар
            const formData = new FormData();
            formData.append('add_to_cart', '1');
            formData.append('service_id', serviceId);
            formData.append('quantity', '1');
            
            return fetch('cart.php', {
                method: 'POST',
                body: formData
            });
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Add to cart response:', data);
            
            if (data.success) {
                updateCartCount();
                showNotification(`"${title}" добавлен в корзину!`, 'success');
                
                if (document.getElementById('cartModal').style.display === 'block') {
                    loadCart();
                }
            } else {
                showNotification(data.error || 'Ошибка при добавлении в корзину', 'error');
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            if (error.message !== 'User not logged in') {
                showNotification('Ошибка при добавлении в корзину', 'error');
            }
        })
        .finally(() => {
            // Восстанавливаем кнопку через 2 секунды
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
                button.style.opacity = '1';
                button.style.cursor = 'pointer';
                cartOperationInProgress = false;
                console.log('Cart operation completed');
            }, 2000);
        });
}

// Функция для обновления счетчика корзины
function updateCartCount() {
    fetch('cart.php?get_cart=1')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            const cartCount = document.getElementById('cartCount');
            if (cartCount) {
                cartCount.textContent = data.cart_count || 0;
                console.log('Cart count updated to:', data.cart_count);
            }
        })
        .catch(error => {
            console.error('Error updating cart count:', error);
        });
}

// Обновление отображения корзины
function updateCartDisplay(data) {
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const cartActions = document.querySelector('.cart-actions');
    
    if (!cartItems || !cartTotal || !cartActions) {
        console.error('Cart elements not found');
        return;
    }
    
    console.log('Cart data for display:', data);
    
    // Проверяем, есть ли товары в корзине
    const hasItems = data.cart_items && Object.keys(data.cart_items).length > 0;
    
    if (hasItems) {
        let itemsHTML = '';
        let total = 0;
        
        Object.entries(data.cart_items).forEach(([serviceId, item]) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            
            // Используем изображение через image.php
            let imageHTML = '<div class="cart-no-image">Нет изображения</div>';
            if (item.has_image) {
                imageHTML = `<img src="image.php?service_id=${serviceId}" alt="${item.title}" class="cart-item-image">`;
            }
            
            itemsHTML += `
                <div class="cart-item" data-service-id="${serviceId}">
                    ${imageHTML}
                    <div class="cart-item-details">
                        <div class="cart-item-title">${item.title}</div>
                        <div class="cart-item-price">${formatPrice(item.price)}</div>
                    </div>
                    <div class="cart-item-controls">
                        <button class="quantity-btn" onclick="updateQuantity('${serviceId}', ${item.quantity - 1})">-</button>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" 
                               onchange="updateQuantity('${serviceId}', this.value)">
                        <button class="quantity-btn" onclick="updateQuantity('${serviceId}', ${item.quantity + 1})">+</button>
                        <button class="remove-btn" onclick="removeFromCart('${serviceId}')">🗑️</button>
                    </div>
                </div>
            `;
        });
        
        cartItems.innerHTML = itemsHTML;
        cartTotal.innerHTML = `Итого: ${formatPrice(total)}`;
        
        // Показываем кнопки оформления заказа только для авторизованных пользователей
        if (data.is_logged_in) {
            cartActions.innerHTML = `
                <button class="btn-primary" onclick="checkout()">Оформить заказ</button>
                <button class="btn-login" onclick="closeCartModal()">Продолжить покупки</button>
            `;
        } else {
            cartActions.innerHTML = `
                <button class="btn-primary" onclick="openLoginModal(); closeCartModal();">Войти для оформления</button>
                <button class="btn-login" onclick="closeCartModal()">Продолжить покупки</button>
            `;
        }
    } else {
        // Корзина пуста
        cartItems.innerHTML = '<div class="empty-cart-message">Корзина пуста</div>';
        cartTotal.innerHTML = '';
        
        cartActions.innerHTML = `
            <button class="btn-login" onclick="closeCartModal()">Продолжить покупки</button>
        `;
    }
}

// Обновление количества товара
function updateQuantity(serviceId, newQuantity) {
    newQuantity = parseInt(newQuantity);
    if (newQuantity < 1) newQuantity = 1;
    
    const formData = new FormData();
    formData.append('update_cart', '1');
    formData.append('service_id', serviceId);
    formData.append('quantity', newQuantity);
    
    fetch('cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCart();
            updateCartCount();
        }
    })
    .catch(error => {
        console.error('Error updating quantity:', error);
        showNotification('Ошибка обновления количества', 'error');
    });
}

// Удаление товара из корзины
function removeFromCart(serviceId) {
    const formData = new FormData();
    formData.append('remove_from_cart', '1');
    formData.append('service_id', serviceId);
    
    fetch('cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCart();
            updateCartCount();
            showNotification('Товар удален из корзины', 'success');
        }
    })
    .catch(error => {
        console.error('Error removing from cart:', error);
        showNotification('Ошибка удаления товара', 'error');
    });
}

// Загрузка содержимого корзины
function loadCart() {
    console.log('Loading cart content...');
    fetch('cart.php?get_cart=1')
        .then(response => {
            console.log('Cart response status:', response.status);
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Cart data received:', data);
            updateCartDisplay(data);
        })
        .catch(error => {
            console.error('Error loading cart:', error);
            showNotification('Ошибка загрузки корзины', 'error');
        });
}

// Форматирование цены
function formatPrice(price) {
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        minimumFractionDigits: 0
    }).format(price);
}

// Показ уведомлений
function showNotification(message, type) {
    // Удаляем существующие уведомления
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        ${message}
        <button class="notification-close" onclick="this.parentElement.remove()">×</button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 3000);
}

// Оформление заказа
function checkout() {
    const cartCount = document.getElementById('cartCount');
    if (!cartCount || cartCount.textContent === '0') {
        showNotification('Корзина пуста', 'error');
        return;
    }
    
    alert('Заказ оформлен! Наш менеджер свяжется с вами для уточнения деталей.');
    closeCartModal();
}

// Функция для открытия модального окна с информацией об услуге
function openServiceModal(serviceId) {
    console.log('Opening service modal for:', serviceId);
    
    fetch('get_service_details.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'service_id=' + encodeURIComponent(serviceId)
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById('serviceModalContent').innerHTML = html;
        document.getElementById('serviceModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    })
    .catch(error => {
        console.error('Error loading service details:', error);
        showNotification('Ошибка загрузки информации об услуге', 'error');
    });
}

// Дополнительная инициализация при полной загрузке страницы
window.addEventListener('load', function() {
    console.log('Page fully loaded');
    // Переинициализируем корзину
    initializeCart();
});*/