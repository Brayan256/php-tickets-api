<?php
require "../database/conection.php";
require "../utils/auth.php";

$user = authenticate();

$body = json_decode(file_get_contents("php://input"), true);

$title = $conn->real_escape_string($body["title"] ?? "");
$description = $conn->real_escape_string($body["description"] ?? "");
$priority = $conn->real_escape_string($body["priority"] ?? "");

if (!$title || !$description) {
    echo json_encode(["error" => "title and description required"]);
    exit;
}

if ($priority) {
    $sql = "INSERT INTO tickets (title, description, priority, user_id)
            VALUES ('$title', '$description', '$priority', {$user['id']})";
} else {
    $sql = "INSERT INTO tickets (title, description, user_id)
            VALUES ('$title', '$description', {$user['id']})";
}

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "ticket_id" => $conn->insert_id]);
} else {
    echo json_encode(["error" => $conn->error]);
}
