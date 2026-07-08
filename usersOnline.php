<?php 
session_start();

require_once "functions.php";

$user = getCurrentUser();

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинетt</title>
</head>
<body>
    <div class = "container">
        <h1>Текущий пользовательй</h1>

        <nav class="menu">
            <a href="index.php">Главная</a>
            <?php if (isAuth()): ?>
                <a href="addUser.php">Регистрация</a>
                <a href="login.php">Вход</a>
                <a href="showUsers.php">Пользователи</a>
            <?php else: ?>
                <a href="addUser.php">Регистрация</a>
                <a href="login.php">Вход</a>
                <a href="showUsers.php">Пользователи</a>
            <?php endif; ?>
        </nav>

        <div class="card">
            <?php if($user === null): ?>
                <p class="error">Необходимо войти в систему</p>
                <p><a href="login.php">Перейти на страницу входа</a>

            <?php else: ?>
                <h2>Текущий пользователь</h2>
                <p>Сейчас на сайте: </p>
                <p><string></string><?php echo htmlspecialchars($user["name"]); ?> </p>

            <?php endif; ?>    
        </div>
    </div>
</body>
</html>