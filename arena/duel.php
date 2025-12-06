<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: start.php");
    exit();
}

$me = [
    'nick' => $_SESSION['username'],
    'level' => 12,
    'hp' => 1240,
    'attack' => 180,
    'defense' => 95,
    'clan' => 'Северные Волки',
    'brotherhood' => 'Братство Молота'
];

// заглушка врага
$enemy = [
    'nick' => 'ErikBlood',
    'level' => 11,
    'hp' => 1100,
    'attack' => 165,
    'defense' => 88,
    'clan' => 'Вороны',
    'brotherhood' => '—'
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Арена — Дуэль</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<div class="header-wrapper">
    <div class="header-content">
        <a href="../main.php" class="logo">👑 ВИКИНГИ 👑</a>
    </div>
</div>


<div class="container-body">

    <!-- Блок дуэли -->
    <div class="duel-wrapper">

        <!-- ЛЕВАЯ СТОРОНА -->
        <div class="duel-column player">
            <h2><?= $me['nick'] ?></h2>
            <ul class="stats">
                <li>Уровень: <?= $me['level'] ?></li>
                <li>HP: <?= $me['hp'] ?></li>
                <li>Атака: <?= $me['attack'] ?></li>
                <li>Защита: <?= $me['defense'] ?></li>
            </ul>
        </div>

        <!-- РАЗДЕЛИТЕЛЬ -->
        <div class="duel-divider"></div>

        <!-- ПРАВАЯ СТОРОНА -->
        <div class="duel-column enemy">
            <h2><?= $enemy['nick'] ?></h2>
            <ul class="stats">
                <li>Уровень: <?= $enemy['level'] ?></li>
                <li>HP: <?= $enemy['hp'] ?></li>
                <li>Атака: <?= $enemy['attack'] ?></li>
                <li>Защита: <?= $enemy['defense'] ?></li>
            </ul>
        </div>

    </div>

    <!-- КНОПКА -->
    <div class="duel-action">
        <button class="fight-btn">⚔ СРАЖАТЬСЯ</button>
    </div>

    <!-- СВЕДЕНИЯ О ИГРОКЕ -->
    <div class="player-info">
        <p><strong>Ник:</strong> <?= $me['nick'] ?></p>
        <p><strong>Клан:</strong> <?= $me['clan'] ?></p>
        <p><strong>Братство:</strong> <?= $me['brotherhood'] ?></p>
    </div>

<div class="bottom-block">
    <a href="../main.php" class="full-btn">
        <span class="btn-icon">🏠</span>
        Главная
    </a>
    <a href="../logout.php" class="full-btn">
        <span class="btn-icon">🚪</span>
        Выйти
    </a>
</div>

</div>

</body>
</html>
