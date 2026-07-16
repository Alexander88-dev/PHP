<?php

session_start();

require_once "functions.php";

if (!isAuth()) {
    header("Location: login.php");
    exit;
}

$user = getCurrentUser();

if ($user === null) {
    unset($_SESSION["login"]);
    session_destroy();
    
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль пользователя</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        
        <h1>Профиль пользователя</h1>

        <nav class="menu">
            <a href="index.php">Главная</a>
            <a href="showUsers.php">Пользователи</a>
            <a href="searchUsers.php">Поиск</a>
            <a href="cabinet.php">Личный кабинет</a>
            <a href="changePassword.php">Сменить пароль</a>

            <?php if (isAdmin()): ?>
                <a href="adminPanel.php">Админ-панель</a>
            <?php endif; ?>

            <a href="logout.php">Выход</a>
        </nav>

        <div class="card">
            <h2>Здравствуйте, <?php echo htmlspecialchars($user["name"]); ?></h2>
            
            <p><strong>ID:</strong> <?php echo htmlspecialchars($user["id"]) ?></p>
            <p><strong>Логин:</strong> <?php echo htmlspecialchars($user["login"]) ?></p>
            <p><strong>Имя:</strong> <?php echo htmlspecialchars($user["name"]) ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user["email"]) ?></p>
            <p><strong>Возраст:</strong> <?php echo htmlspecialchars($user["age"]) ?></p>
            <p><strong>Город:</strong> <?php echo htmlspecialchars($user["city"]) ?></p>
            <p><strong>Роль:</strong> <?php echo htmlspecialchars($user["role_name"]) ?></p>
            
            <?php if (isAdmin()): ?>
                <p class="success">
                    У вас есть права администратора.
                </p>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>
