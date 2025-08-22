<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $order_id = $_POST["order_id"];
    $product_id = $_POST["product_id"];
    $quantity = $_POST["quantity"];
    $subtotal = $_POST["subtotal"];
    $order_item_id = generateOrderID();

    try {
        require_once("./db.inc.php");
        $query = "INSERT INTO order_items (order_item_id,order_id, product_id, quantity, subtotal) VALUES (?,?,?,?,?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$order_item_id, $order_id, $product_id, $quantity, $subtotal]);
        $pdo = null;
        $stmt = null;

        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "Item added To Orders.",
            "order_item_id" => $order_item_id,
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


function generateOrderID()
{
    $prefix = 'ORD';

    // Get current date in YYYYMMDD format
    $date = date('Ymd');

    // Generate 6-character alphanumeric string
    $random = '';
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    for ($i = 0; $i < 6; $i++) {
        $random .= $chars[rand(0, strlen($chars) - 1)];
    }

    return "$prefix-$date-$random";
}