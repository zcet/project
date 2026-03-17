<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Content-Type: application/json; charset=utf-8");

include 'condb.php';

$method = $_SERVER['REQUEST_METHOD'];

try{

if ($method === "GET") {

    $sql = "SELECT 
            o.id AS order_id,
            o.table_no,
            o.order_date,
            i.product_id,
            p.product_name,
            i.quantity,
            i.price,
            i.status,
            (i.quantity * i.price) AS subtotal
        FROM orders o
        JOIN order_items i ON o.id = i.order_id
        JOIN products p ON p.product_id = i.product_id
        ORDER BY o.id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $data
    ]);
}


else if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $order_id = $data['order_id'] ?? null;
    $product_id = $data['product_id'] ?? null;

    if(!$order_id || !$product_id){
        echo json_encode(["success"=>false,"message"=>"ข้อมูลไม่ครบ"]);
        exit;
    }

    if (isset($data['status'])) {

        $status = $data['status'];

        $sql = "UPDATE order_items 
                SET status = ?
                WHERE order_id = ? AND product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$status,$order_id,$product_id]);

        $sql2 = "UPDATE orders 
                SET status = ?
                WHERE id = ?";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->execute([$status,$order_id]);

        echo json_encode([
            "success"=>true,
            "message"=>"อัปเดตสถานะแล้ว"
        ]);
    }

    else {

        $sql = "DELETE FROM order_items 
                WHERE order_id = ? AND product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$order_id,$product_id]);

        $sqlCheck = "SELECT COUNT(*) FROM order_items WHERE order_id=?";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->execute([$order_id]);

        $count = $stmtCheck->fetchColumn();

        if($count == 0){

            $sqlDeleteOrder = "DELETE FROM orders WHERE id=?";
            $stmtDelete = $conn->prepare($sqlDeleteOrder);
            $stmtDelete->execute([$order_id]);
        }

        echo json_encode([
            "success"=>true,
            "message"=>"ลบรายการแล้ว"
        ]);
    }

}

}catch(PDOException $e){

echo json_encode([
"success"=>false,
"error"=>$e->getMessage()
]);

}   