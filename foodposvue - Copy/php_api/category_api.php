<?php
include 'condb.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? '';

try {

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $stmt = $conn->prepare("SELECT * FROM categorys ORDER BY category_id DESC");
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $categories
        ]);
        exit;
    }

    if ($action === 'add') {

        $name = $_POST['category_name'];

        $stmt = $conn->prepare("INSERT INTO categorys (category_name) VALUES (?)");
        $stmt->execute([$name]);

        echo json_encode([
            "success" => true,
            "message" => "เพิ่มประเภทสินค้าเรียบร้อย"
        ]);
        exit;
    }

    if ($action === 'update') {

        $id = $_POST['category_id'];
        $name = $_POST['category_name'];

        $stmt = $conn->prepare("UPDATE categorys SET category_name=? WHERE category_id=?");
        $stmt->execute([$name,$id]);

        echo json_encode([
            "success" => true,
            "message" => "แก้ไขประเภทสินค้าเรียบร้อย"
        ]);
        exit;
    }

    if ($action === 'delete') {

        $id = $_POST['category_id'];

        $stmt = $conn->prepare("DELETE FROM categorys WHERE category_id=?");
        $stmt->execute([$id]);

        echo json_encode([
            "success" => true,
            "message" => "ลบประเภทสินค้าเรียบร้อย"
        ]);
        exit;
    }

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);

}
?>