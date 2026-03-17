<?php
include 'condb.php';
header('Content-Type: application/json; charset=utf-8');

try {

$sql = "
SELECT 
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
WHERE i.status = 'เสร็จแล้ว'
ORDER BY o.id DESC
";

$stmt = $conn->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "data" => $data
]);

} catch(PDOException $e){

echo json_encode([
    "success" => false,
    "message" => $e->getMessage()
]);

}