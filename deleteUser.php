<?php

session_start();

require_once "functions.php";

if (!isAuth()) {
    header("Location: login.php");
    exit;
}

if (!isAdmin()) {
    http_response_code(403);

    echo "Доступ запрещён. Удалять пользователей может только администратор.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: showUsers.php");
    exit;
}

$id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

if ($id <= 0) {
    header("Location: showUsers.php");
    exit;
}

$user = findUserByIdWithRole($id);
$currentUser = getCurrentUser();

if ($user === null) {
    header("Location: showUsers.php");
    exit;
}

if (
    $currentUser !== null
    && (int)$currentUser["id"] === (int)$user["id"]
) {
    http_response_code(403);

    echo "Администратор не может удалить самого себя.";
    exit;
}

deleteUser($id);

header("Location: showUsers.php");
exit;

?>