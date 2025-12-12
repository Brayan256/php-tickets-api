<?php
require "../database/conection.php";
require "../utils/jwt.php";
require "../config.php";

$secret = $_ENV['JWT_SECRET'];

$body = json_decode(file_get_contents("php://input"), true);

$username = $conn->real_escape_string($body["username"] ?? "");
$password = $body["password"] ?? "";

$sql = "SELECT * FROM users WHERE username='$username' LIMIT 1";
$res = $conn->query($sql);

if ($res->num_rows === 0) {
    echo json_encode(["error" => "User not found"]);
    exit;
}

$user = $res->fetch_assoc();

if (!password_verify($password, $user["password"])) {
    echo json_encode(["error" => "Incorrect password"]);
    exit;
}

$exp = time() + 3600;

$token = jwt_encode([
    "id" => $user["id"],
    "username" => $user["username"],
    "exp" => $exp
], $secret);

echo json_encode([
    "ok" => true,
    "token" => $token,
    "expires_at" => $exp
]);
