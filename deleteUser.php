<?php

    session_start();

    require_once "functions.php";

    if(!isAuth())
    {
        header("Locations: login.php");
        exit;
    }

    if(!isAdmin())
    {
        http_response_code(403);
        
        echo "Доступ запрещён. Удалять пользователей может только администратор";
        exit;
    }

    if($_SERVER["REQUEST_METHOD"] !== "POST")
    {
        header("Locations: showUsers.php");
        exit; 
    }

    $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

    if($id <= 0)
    {
        header("Locations: showUsers.php");
        exit; 
    }
    
    $user = findUserByIdWithRole($id);
    $currentUser = getCurrentUser();

    if($user === null)
    {
        header("Locations: showUsers.php");
        exit; 
    }
    
    if($currentUser !== null
    && ((int)$currentUser["id"] === (int)$user["id"]))
    {
        echo "Админ не может удалять самого себя";
        exit; 
    }
    deleteUser($id);

    header("Locations: showUsers.php");
    exit; 
   ?>

//     $isCurrentUser = (
//         isset($_SESSION["login"])
//         && $_SESSION["login"] === $user["login"]
//     );

//     deleteUser($id);

//     if($isCurrentUser)
//     {
//         unset($_SESSION["login"]);
//         session_destroy();          
    
//         header("Locations: login.php");
//         exit; 
//     }

//     header("Locations: showUsers.php");
//     exit; 