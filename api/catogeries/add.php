<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include("../../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$user_id = $data->user_id;
$name = $data->name;

if (!$user_id || !$name) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit();
}

$stmt = $conn->prepare("INSERT INTO categories (user_id, name) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $name);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Category added"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed"]);
}