<?php
require "../database/conection.php";
require "../utils/auth.php";

$user = authenticate();

$uri = $_SERVER["REQUEST_URI"];
$parts = explode("/", trim($uri, "/"));
$id = is_numeric(end($parts)) ? intval(end($parts)) : null;

if (!$id) {
    http_response_code(400);
    echo json_encode(["error" => "ID required"]);
    exit;
}

$sql = "SELECT * FROM tickets WHERE id = $id AND user_id = {$user['id']} LIMIT 1";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    echo json_encode(["success" => true, "data" => $res->fetch_assoc()]);
} else {
    echo json_encode(["error" => "Ticket not found"]);
}
