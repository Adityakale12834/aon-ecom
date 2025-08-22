<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = $_POST["product_id"];
    try {
        require_once("./db.inc.php");
        $query = "delete from products where product_id = :product_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['product_id' => $product_id]);
        $pdo = null;
        $stmt = null;

        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "Product is Deleted."
        ]);
        header("../admin/Products.php");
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