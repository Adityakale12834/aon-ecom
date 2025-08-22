<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_POST["customer_id"];
    $total_amount = $_POST["total_amount"];
    $status = $_POST["status"];
    $address = $_POST["address"];
    $order_id = $_POST["order_id"];
    $current_time = date('Y-m-d H:i:s');
    try {
        require_once("./db.inc.php");
        $query = "INSERT INTO orders (order_id,customer_id, order_date, total_amount, status, shipping_address, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$order_id, $customer_id, $current_time, $total_amount, $status, $address, $current_time, $current_time]);
        $pdo = null;
        $stmt = null;

        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "Item added To Orders.",
            "order_id" => $order_id,
        ]);
        exit;
    } catch (PDOException $th) {
        header('Content-Type: application/json');
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
        exit;
    }
} else {
    header("../index.php");
    exit;
}
