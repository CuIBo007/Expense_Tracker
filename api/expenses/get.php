<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include("../../config/db.php");

$user_id = $_GET['user_id'];
$category_id = $_GET['category_id'] ?? null;
$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => "error", "message" => "User ID required"]);
    exit();
}

$query = "SELECT expenses.*, categories.name as category_name 
          FROM expenses 
          LEFT JOIN categories ON expenses.category_id = categories.id 
          WHERE expenses.user_id = ?";

$params = [$user_id];
$types = "i";

// Dynamic filters
if ($category_id) {
    $query .= " AND category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

if ($start_date && $end_date) {
    $query .= " AND date BETWEEN ? AND ?";
    $params[] = $start_date;
    $params[] = $end_date;
    $types .= "ss";
}

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(["status" => "success", "data" => $data]);

$totalQuery = $conn->prepare("SELECT SUM(amount) as total FROM expenses WHERE user_id = ?");
$totalQuery->bind_param("i", $user_id);
$totalQuery->execute();
$totalResult = $totalQuery->get_result()->fetch_assoc();

echo json_encode([
  "status" => "success",
  "total" => $totalResult['total'],
  "data" => $data
]);