<?php
require "../database/conection.php";
require "../utils/auth.php";

$user = authenticate();

$offset = intval($_GET["offset"] ?? 0);
$limit  = intval($_GET["limit"] ?? 10);

$sql = "SELECT * FROM tickets
        WHERE user_id = {$user['id']}
        ORDER BY id DESC
        LIMIT $offset, $limit";

$res = $conn->query($sql);

$tickets = [];
while ($row = $res->fetch_assoc()) {
    $tickets[] = $row;
}

echo json_encode([
    "ok" => true,
    "data" => $tickets,
    "offset" => $offset,
    "limit" => $limit
]);
