<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include("../../config/db.php");

$data = json_decode(file_get_contents("php://input"));

$user_id = $data->user_id;
$category_id = $data->category_id;
$amount = $data->amount;
$description = $data->description;
$date = $data->date;

if (!$user_id || !$category_id || !$amount || !$date) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit();
}

$stmt = $conn->prepare("INSERT INTO expenses (user_id, category_id, amount, description, date) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iidss", $user_id, $category_id, $amount, $description, $date);

if ($amount <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid amount"]);
    exit();
}

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Expense added"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed"]);
}