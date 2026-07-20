<?php

session_start();

require_once "../functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode(
        [
            "success" => false,
            "message" => "Разрешён только GET-запрос"
        ],
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

$city = isset($_GET["city"])
    ? trim($_GET["city"])
    : "";

if ($city === "") {
    echo json_encode(
        [
            "success" => true,
            "users" => [],
            "count" => 0
        ],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

try {
    $users = searchUsersByCity($city);

    echo json_encode(
        [
            "success" => true,
            "users" => $users,
            "count" => count($users)
        ],
        JSON_UNESCAPED_UNICODE
    );
} catch (PDOException $exception) {
    http_response_code(500);

    echo json_encode(
        [
            "success" => false,
            "message" => "Ошибка при обращении к базе данных"
        ],
        JSON_UNESCAPED_UNICODE
    );
}

?>