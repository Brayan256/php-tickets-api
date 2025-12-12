<?php
require "../database/conection.php";

$body = json_decode(file_get_contents("php://input"), true);

$username = $conn->real_escape_string($body["username"] ?? "");
$password = $body["password"] ?? "";

if (!$username || !$password) {
    echo json_encode(["error" => "username and password required"]);
    exit;
}

$check = $conn->query("SELECT id FROM users WHERE username='$username' LIMIT 1");

if ($check->num_rows > 0) {
    echo json_encode(["error" => "User already exists"]);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password) VALUES ('$username', '$hash')";

if ($conn->query($sql)) {
    echo json_encode(["ok" => true, "message" => "User created"]);
} else {
    echo json_encode(["error" => $conn->error]);
}
