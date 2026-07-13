<?php
    session_start();
    require_once "functions.php";
    
    $city = "";
    $users = [];
    $searchStared = false;    

    if(isset($_GET["city"]))
    {
        $searchStared = true;
        $city = trim($_GET["city"]);

        if($city !== "")
        {
            $users = searchUserByCity($city);
        }
    }
?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поиск пользователей</title>
</head>
<body>


<div class="container">
        <h1>Все пользователи</h1>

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

<div class="card">

<form action="searchUsers.php" method="get">
        <div class="form-group">
                <label for = "city">Город</label>
                <input 
                id="city"
                type="text"
                name="city"
                value="<? echo htmlspecialchars($city)?>"                
                placeholder="Например: Москва"
                >
        </div>

        <button type="submit">Найти</button>

        <?php if($city !== "") :?>
                <a href="searchUsers.php" class="reset-ink">Сбросить</a>
        <?php endif;?>
    </form>

<?php if($searchStared) :?>
        <p>Результаты поиска</p>
 
<?php if($city === "") :?>
        <p class="error">Введите название города</p>
<?php elseif(count($users) === 0) :?>
        <p>Пользователь из города "<?php echo htmlentities($city); ?>" Не найдены</p>
<?php else:?>
        <p class="succrss">Найдено пользователей: "<?php echo count($users); ?>"</p>

        <table>
            <tr>
                <th>ID</th>
                <th>Login</th>
                <th>Email</th>
                <th>Name</th>
                <th>Age</th>
                <th>City</th>
                <th>Profile</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        <?php foreach($users as $user) :?>
            <tr>
                <td><?php echo htmlspecialchars($user["id"])?></td>
                <td><?php echo htmlspecialchars($user["login"])?></td>
                <td><?php echo htmlspecialchars($user["email"])?></td>
                <td><?php echo htmlspecialchars($user["name"])?></td>
                <td><?php echo htmlspecialchars($user["age"])?></td>
                <td><?php echo htmlspecialchars($user["city"])?></td>
                <td>
                    <a hred="profile.php?id=<? echo urldecode($user["id"]); ?>">Открыть</a>
                </td>
                <td>
                    <a hred="editUser.php?id=<? echo urldecode($user["id"]); ?>">Редоктировать</a>
                </td>
                <td>
                    <form method="post" action="deleteUser.php" onsubmit="return confirm('Вы действительйно хотите удалить пользователя');">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user["id"]);?>">
                        <button type="submit" class="delete-button">Удалить</button>
                    </form>
                </td>
                
            </tr>
        <?php endforeach; ?>
            
        </table>
    <?php endif; ?>
<?php endif; ?>

</div>
</body>
</html>