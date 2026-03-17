<?php
include "connect.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "UPDATE categories SET category_name=? WHERE category_id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([
  $data['category_name'],
  $data['category_id']
]);

echo json_encode([
  "success" => true,
  "message" => "แก้ไขประเภทสินค้าเรียบร้อย"
]);
?>  