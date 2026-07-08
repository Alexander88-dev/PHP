<?php
    session_start();

    require_once "functions.php";

    $users = readUsers();
    $usersCount = count($users);

    $lastUserText = "";

    if (isset($_COOKIE["last_login"]))
    {
        $lastLogin = $_COOKIE["last_login"];
        $user = findUserByLogin($lastLogin);
        if ($user !== null)
        {
            $lastLogin = $_COOKIE["last_login"];
        }
        else
        {
            $lastUserText = $lastLogin;
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
</head>
<body>
    <div class="container">
        <h1>Главная страница</h1>


        <nav class="menu">
            <a href="index.php">Главная</a>

            <?php if (isAuth()): ?>
                <a href="addUser.php">Регистрация</a>
                <a href="login.php">Вход</a>
                <a href="showUsers.php">Пользователи</a>
                <a href="usersOnline.php">Текущий пользователь</a>
            <?php else: ?>
                <a href="addUser.php">Регистрация</a>
                <a href="login.php">Вход</a>
                <a href="showUsers.php">Пользователи</a>
                <a href="usersOnline.php">Текущий пользователь</a>
            <?php endif; ?>
            
        </nav>

    <div class="card">
        <h2>страница Регистрации</h2>
    <p>Это страница PHP-приложения </p>

    <p class='count'>Количетсво пользователей <?php
        echo $usersCount;
    ?> </p>

    <?php if($lastUserText !== ""): ?>
        <p class="success">
            Последний пользователь
            <?php echo htmlspecialchars($lastUserText) ?>
        </p>
        <?php endif; ?>

    <p>Используйте страницу Регистрации</p>
    
    <p>Используйте страницу Регистрации</p>

    </div>
</div>
</body>
</html>    