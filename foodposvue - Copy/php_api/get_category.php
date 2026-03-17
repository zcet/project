<?php
include "connect.php";

$id = $_GET['id'];

$sql = "SELECT * FROM categories WHERE category_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
  "success" => true,
  "data" => $data
]);
?>