<?php
session_start();

// Удаляем все переменные сессии
$_SESSION = array();

// Если используется сессионная cookie, удаляем и ее
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Уничтожаем сессию
session_destroy();

// Перенаправляем пользователя на главную страницу или страницу входа
header("Location: start.php"); 
exit;
?>