<?php

session_start();

require_once "functions.php";



?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Поиск пользователей</title>
    <link rel="stylesheet" href="style.css">
    <script src="js/searchUsers.js" defer></script>

</head>
<body>

<div class="container">

    <h1>Поиск пользователей</h1>

    <nav class="menu">
        <a href="index.php">Главная</a>
            
        <?php if (isAuth()): ?>
            <a href="showUsers.php">Пользователи</a>
            <a href="searchUsers.php">AJAX-поиск</a>
            <a href="cabinet.php">Личный кабинет</a>
            <a href="changePassword.php">Сменить пароль</a>

        <?php if (isAdmin()): ?>
                <a href="adminPanel.php">Админ-панель</a>
        <?php endif; ?>

            <a href="logout.php">Выход</a>
        <?php else: ?>
            <a href="addUser.php">Регистрация</a>
            <a href="login.php">Вход</a>
            <a href="showUsers.php">Пользователи</a>
            <a href="searchUsers.php">AJAX-поиск</a>
        <?php endif; ?>
    </nav>

    <div class="card">

        <h2>Поиск по городу</h2>

        <p>Введите название города. Результат появиться без перезагрузки страницы.</p>

        <form id="search-form">
            <div class="form-group">
                <label for="city">Город</label>
                <input 
                    id="city"
                    type="text"
                    name="city"
                    placeholder="Например: Москва"
                    autocomplete="off"
                >
            </div>

            <button type="submit">Найти</button>
            <button id="reset-button" type="button" class="secindary-button">Сброс</button>
            <!-- <a href="searchUsers.php" class="reset-link">Сбросить</a> -->
        </form>

    <div id="search-message" class="ajex-message">Загрузка...</div>
    <div id="loder" class="loader hidden">Загрузка...</div>

            <div id="results-countainer" class="hidden">

                <h2>Результаты поиска</h2>
                
                <p id="users-count">
                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Login</th>
                                <th>Email</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>City</th>
                                <th>Role</th>
                                <th>Profile</th>
                            </tr>
                        </thead>
                        
                        <tbody id = "users-table-body">
                        </tbody>                        
                </div>
        </div>
    </div>
        
</div>

</body>
</html>