<?php
error_reporting(E_ALL); 
ini_set('display_errors', 1);

session_start();

$servername = "localhost";
$username_db = "vikings_user";
$password_db = "vikings_pass";
$dbname = "vikings_db";

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    if ($conn->connect_error) {
        die("Ошибка подключения к базе данных: " . $conn->connect_error);
    }

    $nickname = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($nickname) || empty($password) || empty($confirm_password)) {
        $error_message = "Все поля обязательны.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Пароли не совпадают.";
    } elseif (strlen($password) < 6) {
        $error_message = "Пароль должен быть минимум 6 символов.";
    } else {

        // Проверка существующего пользователя
        $stmt_check = $conn->prepare("SELECT id FROM players WHERE username = ?");
        $stmt_check->bind_param("s", $nickname);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $error_message = "Герой с таким именем уже существует.";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Запись нового игрока
            $stmt_insert = $conn->prepare("INSERT INTO players (username, password) VALUES (?, ?)");
            $stmt_insert->bind_param("ss", $nickname, $hashed_password);

            if ($stmt_insert->execute()) {

                // === вот тут отправляем на главный экран игры ===
                header("Location: /main.php");
                exit;
                
            } else {
                $error_message = "Ошибка регистрации: " . $conn->error;
            }

            $stmt_insert->close();
        }

        $stmt_check->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация | Викинги</title>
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
    <h1 class="page-title">Heill ok sæll</h1>

    <?php if (!empty($error_message)): ?>
        <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
    <?php elseif (!empty($success_message)): ?>
        <p class="success"><?php echo htmlspecialchars($success_message); ?></p>
    <?php endif; ?>

    <form class="login-fields" action="registration.php" method="post">
        <input type="text" name="username" placeholder="Логин (Никнейм Героя)" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
        <input type="password" name="password" placeholder="Пароль (мин. 6 символов)" required>
        <input type="password" name="confirm_password" placeholder="Подтвердите пароль" required>

        <button type="submit" class="full-btn">
            <span class="btn-icon">✍️</span>
            Зарегистрироваться
        </button>
    </form>

    <a href="login.php" class="full-btn">
        <span class="btn-icon">🔑</span>
        Я уже Викинг! (Войти)
    </a>
</div>


</body>
</html>
