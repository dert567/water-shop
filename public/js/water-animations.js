/**
 * Water Delivery - Современные анимации и интерактивность
 * Плавные переходы, анимации при прокрутке и обработка действий
 */

document.addEventListener('DOMContentLoaded', function() {
    initNavigation();
    initScrollAnimations();
    initButtonHandlers();
    initScrollShadow();
    initSmoothScroll();
});

/**
 * Инициализация навигации с плавной прокруткой
 */
function initNavigation() {
    const navLinks = document.querySelectorAll('nav a');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                // Закрытие мобильного меню если оно есть
                const mobileMenu = document.querySelector('.mobile-menu');
                if (mobileMenu) {
                    mobileMenu.classList.remove('active');
                }
                
                // Плавная прокрутка с небольшой задержкой
                setTimeout(() => {
                    targetElement.scrollIntoView({ 
                        behavior: 'smooth',
                        block: 'start' 
                    });
                }, 100);
            }
        });
    });
}

/**
 * Intersection Observer для анимации элементов при появлении
 */
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Добавляем класс visible для запуска анимации
                entry.target.classList.add('visible');
                
                // Если элемент был с классом fade-in, то больше не следим
                if (entry.target.classList.contains('fade-in')) {
                    observer.unobserve(entry.target);
                }
            }
        });
    }, observerOptions);

    // Наблюдаем за всеми элементами которые должны анимироваться
    const elementsToAnimate = document.querySelectorAll(
        '.product-item, .team-member, .advantage, .review-card, .contact-card, .about-text'
    );
    
    elementsToAnimate.forEach(el => {
        el.classList.add('fade-in');
        observer.observe(el);
    });
}

/**
 * Обработчик кнопок "Заказать"
 */
function initButtonHandlers() {
    const orderButtons = document.querySelectorAll('.btn');
    
    orderButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const buttonText = this.textContent.trim();
            
            // Если это кнопка заказа (не кнопка прокрутки)
            if (buttonText === 'Заказать' && !this.hasAttribute('onclick')) {
                e.preventDefault();
                handleOrder(this);
            }
        });
    });
}

/**
 * Обработка заказа - отправка в WhatsApp
 * @param {HTMLElement} button - Кнопка которую нажали
 */
function handleOrder(button) {
    // Ваш номер WhatsApp (замените на реальный)
    const phoneNumber = '79999999999';
    
    // Получаем информацию о товаре если она есть
    const productCard = button.closest('.product-item');
    let productName = 'товар';
    
    if (productCard) {
        const productTitle = productCard.querySelector('h3');
        if (productTitle) {
            productName = productTitle.textContent.trim();
        }
    }
    
    // Формируем сообщение
    const message = `Здравствуйте! Я хотел бы оформить заказ для "${productName}"`;
    
    // Формируем URL для WhatsApp
    const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
    
    // Открываем в новой вкладке
    window.open(whatsappUrl, '_blank');
    
    // Добавляем визуальную обратную связь
    addButtonFeedback(button);
}

/**
 * Визуальная обратная связь при клике на кнопку
 */
function addButtonFeedback(button) {
    const originalText = button.textContent;
    button.textContent = '✓ Переход в WhatsApp...';
    button.style.opacity = '0.8';
    
    setTimeout(() => {
        button.textContent = originalText;
        button.style.opacity = '1';
    }, 2000);
}

/**
 * Динамическое изменение тени навигации при скроллинге
 */
function initScrollShadow() {
    const nav = document.querySelector('nav');
    if (!nav) return;
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            nav.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.12)';
        } else {
            nav.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.08)';
        }
    });
}

/**
 * Инициализация кнопки "К началу"
 */
function initSmoothScroll() {
    // Создаем кнопку "К началу" (опционально)
    const scrollTopButton = document.createElement('button');
    scrollTopButton.id = 'scrollTop';
    scrollTopButton.innerHTML = '↑';
    scrollTopButton.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0288d1 0%, #0097a7 100%);
        color: white;
        border: none;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 998;
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(2, 136, 209, 0.3);
    `;
    
    document.body.appendChild(scrollTopButton);
    
    // Показываем/скрываем кнопку при скроллинге
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            scrollTopButton.style.opacity = '1';
            scrollTopButton.style.visibility = 'visible';
        } else {
            scrollTopButton.style.opacity = '0';
            scrollTopButton.style.visibility = 'hidden';
        }
    });
    
    // Клик на кнопку - плавная прокрутка вверх
    scrollTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Hover эффекты
    scrollTopButton.addEventListener('mouseover', function() {
        this.style.transform = 'scale(1.1)';
    });
    
    scrollTopButton.addEventListener('mouseout', function() {
        this.style.transform = 'scale(1)';
    });
}

/**
 * Добавляем поддержку для параллакса если нужно
 * (опционально)
 */
function initParallax() {
    const parallaxElements = document.querySelectorAll('[data-parallax]');
    
    if (parallaxElements.length === 0) return;
    
    window.addEventListener('scroll', function() {
        parallaxElements.forEach(element => {
            const scrollPosition = window.pageYOffset;
            const speed = element.getAttribute('data-parallax') || 0.5;
            element.style.backgroundPosition = `center ${scrollPosition * speed}px`;
        });
    });
}

/**
 * Инициализация лайка/рейтинга отзывов (опционально)
 */
function initReviewInteractions() {
    const reviewCards = document.querySelectorAll('.review-card');
    
    reviewCards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(1.02)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
        });
    });
}

/**
 * Проверка и запуск доступных функций
 */
function initAllFeatures() {
    // Основные функции
    initNavigation();
    initScrollAnimations();
    initButtonHandlers();
    initScrollShadow();
    initSmoothScroll();
    
    // Опциональные функции
    if (document.querySelectorAll('[data-parallax]').length > 0) {
        initParallax();
    }
    
    if (document.querySelectorAll('.review-card').length > 0) {
        initReviewInteractions();
    }
}

// Запуск всех функций при загрузке
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllFeatures);
} else {
    initAllFeatures();
}

// Дополнительная функция: обработка ошибок при загрузке видео
document.querySelectorAll('video').forEach(video => {
    video.addEventListener('error', function() {
        console.warn('Ошибка при загрузке видео:', this.src);
    });
});

// Дополнительно: отслеживание производительности
if ('performance' in window && 'PerformanceObserver' in window) {
    try {
        const observer = new PerformanceObserver((list) => {
            for (const entry of list.getEntries()) {
                if (entry.duration > 3000) {
                    console.warn('Медленная загрузка:', entry.name);
                }
            }
        });
        observer.observe({ entryTypes: ['measure', 'navigation'] });
    } catch (e) {
        console.log('Performance API не поддерживается');
    }
}
