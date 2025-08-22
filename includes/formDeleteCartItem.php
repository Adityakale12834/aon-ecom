<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cart_item_id = $_POST["cart_item_id"];
    try {
        require_once("./db.inc.php");
        $query = "delete from cart_items where cart_item_id = :cart_item_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['cart_item_id' => $cart_item_id]);
        $pdo = null;
        $stmt = null;

        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "Cart Item is Deleted."
        ]);
        header("../admin/Cart.php");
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