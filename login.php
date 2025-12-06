<?php
session_start();

// Параметры подключения
$servername = "localhost";
$username_db = "vikings_user";
$password_db = "vikings_pass";
$dbname = "vikings_db";

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    if ($conn->connect_error) {
        die("Ошибка подключения к базе данных: " . $conn->connect_error);
    }

    $nickname = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];

    // === ВАЖНО: меняем nickname → username ===
    $stmt = $conn->prepare("SELECT id, password FROM players WHERE username = ?");
    $stmt->bind_param("s", $nickname);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Пароль верный
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $nickname;

            // Кидаем в игру
            header("Location: main.php");
            exit();
        } else {
            $error_message = "Неверный логин или пароль.";
        }
    } else {
        $error_message = "Неверный логин или пароль.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход | Викинги</title>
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

    <h1 class="page-title">Страница входа</h1>

    <?php if (!empty($error_message)): ?>
        <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
    <?php endif; ?>

    <form class="login-fields" action="login.php" method="post">
        <input type="text" name="username" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>

        <button type="submit" class="full-btn">
            <span class="btn-icon">🔑</span>
            Войти в игру
        </button>
    </form>

    <a href="registration.php" class="full-btn">
        <span class="btn-icon">✍️</span>
        Зарегистрироваться
    </a>

</div>

</body>
</html>
