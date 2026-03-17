<?php

header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$order_id = $data['order_id'];
$status = $data['status'];

$sql = "UPDATE orders SET status=? WHERE order_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si",$status,$order_id);

if($stmt->execute()){
    echo json_encode([
        "success"=>true
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "message"=>"update failed"
    ]);
}