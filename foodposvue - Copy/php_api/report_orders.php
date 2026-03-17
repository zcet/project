<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=UTF-8");

include "condb.php";

$type = $_GET['type'] ?? '';

try{

switch($type){

/* =====================
ยอดขายวันนี้
===================== */
case "today":

$sql = "SELECT 
DATE(order_date) as date,
COUNT(id) as orders,
IFNULL(SUM(total_price),0) as total
FROM orders
WHERE status='เสร็จแล้ว'
AND DATE(order_date)=CURDATE()";

$stmt = $conn->prepare($sql);
$stmt->execute();

echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));

break;


/* =====================
ยอดขายรายวัน
===================== */
case "day":

$date = $_GET['date'] ?? '';

$sql = "SELECT 
o.id,
o.order_date,
SUM(oi.quantity) AS qty,
SUM(oi.quantity * oi.price) AS total
FROM orders o
LEFT JOIN order_items oi
ON o.id = oi.order_id
WHERE DATE(o.order_date)=:date
AND o.status='เสร็จแล้ว'
GROUP BY o.id
ORDER BY o.id DESC";

$stmt=$conn->prepare($sql);
$stmt->bindParam(":date",$date);
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

break;


/* =====================
ยอดขายรายเดือน
===================== */
case "month":

$currentYear = date("Y");

$sql = "SELECT 
MONTH(o.order_date) as month,
IFNULL(SUM(oi.quantity * oi.price),0) as total
FROM orders o
LEFT JOIN order_items oi 
ON o.id = oi.order_id
WHERE o.status='เสร็จแล้ว'
AND YEAR(o.order_date)=:year
GROUP BY MONTH(o.order_date)
ORDER BY month ASC";

$stmt=$conn->prepare($sql);
$stmt->bindParam(":year",$currentYear);
$stmt->execute();

$data=$stmt->fetchAll(PDO::FETCH_ASSOC);

$months=[];
for($i=1;$i<=12;$i++){
$months[$i]=0;
}

foreach($data as $row){
$months[$row['month']]=$row['total'];
}

$result=[];
foreach($months as $m=>$total){
$result[]=[
"month"=>$m,
"total"=>$total
];
}

echo json_encode($result);

break;


/* =====================
ยอดขายรายปี
===================== */
case "year":

$currentYear=date("Y");
$startYear=$currentYear-4;

$sql="SELECT 
YEAR(o.order_date) as year,
IFNULL(SUM(oi.quantity * oi.price),0) as total
FROM orders o
LEFT JOIN order_items oi 
ON o.id = oi.order_id
WHERE o.status='เสร็จแล้ว'
AND YEAR(o.order_date) BETWEEN :start AND :end
GROUP BY YEAR(o.order_date)
ORDER BY year ASC";

$stmt=$conn->prepare($sql);
$stmt->bindParam(":start",$startYear);
$stmt->bindParam(":end",$currentYear);
$stmt->execute();

$data=$stmt->fetchAll(PDO::FETCH_ASSOC);

$years=[];
for($y=$startYear;$y<=$currentYear;$y++){
$years[$y]=0;
}

foreach($data as $row){
$years[$row['year']]=$row['total'];
}

$result=[];
foreach($years as $y=>$total){
$result[]=[
"year"=>$y,
"total"=>$total
];
}

echo json_encode($result);

break;


/* =====================
สินค้าขายดี
===================== */
case "top_product":

$sql="SELECT 
p.product_name,
SUM(oi.quantity) as qty
FROM order_items oi
JOIN products p 
ON p.product_id = oi.product_id
GROUP BY oi.product_id
ORDER BY qty DESC
LIMIT 10";

$stmt=$conn->prepare($sql);
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

break;


/* =====================
รายการออเดอร์
===================== */
case "orders":

$sql="SELECT *
FROM orders
ORDER BY id DESC";

$stmt=$conn->prepare($sql);
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

break;


default:

echo json_encode([
"status"=>"error",
"message"=>"API not found"
]);

}

}catch(PDOException $e){

echo json_encode([
"error"=>$e->getMessage()
]);

}
?>