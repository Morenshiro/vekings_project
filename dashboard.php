<?php
session_start();

// 1. Проверка авторизации
// Если пользователь не вошел в систему (нет сессии 'username'), 
// перенаправляем его обратно на страницу входа.
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Переменная для удобства
$current_user = htmlspecialchars($_SESSION['username']);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Дашборд | <?php echo $current_user; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="header-wrapper">
        <div class="header-content">
            <a href="dashboard.php">👑 ВИКИНГИ 👑</a>
        </div>
    </div>

    <div class="main-wrapper">
        <div class="container-body">
            
            <h1>Слава тебе, <?php echo $current_user; ?>!</h1>

            <p>Ваша сага начинается здесь. Да свершится ваше великое дело!</p>

            <a href="logout.php" class="start-game-button login-button" style="margin-top: 30px;">Выйти из Игры (Logout)</a>
            
            </div>
    </div>

</body>
</html>