<?php
    session_start();
    require_once "functions.php";
    $users = readUsers();
?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список пользователей</title>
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
</div>

<div class="card">
    <?php if(count($users) === 0) :?>
        <p>Пользователей пока нету</p>
    <?php else:?>
        <table>
            <tr>
                <th>ID</th>
                <th>Login</th>
                <th>Email</th>
                <th>Name</th>
                <th>Age</th>
                <th>City</th>
                <th>Roles</th>
                <th>Profile</th>
                <?php if(isAdmin()):?>
                    <th>Edit</th>
                    <th>Delete</th>
                <?php endif; ?>
            </tr>
        <?php foreach($users as $user) :?>
            <tr>
                <td><?php echo htmlspecialchars($user["id"])?></td>
                <td><?php echo htmlspecialchars($user["login"])?></td>
                <td><?php echo htmlspecialchars($user["email"])?></td>
                <td><?php echo htmlspecialchars($user["name"])?></td>
                <td><?php echo htmlspecialchars($user["age"])?></td>
                <td><?php echo htmlspecialchars($user["city"])?></td>
                <td><?php echo htmlspecialchars($user["role_name"])?></td>

                <td>
                    <a hred="profile.php?id=<? echo urldecode($user["id"]); ?>">
                        Открыть</a>
                </td>
                <?php if(isAdmin()):?>
                    <td>
                        <a hred="editUser.php?id=<? echo urldecode($user["id"]); ?>">
                            Редоктировать</a>
                    </td>
                    <td>
                        <form method="post" action="deleteUser.php" onsubmit="return confirm('Вы действительйно хотите удалить пользователя');">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user["id"]);?>">
                            <button type="submit" class="delete-button">Удалить</button>
                        </form>
                    </td>
                <?php endif; ?>
                
            </tr>
        <?php endforeach; ?>
            
        </table>
    <?php endif; ?>

</div>
</body>
</html>