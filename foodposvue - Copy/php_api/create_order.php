<?php
include 'condb.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=utf-8");

if($_SERVER['REQUEST_METHOD'] === 'OPTIONS'){
exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$table = $data['table_no'] ?? null;
$items = $data['items'] ?? [];
$total = $data['total'] ?? 0;

if(!$table || empty($items)){
echo json_encode([
"success"=>false,
"message"=>"ข้อมูลไม่ครบ"
]);
exit;
}

try{

$conn->beginTransaction();

# 🔎 หา order ที่ยังไม่เสร็จของโต๊ะนี้
$stmtCheck = $conn->prepare("
SELECT id
FROM orders
WHERE table_no = ?
AND status = 'รอดำเนินการ'
ORDER BY id DESC
LIMIT 1
");

$stmtCheck->execute([$table]);
$order = $stmtCheck->fetch(PDO::FETCH_ASSOC);

if($order){

$order_id = $order['id'];

# เพิ่มยอดรวม
$stmtUpdate = $conn->prepare("
UPDATE orders
SET total_price = total_price + ?
WHERE id = ?
");

$stmtUpdate->execute([$total,$order_id]);

}else{

# สร้าง order ใหม่
$stmt = $conn->prepare("
INSERT INTO orders (table_no,total_price,status,order_date)
VALUES (?, ?, 'รอดำเนินการ', NOW())
");

$stmt->execute([$table,$total]);

$order_id = $conn->lastInsertId();

}

# เพิ่มสินค้า
foreach ($items as $item){

$product_id = $item['product_id'];
$quantity = $item['quantity'];
$price = $item['price'];

$subtotal = $quantity * $price;

$stmtItem = $conn->prepare("
INSERT INTO order_items
(order_id,product_id,quantity,price,subtotal)
VALUES (?,?,?,?,?)
");

$stmtItem->execute([
$order_id,
$product_id,
$quantity,
$price,
$subtotal
]);

}

$conn->commit();

echo json_encode([
"success"=>true,
"order_id"=>$order_id,
"message"=>"เพิ่มออเดอร์สำเร็จ"
]);

}catch(Exception $e){

$conn->rollBack();

echo json_encode([
"success"=>false,
"message"=>$e->getMessage()
]);

}
?>