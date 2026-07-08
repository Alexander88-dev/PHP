<?php
    require_once "functions.php";

    function loginExists(string $login)
    {
        $fileName = "users.txt";

        if(!file_exists($fileName))
        {
            return false;
        }

        $users = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach($users as $user)
        {
            $parts = explode(":", $user);

            if ($parts[0] === $login)
            {
                return true;
            }
        }
        return false;
    }

    $message = "";

    if($_SERVER["REQUEST_METHOD"] === "POST")
    {
        $login = $_POST["login"];
        $password = $_POST["password"];
        $email = $_POST["email"];
        $name = $_POST["name"];
        $age = $_POST["age"];
        $city = $_POST["city"];
    

        if($login === "" || $password === "" || $email === "" || $name === "" || $age === "" || $city === "")
        {
            $message = "Запольните все поля";
            $messageClass = "error";
        }
        elseif (findUserByLogin($login) !== null)
        {
            $message = "Пользователь с таким логином уже существует";
            $messageClass = "error";
        }
        else
        {  
            $hashesPassword =  password_hash($password, PASSWORD_DEFAULT);

            $user =[
                "login" => $login,
                "password" => $hashesPassword,
                "email" => $email,
                "name" => $name,
                "age" => $age,
                "city" => $city
            ];
            
            addUser($user);
            $message = "Пользователь успешно добавлен";
            $messageClass = "success";
        }
    }

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добовление пользователя</title>
</head>
<body>
    <div class="container">
        <h1>Добавление пользователя</h1>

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
</div>

    
    <nav>
        <a href ="index.php">Главная</a>
        <a href = "showUsers.php">Показать всех пользователей</a>
    </nav>

    <hr>

    <?php
        if($message !== "")
        {
            echo "<p>$message</p>";
        }
    ?>

    <form action ="addUser.php" method = "post">
        <p>
            <label>Логин</label>
            <input type="text" name="login">
        </p>
        <p>
            <label>Пароль</label>
            <input type="password" name="password">
        </p>
        <p>
            <label>Email</label>
            <input type="email" name="email">
        </p>
        <p>
            <label>Name</label>
            <input type="name" name="name">
        </p>
        <p>
            <label>Age</label>
            <input type="age" name="age">
        </p>
        <p>
            <label>City</label>
            <input type="city" name="city">
        </p>
        <button type="submit">Добавить</button>
    </form>
</body>
</html>