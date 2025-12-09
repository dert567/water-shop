<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Water Delivery — Доставка воды</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
  :root{
    --accent1:#0288d1;
    --accent2:#00bcd4;
    --muted:#e0f7fa;
    --bg:#f0f9ff;
    --text:#2c3e50;
    --white: #ffffff;
  }
  *{box-sizing:border-box}
  html,body{height:100%}
  body{
    margin:0;
    font-family:"Nunito Sans", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    background:var(--bg);
    color:var(--text);
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
    line-height:1.5;
  }
  a{color:inherit; text-decoration:none}
  .container{max-width:1200px;margin:0 auto;padding:0 20px}

 .nav-modern {
  width: 100%;
  position: fixed;
  top: 0;
  left: 0;
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(12px);
  z-index: 999;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.nav-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 14px 20px;
}

/* Стили для логотипа и блока с информацией */
.brand-wrapper { position: relative; display: inline-block; }

.brand {
  font-weight: 800;
  font-size: 1.5rem;
  color: var(--accent1);
  cursor: pointer;
  user-select: none;
}

.brand-popup {
  position: absolute;
  top: 120%;
  left: 50%;
  transform: translateX(-50%) scale(0.9);
  opacity: 0;
  pointer-events: none;
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(12px);
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 12px 36px rgba(0,0,0,0.25);
  transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
  min-width: 320px;
  display: flex;
  gap: 20px;
  z-index: 1000;
}

.brand-popup.active {
  opacity: 1;
  pointer-events: auto;
  transform: translateX(-50%) scale(1);
}

.brand-content h4 { margin:0 0 6px; font-size:1.1rem; color:var(--accent1); }
.brand-content p { margin:0 0 12px; font-size:0.9rem; color:#555; }
.brand-content ul { margin:0 0 12px; padding-left:20px; }
.brand-content ul li { margin-bottom:6px; font-size:0.85rem; }

.brand-actions { display:flex; gap:10px; flex-wrap:wrap; }
.btn-mini { padding:6px 12px; border-radius:8px; background:var(--accent1); color:white; font-weight:600; text-decoration:none; transition: transform 0.2s, background 0.3s; }
.btn-mini:hover { background: var(--accent2); transform:translateY(-2px); }
.btn-mini.outline { background:transparent; color:var(--accent1); border:2px solid var(--accent1); }
.btn-mini.outline:hover { background:var(--accent1); color:white; }

.brand-graphic img { width:50px; animation: float 3s ease-in-out infinite; }
@keyframes float { 0%,100% {transform:translateY(0);} 50% {transform:translateY(-6px);} }

/* Адаптив */
@media(max-width:820px){
  .brand-popup { top:100%; left:0; transform: scale(1); width:90vw; flex-direction:column; align-items:flex-start; }
  .brand-graphic { display:none; }
}


/* Центрируем меню */
.menu {
  display: flex;
  list-style: none;
  gap: 32px;
  justify-content: center;
  align-items: center;
}

.menu-item {
  position: relative;
}

.menu-item a {
  text-decoration: none;
  font-weight: 600;
  color: var(--text);
  padding: 8px 4px;
  position: relative;
  transition: color 0.3s ease;
}

/* Плавная анимация underline */
.menu-item a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 0;
  height: 3px;
  background: var(--accent1);
  border-radius: 2px;
  transition: width 0.3s ease;
}

.menu-item {
  position: relative;
}

/* Блок, который появляется при hover */
.mega-dropdown {
  position: absolute;
  top: 100%;
  left: 50%;
  transform: translateX(-50%) translateY(20px);
  display: flex;
  gap: 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 12px 28px rgba(0,0,0,0.15);
  opacity: 0;
  pointer-events: none;
  padding: 20px;
  transition: all 0.3s ease;
  min-width: 480px;
  z-index: 100;
}

.menu-item:hover .mega-dropdown {
  opacity: 1;
  pointer-events: auto;
  transform: translateX(-50%) translateY(0);
}

