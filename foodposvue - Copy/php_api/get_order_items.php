<?php
include "db.php";

$order_id = $_GET['order_id'];

$sql = "SELECT product_name, quantity, price, subtotal 
        FROM orders 
        WHERE order_id = '$order_id'";

$result = mysqli_query($conn,$sql);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode([
  "success" => true,
  "data" => $data
]);