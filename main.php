<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: start.php");
    exit();
}

$current_user = htmlspecialchars($_SESSION['username']);
$gold = 1333375; // потом из БД
$online_players = 12;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Vikings - Главная</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>


    <!-- Заголовок -->
    <div class="header-wrapper">
        <div class="header-content">
            <a href="main.php" class="logo">👑 ВИКИНГИ 👑</a>
        </div>
    </div>

    <!-- Основной контейнер -->
    <div class="container-body">

        <!-- Персонаж и ресурсы -->
        <div class="character-block">
            <a href="user.php" class="hero-link">
                <span class="hero-icon"></span>
                <span>Герой</span>
            </a>

            <a href="payment.php" class="gold-link">
                <span class="gold-icon"></span>
                <span class="gold-count"><?php echo number_format($gold, 0, '.', ' '); ?></span>
            </a>
        </div>

        <!-- Приветствие и онлайн -->
<!-- Блок приветствия -->
<div class="welcome-block">
    <p>Приветствую тебя, <?php echo $current_user; ?>!</p>
    <p>Бок о бок с тобой сейчас сражается <?php echo $online_players; ?> игроков.</p>

    <a href="village.php" class="full-btn">
        <span class="btn-icon">🏘️</span>
        Поселок
    </a>
    <a href="arena_menu.php" class="full-btn">
        <span class="btn-icon">⚔️</span>
        Арена
    </a>
</div>

<!-- Нижний блок -->
<div class="bottom-block">
    <a href="main.php" class="full-btn">
        <span class="btn-icon">🏠</span>
        Главная
    </a>
    <a href="logout.php" class="full-btn">
        <span class="btn-icon">🚪</span>
        ВЫЙТИ
    </a>
</div>

</body>
</html>
