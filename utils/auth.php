<?php
require "jwt.php";
require "../config.php";

$secret = $_ENV['JWT_SECRET'];

function authenticate() {
    global $secret;

    $headers = getallheaders();
    if (!isset($headers["Authorization"])) {
        echo json_encode(["error" => "Token Empty"]);
        exit;
    }

    $auth = explode(" ", $headers["Authorization"]);
    if (count($auth) !== 2 || $auth[0] !== "Bearer") {
        echo json_encode(["error" => "Authorization Format Not Valid use Bearer Token"]);
        exit;
    }

    $token = $auth[1];
    $data = jwt_decode($token, $secret);

    if (!$data) {
        echo json_encode(["error" => "Token not valid"]);
        exit;
    }

    if ($data["exp"] < time()) {
        echo json_encode(["error" => "Token expired"]);
        exit;
    }

    return $data;
}
