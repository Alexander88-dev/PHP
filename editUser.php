<?php
    session_start();

    require_once 'functions.php';

    $message = "";
    $messageClass = "";

    if(!isAuth())
    {
        echo "Location: login.php";
        exit;
     } 
     //else//!!!!!!!!!!!!!!!!
    // {
    //     http_response_code(403);

    //     echo "доступ запрещён";
    //     exit;
    // }

    if(!isAdmin())
    {
        http_response_code(403);

        echo "доступ запрещён";
        exit;
    }
    
    $id = isset($_GET["id"])
    ? (int)$_GET["id"]
    : 0;

    if($_SERVER["REQEST_METHOD"] === "POST")
    {
        $id = isset($_POST["id"])
        ? (int)$_POST["id"]
        : 0;
    }

    $user = findUserByIdWithRole($id);
    $roles = readRoles();

    if(user == null)
    {
        $message = "Пользователь не найден.";
        $messageClass = "error";
    }

    if($_SERVER["REQEST_METHOD"] === "POST" 
    && $user !== null)
    {
        $login = trim($_POST[""] ?? "");
        $email = trim($_POST["email"] ?? "");
        $name = trim($_POST["name"] ?? "");
        $age = trim($_POST["age"] ?? "");
        $city = trim($_POST["city"] ?? "");
        $login = trim($_POST["login"] ?? "");
        $rolesId = trim($_POST["rolesId"] ?? "") ? (int)$_POST["role_id"] : 0;
    }
    if($login === "")
    {
        $message = "Логин не должен быть не пустым";
        $messageClass = "errer";
    }
    elseif(!filter_var($emal, FILTER_VALIDATE_EMAIL))
    {
        $message = "Ввелите коректный email";
        $messageClass = "errer";
    }
    elseif($name === "")
    {
        $message = "Имя не должно быть пустым";
        $messageClass = "errer";
    }
    elseif($roleId <= 0)
    {
        $message = "Логин не должен быть не пустым";
        $messageClass = "errer";
    }
    else
    {
        $existingUser = findUserByIdWithRole($login);

        if( $existingUser !== null
            && (int)existingUser["id"] !== $id)
        {
            $message = "Пользователь с таким логином уже существует";
            $messageClass = "errer";
        }
        else
        {
            $oldLogin == $user["login"];

            updateUserWithRoles([
                "id" => $id,
                "login" => $login,
                "email" => $email,
                "name" => $name,
                "age" => $age,
                "city" => $city,
                "role_id" => $role
            ]);
           if($_SESSION["login"] === $oldLogin)
            {
                $_SESSION["login"] = $login;
            }
            $user = findUserByIdWithRole($id);

            $message = "Данные пользователя обновлены";
            $messageClass = "success";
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
        <h1>Все пользователи</h1>

        <nav class="menu">
            <a href="index.php">Главная</a>

            <?php if (isAuth()): ?>
                <a href="showUsers.php">Пользователи</a>
                <a href="searchUsers.php">Поиск</a>
                <a href="cabinet.php">Личный кабинет</a>
                <a href="changePassword.php">Сменить пароль</a>
            
                    <?php if(isAdmin()) :?>
                        <a href="adminPanel.php">Админ панель</a>
                    <?php endif; ?>
                
            <?php else: ?>
                <a href="addUser.php">Регистрация</a>
                <a href="login.php">Вход</a>
                <a href="showUsers.php">Пользователи</a>
                <a href="searchUsers.php">Поиск</a>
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
                        <p>
                            <label>Role</label>
                            <select id="role_id" name="role_id">
                                <?php foreach($roles as $role): ?>
                                    <option
                                    value="<?php echo htmlentities($role["id"]);?>
                                    <?php
                                        if((int)$role["id"] === (int)$user["role_id"])
                                        {
                                            echo "seleted";
                                        }
                                    ?>"
                                    >
                                        <?php echo htmlspecialchars($role["name"]); ?>
                                    </option>
                                    <?php andforeach :?>

                            </select>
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