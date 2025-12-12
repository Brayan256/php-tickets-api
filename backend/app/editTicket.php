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

$body = json_decode(file_get_contents("php://input"), true);
$title = $conn->real_escape_string($body["title"] ?? "");
$description = $conn->real_escape_string($body["description"] ?? "");
$status = $conn->real_escape_string($body["status"] ?? "");
$priority = $conn->real_escape_string($body["priority"] ?? "");

$allowed_status = ['pendiente', 'proceso', 'terminado'];
if (!in_array($status, $allowed_status)) {
}

$sql = "UPDATE tickets 
        SET title='$title',
            description='$description',
            status='$status'
            priority='$priority'
        WHERE id=$id AND user_id={$user['id']}";

if ($conn->query($sql)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}
