<?php
    session_start();

    require_once 'functions.php';

    $message = "";
    $messageClass = "";

    if(!isAuth())    
    {
        $message = "Необходимо авторизоваться";
        $messageClass = "errer";
        $user = null;
    } else
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        $user = findUserById($id);

        if($user === null)
        {
            $message = "Пользователь не найден";
            $messageClass = "errer";
        }

    }

    if($_SERVER["REQUEST_METHOD"] === "POST" && isAuth())
    {
        $id = (int)$_POST["id"];

        $login = trim($_POST["login"]);
        $email = trim($_POST["email"]);
        $name = trim($_POST["name"]);
        $age = trim($_POST["age"]);
        $city = trim($_POST["city"]);

        $user = findUserById($id);

        if($user === null){
            $message = "Пользователь не найден";
            $messageClass = "errer";
        }
        elseif($login === "")
        {
            $message = "Пользователь не должен быть пустым";
            $messageClass = "errer";
        }
        elseif(!is_numeric($age))
        {
            $message = "Возраст должен быть числом";
            $messageClass = "errer";
        }
        else
        {
            $existingUser = findUserByLogin($login);

            if($existingUser !== null && (int)$existingUser["id"] !== $id)
            {
                $message = "Пользователь с таким логином уже существует";
                $messageClass = "errer";
            }
            else
            {
                $updateUser = [
                    "id" => $id,
                    "login" => $login,
                    "email" => $email,
                    "name" => $name,
                    "age" => $age,
                    "city" => $city
                ];

                updateUser($updateUser);

                $message = "Данные пользователя успешно обновлены";
                $messageClass = "success";
            }

            $user = findUserById($id);

            if(isset($_SESSION["login"]) && $_SESSION["login"] !== $user["login"])
            {
                $currentUser = getCurrentUser();

                if($currentUser !== null && (int)$currentUser["id"] === $id)
                {
                    $_SESSION["login"] = $user["login"];
                }
            }

        }
    }

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование пользователя</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Вход пользователя</h1>

            <nav class="menu">
                <a href="index.php">Главная</a>
               
                <?php if (isAuth()): ?>
                    <a href="showUsers.php">Пользователи</a>
                    <a href="cabinet.php">Личный кабинет</a>
                    <a href="logout.php">Выход</a>
                <?php else: ?>
                    <a href="addUser.php">Регистрация</a>
                    <a href="login.php">Вход</a>
                    <a href="showUsers.php">Пользователи</a>
                <?php endif; ?>
            </nav>
                    
            <div class="card">
                <h2>Форма редактирование</h2>

                <?php if($message !== ""):?>
                    <p class="<?php echo $messageClass; ?>"></p>
                <?php endif;?>
        
                <?php if($user !== null):?>
                    <form method = "post" action = "addUser.php?id=<?php echo urldecode($user["id"]);?>">
                        <p>
                            <label>Логин</label>
                            <input type="text" name="login" <?php echo htmlspecialchars($user["login"]);?>>
                        </p>
                        <p>
                            <label>Email</label>
                            <input type="email" name="email" <?php echo htmlspecialchars($user["email"]);?>>
                        </p>
                        <p>
                            <label>Name</label>
                            <input type="text" name="name" <?php echo htmlspecialchars($user["name"]);?>>
                        </p>
                        <p>
                            <label>Age</label>
                            <input type="text" name="age" <?php echo htmlspecialchars($user["age"]);?>>
                        </p>
                        <p>
                            <label>City</label>
                            <input type="text" name="city" <?php echo htmlspecialchars($user["city"]);?>>
                        </p>
                        <button type="submit">Добавить пользователя</button>
                    </form>            
                    
                    <p> <a href=""profile.php?id=<?php echo urldecode($user["id"])?>>Открыть профиль</a></p>
                <?php else:?>
                        <p> <a href=""showUsers.php?id>Вернуться к сптску пользователей</a></p>
                <?php endif;?>
            </div>
    </div>
</body>
</html>