/* Каждый элемент внутри mega-dropdown */
.mega-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 8px;
  max-width: 180px;
}

.mega-item img {
  width: 100%;
  border-radius: 10px;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.mega-item img:hover {
  transform: scale(1.05);
}

.mega-item .info h4 {
  margin: 0;
  font-size: 1rem;
  color: var(--accent1);
}

.mega-item .info p {
  font-size: 0.85rem;
  color: #333;
}


/* Mobile */
@media(max-width:820px){
  .menu {
    display: none;
    flex-direction: column;
    gap: 0;
    background: rgba(255,255,255,0.97);
    position: absolute;
    top: 60px;
    right: 20px;
    width: 220px;
    border-radius: 10px;
    padding: 12px 0;
  }
  .menu.show { display: flex; }

  .menu-item .dropdown {
    position: relative;
    top: 0;
    transform: translateY(0);
    box-shadow: none;
  }

  .burger { display: flex; }
}

  /* Hero (intro) */
  .hero{
    position:relative;height:100vh;min-height:520px;overflow:hidden;
    display:flex;align-items:center;justify-content:center;
  }
  .hero video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0}
  .hero .hero-overlay{position:absolute;inset:0;background:linear-gradient(180deg, rgba(0,0,0,0.25), rgba(0,0,0,0.35));z-index:1}
  .hero .hero-content{position:relative;z-index:2;text-align:center;padding:0 20px;color:var(--white);max-width:960px}
  .hero h1{font-size:clamp(2rem,6vw,3.6rem);line-height:1.02;margin-bottom:.6rem;text-shadow:0 6px 18px rgba(0,0,0,0.45)}
  .hero p{font-size:clamp(1rem,2.2vw,1.25rem);margin-bottom:1.25rem;text-shadow:0 5px 14px rgba(0,0,0,0.35)}
  .btn{display:inline-block;background:linear-gradient(135deg,var(--accent1),var(--accent2));color:white;padding:.8rem 1.2rem;border-radius:10px;border:none;font-weight:700;cursor:pointer;box-shadow:0 8px 28px rgba(2,136,209,0.18)}
  .btn:hover{transform:translateY(-3px);box-shadow:0 12px 36px rgba(2,136,209,0.22)}

  /* Products with video background */
  .products-section{
    position:relative;padding:80px 0;overflow:hidden;
    /* min-height to ensure video visible even if few cards */
    min-height:720px;
  }
  .products-section .bg-video{
    position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;
    /* keep video crisp; don't darken too much by default */
    filter: none;
  }
  /* optional overlay for readability (use small opacity so video stays clear) */
  .products-section .bg-overlay{
    position:absolute;inset:0;background:rgba(0,0,0,0.18);z-index:1;
  }
  .products-inner{position:relative;z-index:2;padding:0 20px}
  .products-inner h2{color:var(--white);text-align:center;margin:0 0 40px;font-size:2rem}
  .products-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:20px;
    align-items:start;
  }

  /* Transparent product cards */
  .product-card{
    background:transparent; /* fully transparent to show video */
    border-radius:12px;
    overflow:hidden;
    transition:transform .28s ease, box-shadow .28s ease;
    box-shadow:0 8px 28px rgba(0,0,0,0.14);
    display:flex;
    flex-direction:column;
  }
  .product-card:hover{transform:translateY(-10px);box-shadow:0 20px 45px rgba(0,0,0,0.25)}
  .product-card .media{
    width:100%;height:240px;display:block;object-fit:contain;background:transparent;
    /* center image inside card; transparent PNGs will show video behind */
    display:flex;align-items:center;justify-content:center;
  }
  .product-card .media img{max-width:92%; max-height:92%; display:block}
  .product-card .body{padding:14px 16px;color:var(--white);text-shadow:0 4px 12px rgba(0,0,0,0.6);flex:1;display:flex;flex-direction:column}
  .product-card h3{margin:0 0 .4rem;font-size:1.05rem}
  .product-card p{margin:0 0 .75rem;color:rgba(255,255,255,0.92);font-size:.95rem}
  .product-card .price{margin-top:auto;font-weight:800;color:#b3f0ff}
  .product-card .actions{margin-top:10px}
  .product-card .actions .btn{width:100%}

  /* About section */
  .about-section{position:relative;padding:100px 0;background-image:url('images/team-bg.jpg');background-size:cover;background-position:center}
  .about-section .about-overlay{position:absolute;inset:0;background:rgba(0,0,0,0.45);z-index:0}
  .about-content{position:relative;z-index:2;color:white;text-align:center;padding:40px 20px;min-height:420px}
  .team{display:flex;gap:28px;justify-content:center;flex-wrap:wrap;margin-top:20px}
  .team-member{text-align:center;max-width:200px}
  .team-member img{width:180px;height:180px;border-radius:50%;object-fit:cover;border:4px solid var(--accent1);box-shadow:0 10px 30px rgba(2,136,209,0.16)}

  /* Advantages */
  .advantages{padding:60px 20px;background:linear-gradient(180deg,#fff,#f7fbff)}
  .advantages .grid{display:flex;gap:20px;flex-wrap:wrap;justify-content:center}
  .adv{width:260px;background:rgba(255,255,255,0.9);border-radius:12px;padding:22px;text-align:center;box-shadow:0 6px 20px rgba(0,0,0,0.06)}
  .adv h3{color:var(--accent1);margin-bottom:10px}

  /* Contacts */
  #contacts{padding:60px 20px;text-align:center}
  .contact-card{max-width:720px;margin:0 auto 18px;background:rgba(255,255,255,0.95);padding:18px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.06)}
  form{max-width:720px;margin:0 auto;display:grid;gap:12px}

  /* Footer */
  footer{background-image:url('images/footer-bg.jpg');background-size:cover;background-position:center;color:white;padding:60px 20px}
  footer .footer-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;max-width:1200px;margin:0 auto}
  footer h3{color:#81d4fa;margin-bottom:12px}
  footer p, footer li{color:#e6f7fb}

  /* Small screens */
  @media (max-width:820px){
    nav ul{display:none}
    nav .nav-inner{justify-content:space-between}
    .hero h1{font-size:2rem}
    .products-inner h2{font-size:1.6rem}
    .product-card .media{height:200px}
  }
  @media (max-width:480px){
    .product-card .media{height:160px}
    .about-content{padding:30px}
  }
/* Десктоп: показываем popup при hover на brand */
@media (min-width: 821px) {
  .brand-wrapper:hover .brand-popup {
    opacity: 1;
    pointer-events: auto;
    transform: translateX(-20%) scale(1);
  }
}

  /* fade-in helper */
  .fade-in {opacity:0; transform:translateY(16px);transition:opacity .6s ease,transform .6s ease}
  .visible {opacity:1;transform:none}
    /* Бегущая строка */
.promo-bar {
  width: 100%;
  overflow: hidden;
  background: linear-gradient(135deg, #0288d1, #00bcd4);
  color: white;
  padding: 12px 0;
  font-weight: 600;
  font-size: 1.05rem;
  position: relative;
}

.promo-track {
  display: flex;
  gap: 60px; /* расстояние между элементами */
  white-space: nowrap;
  animation: scroll-left 18s linear infinite;
}

.promo-item {
  margin-right: 60px;
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  font-size: 1.15rem;
  background: linear-gradient(90deg, #0288d1, #00bcd4);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: 0 2px 6px rgba(0,0,0,0.4);
  white-space: nowrap;
  display: inline-block;
  transition: transform 0.2s ease, filter 0.2s ease;
}

.promo-item:hover {
  transform: scale(1.15);
  filter: drop-shadow(0 0 6px #00bcd4);
  cursor: pointer;
}


@keyframes scroll-left {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
.marquee-container {
    width: 100%;
    overflow: hidden;
    position: relative;
    background-image: url('/images/deep-ocean.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    padding: 20px 0;
}

.marquee {
    white-space: nowrap;
    display: inline-block;
    animation: marquee 15s linear infinite;
    font-size: 28px;
    font-weight: 600;
    color: #ffffff;
    text-shadow: 0 0 10px rgba(0,0,0,0.8);
    mix-blend-mode: screen;
    animation: float 6s ease-in-out infinite, marquee 15s linear infinite;
}

@keyframes marquee {
    from { transform: translateX(100%); }
    to   { transform: translateX(-100%); }
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
    100% { transform: translateY(0px); }
}


<style>
/* Фон и контейнер */
.promo-marquee {
  background-color: rgba(0, 188, 212, 0.15); /* нежно-голубой, прозрачный */
  overflow: hidden;
  padding: 14px 0;
  position: relative;
}

/* Движущаяся дорожка */
.promo-track {
  display: flex;
  gap: 60px;
  white-space: nowrap;
  animation: marquee 20s linear infinite;
}

/* Элементы текста */
.promo-item {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  font-size: 1.15rem;
  background: linear-gradient(90deg, #0288d1, #00bcd4);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: 0 2px 6px rgba(0,0,0,0.3);
  white-space: nowrap;
  display: inline-block;
}

/* Анимация движения слева направо */
@keyframes marquee {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}

/* hover эффект */
.promo-item:hover {
  transform: scale(1.15);
  filter: drop-shadow(0 0 6px #00bcd4);
  cursor: pointer;
}
.marquee-section {
    width: 100%;
    overflow: hidden;
    background: rgba(0, 170, 255, 0.12); /* голубой премиум фон */
    padding: 18px 0;
    backdrop-filter: blur(6px);
    border-top: 1px solid rgba(255, 255, 255, 0.25);
    border-bottom: 1px solid rgba(255, 255, 255, 0.25);
}

.marquee {
    position: relative;
    width: 100%;
    overflow: hidden;
    white-space: nowrap;
}

.marquee-content {
    display: inline-block;
    padding-left: 100%;
    animation: marquee 15s linear infinite;
    font-size: 26px;
    font-weight: 600;
    letter-spacing: 1.5px;
    color: white;
    text-shadow: 0 0 12px rgba(0, 150, 255, 0.7);
}

.marquee-content span {
    margin-right: 60px;
}

@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
}
/* ---- ФОН ВОЛНЫ ---- */
.water-marquee {
    width: 100%;
    overflow: hidden;
    position: relative;
    padding: 22px 0;
    background: url('/images/water-texture.jpg');
    background-size: cover;
    background-position: center;
    filter: brightness(1.2);
}

/* АНИМАЦИЯ ДВИЖЕНИЯ ФОНА (как вода течёт) */
.water-marquee {
    width: 100%;
    min-height: 80px;
    overflow: hidden;
    position: relative;
    padding: 20px 0;
    background: url('images/water-texture.jpg') repeat-x;
    background-size: cover;
    background-position: center;
    filter: brightness(1.2);
}

.water-marquee-inner {
    display: inline-block;
    white-space: nowrap;
    padding-left: 100%;
    animation: scroll 18s linear infinite;
}

.water-marquee-inner span {
    font-size: 30px;
    font-weight: 700;
    color: white;
    text-shadow: 0 0 18px rgba(0, 76, 255, 0.9);
    display: inline-block;
    margin-right: 80px;
}

@keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
}

@keyframes waveText {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-8px); }
    100% { transform: translateY(0px); }
}


</style>

</head>
<body>

 <!-- Логотип с hover-инфо -->
<div class="brand-wrapper">
  <div class="brand" onclick="toggleBrandPopup()">
    Water Delivery
  </div>

  <div class="brand-popup">
    <div class="brand-content">
      <h4>Ваша вода рядом</h4>
      <p>Быстрая доставка чистой воды 24/7. Работаем по городу Нижний Новгород.</p>
      <ul>
        <li>Доставка воды домой и в офис</li>
        <li>Аренда кулеров</li>
        <li>Помпы и аксессуары</li>
        <li>Поддержка клиентов 24/7</li>
      </ul>
      <div class="brand-actions">
        <a href="tel:88312181818" class="btn-mini">Позвонить</a>
        <a href="#contacts" class="btn-mini outline">Заказать</a>
        <a href="/services" class="btn-mini">Наши услуги</a>
      </div>
    </div>
    <div class="brand-graphic">
      <img src="/images/water-icon.png" alt="Вода" />
    </div>
  </div>
</div>



    <ul class="menu">
      <li class="menu-item">
        <a href="#services">Услуги</a>
        <div class="mega-dropdown">
          <div class="mega-item">
            <img src="images/service1.jpg" alt="Услуга 1">
            <div class="info">
              <h4>Доставка воды</h4>
              <p>Мы доставим воду быстро и в удобное для вас время.</p>
              <button class="btn" onclick="order('Доставка воды')">Заказать</button>
            </div>
          </div>
          <div class="mega-item">
            <img src="images/service2.jpg" alt="Услуга 2">
            <div class="info">
              <h4>Аренда кулера</h4>
              <p>Настольные и напольные кулеры в аренду.</p>
              <button class="btn" onclick="order('Аренда кулера')">Заказать</button>
            </div>
          </div>
        </div>
      </li>
      <ul class="menu">
  

  <!-- Товары -->
  <li class="menu-item">
    <a href="#products">Товары</a>
    <div class="mega-dropdown">
      <div class="mega-item">
        <img src="images/product119l-removebg-preview.png" alt="Бутыль воды 19 л">
        <div class="info">
          <h4>Бутыль воды 19 л</h4>
          <p>Свежая питьевая вода для дома и офиса.</p>
          <button class="btn" onclick="order('Бутыль воды 19 л')">Заказать</button>
        </div>
      </div>
      <div class="mega-item">
        <img src="images/product19cooler-removebg-preview.png" alt="Бутыль 19 л ПЭТ">
        <div class="info">
          <h4>Бутыль 19 л ПЭТ/ПЭК</h4>
          <p>Укреплённая бутылка для многократного использования.</p>
          <button class="btn" onclick="order('Бутыль 19 л ПЭТ')">Заказать</button>
        </div>
      </div>
      <!-- Можно добавить еще товары по аналогии -->
    </div>
  </li>


</ul>

      
<li class="menu-item">
  <a href="#about">О нас</a>
  <div class="mega-dropdown">
    <div class="mega-item">
      <img src="images/member1.jpg" alt="Иван Иванов">
      <div class="info">
        <h4>Иван Иванов</h4>
        <p>Доставщик воды</p>
      </div>
    </div>
    <div class="mega-item">
      <img src="images/member2.jpg" alt="Мария Петрова">
      <div class="info">
        <h4>Мария Петрова</h4>
        <p>Менеджер по заказам</p>
      </div>
    </div>
  </div>
</li>

<li class="menu-item">
  <a href="#reviews">Отзывы</a>
  <div class="mega-dropdown">
    <div class="mega-item">
      <p>"Быстрая доставка, отличная вода!"</p>
      <small>— Алексей С.</small>
    </div>
    <div class="mega-item">
      <p>"Кулеры и помпы в идеальном состоянии."</p>
      <small>— Марина П.</small>
    </div>
  </div>
</li>
<li class="menu-item">
  <a href="#delivery">Доставка и оплата</a>
  <div class="mega-dropdown">
    <div class="mega-item">
      <h4>Сроки доставки</h4>
      <p>В пределах города — до 60 минут</p>
    </div>
    <div class="mega-item">
      <h4>Способы оплаты</h4>
      <p>Наличные, карта, онлайн</p>
    </div>
  </div>
</li>

  <li class="menu-item">
    <a href="#promotions">Акции</a>
    <div class="mega-dropdown">
      <div class="mega-item">
        <img src="images/promo1.jpg" alt="Акция 1">
        <div class="info">
          <h4>Скидка 10% на первый заказ</h4>
          <p>Только для новых клиентов, доставка бесплатна.</p>
          <button class="btn" onclick="order('Скидка 10%')">Подробнее</button>
        </div>
      </div>
      <div class="mega-item">
        <img src="images/promo2.jpg" alt="Акция 2">
        <div class="info">
          <h4>Бутыль 19 л в подарок</h4>
          <p>При заказе от 5 бутылей — одна в подарок.</p>
          <button class="btn" onclick="order('Бутыль в подарок')">Подробнее</button>
        </div>
      </div>
    </div>
  </li>
</ul>

    <div class="burger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
</nav>

      <!-- Другие пункты меню -->
    </ul>

    <!-- Burger для мобильных -->
    <div class="burger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
</nav>



  <!-- HERO / INTRO -->
  <header class="hero" role="banner" aria-label="Вступление">
   <video src="/videos/myvideo.mp4" autoplay muted loop playsinline></video>

    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="hero-content fade-in" id="hero-content">
      <h1>Доставка чистой питьевой воды</h1>
      <p>Премиальная вода с доставкой на дом и в офис. Работаем 24/7 — быстро, удобно, надёжно.</p>
      <button class="btn" onclick="document.getElementById('products').scrollIntoView({behavior:'smooth'})">Смотреть товары</button>
    </div>
  </header>

<!-- Многослойная бегущая строка -->
<section class="water-marquee">
  <div class="water-marquee-inner">
    <span>Премиальная вода • Доставка за 30 минут • 100% Чистота • Экологично • Лучшие цены • </span>
    <span>Премиальная вода • Доставка за 30 минут • 100% Чистота • Экологично • Лучшие цены • </span>
  </div>
</section>


  <!-- PRODUCTS with video background -->
  <section id="products" class="products-section" aria-label="Наши товары">
    <!-- background video (fills whole section) -->
    <video class="bg-video" src="videos/reviews-bg.mp4" autoplay muted loop playsinline aria-hidden="true"></video>
    <!-- small transparent overlay to improve contrast slightly (keep video clear) -->
    <div class="bg-overlay" aria-hidden="true"></div>

    <div class="products-inner container">
      <h2>Наши товары</h2>

      <div class="products-grid">

        <!-- 1 -->
        <article class="product-card fade-in" aria-label="Бутыль воды 19 л">
          <div class="media"><img src="/images/product119l-removebg-preview.png" alt="Бутыль воды 19 л"></div>
          <div class="body">
            <h3>Бутыль воды 19 л (одноразовая)</h3>
            <p>Свежая питьевая вода для дома и офиса.</p>
            <div class="price">250 ₽</div>
            <div class="actions"><button class="btn" onclick="order('Бутыль воды 19 л')">Заказать</button></div>
          </div>
        </article>

        <!-- 2 -->
        <article class="product-card fade-in" aria-label="Бутыль 19л ПЭТ">
          <div class="media"><img src="/images/product19cooler-removebg-preview.png" alt="Бутыль 19 л ПЭТ"></div>
          <div class="body">
            <h3>Бутыль 19 л ПЭТ/ПЭК</h3>
            <p>Укреплённая бутылка для многократного использования.</p>
            <div class="price">300 ₽</div>
            <div class="actions"><button class="btn" onclick="order('Бутыль 19 л ПЭТ')">Заказать</button></div>
          </div>
        </article>

        <!-- 3 -->
        <article class="product-card fade-in" aria-label="Бутыль 19 л + пломба">
          <div class="media"><img src="/images/water5-removebg-preview.png" alt="Бутыль 19 л + пломба"></div>
          <div class="body">
            <h3>Бутыль 19 л + пломба</h3>
            <p>Многоразовая тара в идеальном состоянии.</p>
            <div class="price">350 ₽</div>
            <div class="actions"><button class="btn" onclick="order('Бутыль 19 л + пломба')">Заказать</button></div>
          </div>
        </article>

        <!-- 4 -->
        <article class="product-card fade-in" aria-label="Вода 5-10 л">
          <div class="media"><img src="/images/water19multi-removebg-preview.png" alt="Вода 5-10 л"></div>
          <div class="body">
            <h3>Вода 5 — 10 литров</h3>
            <p>Удобный вариант для квартир и небольших офисов.</p>
            <div class="price">80–120 ₽</div>
            <div class="actions"><button class="btn" onclick="order('Вода 5–10 л')">Заказать</button></div>
          </div>
        </article>

        <!-- 5 -->
        <article class="product-card fade-in" aria-label="Кулеры">
          <div class="media"><img src="/images/cooler-removebg-preview.png" alt="Кулеры"></div>
          <div class="body">
            <h3>Кулеры</h3>
            <p>Настольные и напольные модели в наличии.</p>
            <div class="price">от 3500 ₽</div>
            <div class="actions"><button class="btn" onclick="order('Кулер')">Заказать</button></div>
          </div>
        </article>

        <!-- 6 -->
        <article class="product-card fade-in" aria-label="Помпы">
          <div class="media"><img src="/images/pump-removebg-preview.png" alt="Помпы"></div>
          <div class="body">
            <h3>Помпы для воды</h3>
            <p>Ручные и электрические помпы под 19 литров.</p>
            <div class="price">от 300 ₽</div>
            <div class="actions"><button class="btn" onclick="order('Помпа')">Заказать</button></div>
          </div>
        </article>

        <!-- 7 -->
        <article class="product-card fade-in" aria-label="Аксессуары">
          <div class="media"><img src="/images/accessories-removebg-preview.png" alt="Аксессуары"></div>
          <div class="body">
            <h3>Аксессуары</h3>
            <p>Стойки, держатели, крышки, диспенсеры.</p>
            <div class="price">от 100 ₽</div>
            <div class="actions"><button class="btn" onclick="order('Аксессуары')">Заказать</button></div>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- ABOUT -->
  <section id="about" class="about-section" aria-label="О нас">
    <div class="about-overlay" aria-hidden="true"></div>
    <div class="about-content container fade-in">
      <h2 style="margin-bottom:8px">О нас</h2>
      <div class="team" role="list">
        <div class="team-member" role="listitem">
          <img src="/images/member1.jpg" alt="Иван Иванов">
          <h3>Иван Иванов</h3>
          <p>Доставщик воды</p>
        </div>
        <div class="team-member" role="listitem">
          <img src="/images/member2.jpg" alt="Мария Петрова">
          <h3>Мария Петрова</h3>
          <p>Менеджер по заказам</p>
        </div>
      </div>
      <p style="margin-top:20px;max-width:900px;margin-left:auto;margin-right:auto;font-size:1.05rem">
        Мы поставляем только качественную питьевую воду. Работаем с заботой о вашем здоровье и удобстве.
      </p>
    </div>
  </section>

  <!-- ADVANTAGES -->
  <section id="advantages" class="advantages container" aria-label="Преимущества">
    <h2 style="text-align:center;margin-bottom:28px">Наши преимущества</h2>
    <div class="grid">
      <div class="adv fade-in"><h3>Быстрая доставка</h3><p>Доставим воду в пределах города в течение 60 минут.</p></div>
      <div class="adv fade-in"><h3>Качество воды</h3><p>Артезианская и очищенная вода, соответствует стандартам.</p></div>
      <div class="adv fade-in"><h3>Круглосуточно</h3><p>Принимаем и доставляем заказы 24/7.</p></div>
      <div class="adv fade-in"><h3>Удобный заказ</h3><p>Заказ за 1 минуту по телефону или через форму.</p></div>
    </div>
  </section>

  <!-- CONTACTS -->
  <section id="contacts" aria-label="Контакты">
    <div class="container">
      <h2 style="text-align:center;margin-bottom:18px">Контакты</h2>
      <div class="contact-card fade-in">
        <p><strong>Телефон:</strong> 8 (831) 218-18-18</p>
        <p><strong>Email:</strong> info@waterdelivery.ru</p>
        <p><strong>Город:</strong> Нижний Новгород</p>
      </div>

      <form onsubmit="event.preventDefault(); sendForm()" class="fade-in" aria-label="Форма обратной связи">
        <input type="text" name="name" placeholder="Ваше имя" required style="padding:12px;border-radius:8px;border:1px solid #ddd">
        <input type="email" name="email" placeholder="Ваш email" required style="padding:12px;border-radius:8px;border:1px solid #ddd">
        <textarea name="message" rows="5" placeholder="Ваше сообщение" required style="padding:12px;border-radius:8px;border:1px solid #ddd"></textarea>
        <button type="submit" class="btn">Отправить</button>
      </form>
    </div>
  </section>

  <!-- FOOTER -->
  <footer role="contentinfo">
    <div class="footer-grid">
      <div>
        <h3>Контакты</h3>
        <p>📍 Город: Нижний Новгород</p>
        <p>📞 Основной: 8 (831) 218-18-18</p>
        <p>📞 Резервный: 8 (831) 413-41-25</p>
        <p>📧 Email: nn-voda@mail.ru</p>
        <p>⏰ Пн-Пт 8:00 - 17:00</p>
      </div>
      <div>
        <h3>Быстрая навигация</h3>
        <ul style="list-style:none;padding:0">
          <li><a href="#about">О нас</a></li>
          <li><a href="#products">Как сделать заказ</a></li>
          <li><a href="#advantages">Доставка и оплата</a></li>
          <li><a href="#contacts">Контакты</a></li>
        </ul>
      </div>
      <div>
        <h3>Каталог</h3>
        <ul style="list-style:none;padding:0">
          <li>Вода 19 л</li>
          <li>Вода 5–10 л</li>
          <li>Кулеры</li>
          <li>Помпы и аксессуары</li>
        </ul>
      </div>
      <div>
        <h3>Популярные услуги</h3>
        <ul style="list-style:none;padding:0">
          <li>Аренда кулера</li>
          <li>Доставка воды</li>
          <li>Ремонт оборудования</li>
          <li>Техническое обслуживание</li>
        </ul>
      </div>
    </div>

    <div style="max-width:1200px;margin:28px auto 0;color:#bcdbe6;text-align:center;padding-top:18px;border-top:1px solid rgba(255,255,255,0.12)">
      <p>© 2009–2025 Компания "Ваша вода рядом" — Ваш поставщик чистой артезианской воды.</p>
      <p>Все права защищены. Разработано с ❤️ для вашего здоровья.</p>
    </div>
  </footer>

<script>
  // Simple "order" action (placeholder) — replace with real logic if needed
  function order(item){
    alert('Заказ: ' + item + '. Свяжемся с вами после оформления.');
  }

  // Simple form handler stub
  function sendForm(){
    alert('Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами.');
    // here you can collect form data and send via fetch() to backend or Telegram bot
  }

  // Fade-in on scroll
  (function(){
    const elems = document.querySelectorAll('.fade-in');
    const obs = new IntersectionObserver((entries, o) => {
      entries.forEach(e => {
        if(e.isIntersecting){ e.target.classList.add('visible'); o.unobserve(e.target); }
      });
    }, {threshold: 0.18});
    elems.forEach(el => obs.observe(el));
  })();
</script>

</body>
</html>
