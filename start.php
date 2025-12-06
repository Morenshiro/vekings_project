<?php
session_start();

// Если пользователь уже вошел, кидаем его сразу в игру
if (isset($_SESSION['username'])) {
    header("Location: main.php"); // или dashboard.php, где начинается игра
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<title>Vikings</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>


    <!-- Фиксированный заголовок -->
    <div class="header-wrapper">
        <div class="header-content">
            <a href="main.php" class="logo">👑 ВИКИНГИ 👑</a>
        </div>
    </div>

    <div class="container-body">

        <p class="welcome-text">Добро пожаловать в мир Викингов. Здесь начинается ваш путь от Трелла до Ярла</p>

        <!-- Основная кнопка начала игры -->
        <a href="registration.php" class="full-btn">
            <span class="btn-icon">🎮</span>
            Начать игру
        </a>

        <!-- Второстепенные кнопки -->
        <div class="button-block">
            <a href="login.php" class="full-btn">
                <span class="btn-icon">🔑</span>
                Авторизоваться
            </a>
            <a href="registration.php" class="full-btn">
                <span class="btn-icon">✍️</span>
                Зарегистрироваться
            </a>

    </div>

</body>
</html>
