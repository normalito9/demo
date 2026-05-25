<?php
session_start();
require_once 'db.php';

// Получение информации о пользователе, если авторизован
$user_name = '';
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $result = $con->query("SELECT fullname, role FROM users WHERE id = $user_id");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_name = $user['fullname'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['admin'] = ($user['role'] == 'admin');
    }
}

// Обработка выхода
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Конференции.РФ - бронирование помещений для конференций</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #F5F7FA;
            min-height: 100vh;
        }

        /* Шапка */
        .header {
            background: #343A40;
            padding: 16px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav {
            max-width: 390px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 18px;
            font-weight: 700;
            color: #28A745;
            text-decoration: none;
        }

        .nav-buttons {
            display: flex;
            gap: 8px;
        }

        .nav-buttons a {
            padding: 6px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-login {
            background: transparent;
            border: 1px solid #28A745;
            color: #28A745;
        }

        .btn-login:hover {
            background: #28A745;
            color: white;
        }

        .btn-register {
            background: #28A745;
            color: white;
        }

        .btn-register:hover {
            background: #218838;
        }

        .btn-admin {
            background: #FFC107;
            color: #343A40;
        }

        .btn-history {
            background: #28A745;
            color: white;
        }

        .btn-create {
            background: #17A2B8;
            color: white;
        }

        .btn-exit {
            background: #dc3545;
            color: white;
        }

        /* Приветственный баннер */
        .welcome-banner {
            background: linear-gradient(135deg, #28A745 0%, #1e7e34 100%);
            color: white;
            padding: 24px 20px;
            text-align: center;
        }

        .welcome-banner h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-banner p {
            font-size: 16px;
            opacity: 0.9;
        }

        /* Слайдер */
        .slideshow-container {
            max-width: 390px;
            margin: 20px auto;
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .mySlides {
            display: none;
            animation: fade 0.5s ease;
        }

        @keyframes fade {
            from { opacity: 0.4; }
            to { opacity: 1; }
        }

        .mySlides img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .slide-text {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            color: white;
            font-size: 18px;
            font-weight: 600;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            padding: 20px 10px 10px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        /* Стрелки */
        .prev, .next {
            cursor: pointer;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            background: rgba(52, 58, 64, 0.6);
            color: white;
            font-weight: bold;
            font-size: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s;
            z-index: 10;
        }

        .prev:hover, .next:hover {
            background: #28A745;
        }

        .prev {
            left: 12px;
        }

        .next {
            right: 12px;
        }

        /* Точки */
        .dot-container {
            text-align: center;
            padding: 12px 0;
            margin: 0 auto;
            max-width: 390px;
        }

        .dot {
            cursor: pointer;
            height: 8px;
            width: 8px;
            margin: 0 4px;
            background-color: #CED4DA;
            border-radius: 50%;
            display: inline-block;
            transition: all 0.3s;
        }

        .dot.active, .dot:hover {
            background-color: #28A745;
            width: 20px;
            border-radius: 10px;
        }

        /* Основной контент */
        .container {
            max-width: 390px;
            margin: 0 auto;
            padding: 0 16px 20px;
        }

        .features {
            display: flex;
            gap: 12px;
            margin: 20px 0;
        }

        .feature-card {
            flex: 1;
            background: white;
            border-radius: 16px;
            padding: 16px 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-3px);
        }

        .feature-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .feature-card h3 {
            font-size: 14px;
            font-weight: 600;
            color: #343A40;
            margin-bottom: 4px;
        }

        .feature-card p {
            font-size: 11px;
            color: #28A745;
            font-weight: 500;
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin: 16px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-left: 4px solid #28A745;
        }

        .info-card h2 {
            font-size: 20px;
            font-weight: 600;
            color: #343A40;
            margin-bottom: 12px;
        }

        .info-card p {
            font-size: 14px;
            color: #6c757d;
            line-height: 1.5;
        }

        .action-button {
            display: block;
            background: #28A745;
            color: white;
            text-align: center;
            padding: 14px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            margin: 20px 0;
            transition: all 0.2s;
        }

        .action-button:hover {
            background: #218838;
            transform: scale(0.98);
        }

        .stats {
            display: flex;
            justify-content: space-around;
            background: white;
            border-radius: 20px;
            padding: 16px;
            margin: 16px 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #28A745;
        }

        .stat-label {
            font-size: 11px;
            color: #6c757d;
        }

        .footer {
            background: #343A40;
            color: #CED4DA;
            text-align: center;
            padding: 20px;
            font-size: 11px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<!-- Шапка сайта -->
<div class="header">
    <div class="nav">
        <a href="index.php" class="logo">🏛️ Конференции.РФ</a>
        <div class="nav-buttons">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="login.php" class="btn-login">Войти</a>
                <a href="register.php" class="btn-register">Регистрация</a>
            <?php elseif (isset($_SESSION['admin']) && $_SESSION['admin'] == true): ?>
                <a href="admin.php" class="btn-admin">👑 Админка</a>
                <a href="?logout=1" class="btn-exit">Выход</a>
            <?php else: ?>
                <a href="history.php" class="btn-history">📋 Заявки</a>
                <a href="create.php" class="btn-create">➕ Новая</a>
                <a href="?logout=1" class="btn-exit">Выход</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Приветственный баннер -->
<div class="welcome-banner">
    <?php if (isset($_SESSION['user_id']) && $user_name): ?>
        <h1>С возвращением, <?= htmlspecialchars($user_name) ?>!</h1>
        <p>Выберите помещение для вашей конференции</p>
    <?php else: ?>
        <h1>Конференции.РФ</h1>
        <p>Бронирование помещений для всероссийских конференций</p>
    <?php endif; ?>
</div>

<!-- Слайдер с картинками -->
<div class="slideshow-container">
    <div class="mySlides fade">
        <img src="111.jpg" alt="Конференц-зал">
        <div class="slide-text">Просторные аудитории</div>
    </div>
    <div class="mySlides fade">
        <img src="123.jpg" alt="Коворкинг">
        <div class="slide-text">Современные коворкинги</div>
    </div>
    <div class="mySlides fade">
        <img src="456.jpg" alt="Кинозал">
        <div class="slide-text">Комфортные кинозалы</div>
    </div>
    <div class="mySlides fade">
        <img src="789.jpg" alt="Конференция">
        <div class="slide-text">Всероссийские конференции</div>
    </div>
    <!-- Стрелки переключения -->
    <a class="prev" onclick="plusSlides(-1)">❮</a>
    <a class="next" onclick="plusSlides(1)">❯</a>
</div>

<!-- Точки навигации -->
<div class="dot-container">
    <span class="dot active" onclick="currentSlide(1)"></span> 
    <span class="dot" onclick="currentSlide(2)"></span> 
    <span class="dot" onclick="currentSlide(3)"></span> 
    <span class="dot" onclick="currentSlide(4)"></span>
</div>

<!-- Основной контент -->
<div class="container">
    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">🏛️</div>
            <h3>Аудитория</h3>
            <p>до 100 человек</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💻</div>
            <h3>Коворкинг</h3>
            <p>до 50 человек</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🎬</div>
            <h3>Кинозал</h3>
            <p>до 200 человек</p>
        </div>
    </div>

    <div class="info-card">
        <h2>О системе</h2>
        <p>Информационная система «Конференции.РФ» предназначена для организации процесса выбора помещения для проведения конференций. Мы предлагаем удобный сервис бронирования аудиторий, коворкингов и кинозалов по всей России.</p>
    </div>

    <?php
    // Статистика для неавторизованных
    if (!isset($_SESSION['user_id'])) {
        $total_requests = $con->query("SELECT COUNT(*) as count FROM request")->fetch_assoc()['count'];
        $completed_requests = $con->query("SELECT COUNT(*) as count FROM request WHERE status = 'Мероприятие завершено'")->fetch_assoc()['count'];
    ?>
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number"><?= $total_requests ?></div>
                <div class="stat-label">Всего конференций</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?= $completed_requests ?></div>
                <div class="stat-label">Успешно проведено</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3</div>
                <div class="stat-label">Типа помещений</div>
            </div>
        </div>
    <?php } ?>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="action-button">✨ Начать бронирование ✨</a>
    <?php else: ?>
        <a href="create.php" class="action-button">📝 Создать новую заявку</a>
    <?php endif; ?>
</div>

<div class="footer">
    <p>© 2026 Конференции.РФ — Система бронирования помещений для всероссийских конференций</p>
    <p style="margin-top: 8px;">Аудитория | Коворкинг | Кинозал</p>
</div>

<script>
    let slideIndex = 1;
    let slideInterval;

    function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        
        if (n > slides.length) { slideIndex = 1; }
        if (n < 1) { slideIndex = slides.length; }
        
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }
        
        slides[slideIndex - 1].style.display = "block";
        dots[slideIndex - 1].className += " active";
    }

    function plusSlides(n) {
        slideIndex += n;
        showSlides(slideIndex);
        resetInterval();
    }

    function currentSlide(n) {
        slideIndex = n;
        showSlides(slideIndex);
        resetInterval();
    }

    function startInterval() {
        slideInterval = setInterval(function() {
            slideIndex++;
            showSlides(slideIndex);
            if (slideIndex > 4) slideIndex = 1;
        }, 3000);
    }

    function resetInterval() {
        clearInterval(slideInterval);
        startInterval();
    }

    // Запуск слайдера
    showSlides(slideIndex);
    startInterval();
</script>

</body>
</html>