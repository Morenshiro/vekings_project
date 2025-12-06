<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: start.php");
    exit();
}

$current_user = htmlspecialchars($_SESSION['username']);
$gold = 1333375; // потом из БД
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Vikings - Арена</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="header-wrapper">
    <div class="header-content">
        <a href="main.php" class="logo">👑 ВИКИНГИ 👑</a>
    </div>
</div>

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

    <!-- Кнопки арен -->
     <div class="bottom-block">
    <a href="arena/duel.php" class="full-btn">
        <span class="btn-icon">⚔️</span>
        Дуэль
    </a>
    <a href="mercenary/silver.php" class="full-btn">
        <span class="btn-icon">🥈</span>
        Наёмники (Серебро)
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

</div>

</body>
</html>
