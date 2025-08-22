<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $customer_id = $_POST['customer_id'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $cart_item_id = generateTimeBasedCartId();
    $current_time = date('Y-m-d H:i:s');

    // echo $cart_item_id;

    try {
        require_once("./db.inc.php");
        $query = "INSERT INTO cart_items (cart_item_id, customer_id, product_id, quantity, price, added_at, updated_at) VALUES (?,?,?,?,?,?,?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$cart_item_id, $customer_id, $product_id, $quantity, $price, $current_time, $current_time]);
        $pdo = null;
        $stmt = null;

        // header("Location: ../signin.php");
        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "Item added to cart."
        ]);
        exit;

    } catch (PDOException $e) {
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

function generateTimeBasedCartId()
{
    $date = date('Ymd');
    $random = bin2hex(random_bytes(4));
    return $date . '-' . strtoupper($random);
}