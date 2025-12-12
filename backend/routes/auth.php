<?php

switch ($method) {

    case "POST":
        if (!isset($parts[1])) {
            http_response_code(400);
            echo json_encode(["error" => "URI not found"]);
            exit;
        }

        if ($parts[1] === "register") {
            require "../app/register.php";
        } elseif ($parts[1] === "login") {
            require "../app/login.php";
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Invalid auth"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
}
