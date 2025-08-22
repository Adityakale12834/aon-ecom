<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_POST["customer_id"];
    try {
        require_once("./db.inc.php");
        $query = "delete from cart_items where customer_id = :customer_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['customer_id' => $customer_id]);
        $pdo = null;
        $stmt = null;

        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "Cart is Cleared."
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