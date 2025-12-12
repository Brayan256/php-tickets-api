<?php
require "../database/conection.php";
require "../utils/auth.php";

$user = authenticate();

$uri = $_SERVER["REQUEST_URI"];
$parts = explode("/", trim($uri, "/"));
$id = is_numeric(end($parts)) ? intval(end($parts)) : null;

$sql = "DELETE FROM tickets WHERE id=$id AND user_id={$user['id']}";

if ($conn->query($sql)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}