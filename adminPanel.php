<?php

session_start();

require_once "functions.php";

if (!isAuth()) {
    header("Location: login.php");
    exit;
}

if (!isAdmin()) {
    http_response_code(403);

    echo "Доступ запрещён. Станица доступна только администратору.";
    exit;
}

$statistics = getUsersStatistics();

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Панель администратора</h1>

        <nav class="menu">
            <a href="index.php">Главная</a>
            <a href="showUsers.php">Пользователи</a>
            <a href="searchUsers.php">Поиск</a>
            <a href="cabinet.php">Личный кабинет</a>
            <a href="changePassword.php">Сменить пароль</a>
            <a href="adminPanel.php">Админ-панель</a>
            <a href="logout.php">Выход</a>
        </nav>

        <div class="card">
            <h2>Статистика пользователей</h2>

            <p class="count">
                Всего пользователей: 
                <?php echo htmlspecialchars($statistics["total_users"]); ?>
            </p>
            <p>
                Администраторов: 
                <?php echo htmlspecialchars($statistics["admins_count"]); ?>
            </p>
            <p>
                Обычных пользователей: 
                <?php echo htmlspecialchars($statistics["users_count"]); ?>
            </p>
            <p>
                <a href="showUsers.php">
                    Управление пользователями
                </a>
            </p>
        </div>
    </div>
</body>
</html>