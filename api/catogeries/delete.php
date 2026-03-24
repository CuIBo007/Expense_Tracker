<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include("../../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$id = $data->id;
$user_id = $data->user_id;

if (!$id || !$user_id) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit();
}

$stmt = $conn->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Deleted"]);
} else {
    echo json_encode(["status" => "error", "message" => "Delete failed"]);
}