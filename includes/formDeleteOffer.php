<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $offer_id = $_POST["offer_id"];
    try {
        require_once("./db.inc.php");
        $query = "delete from offers where offer_id = :offer_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['offer_id' => $offer_id]);
        $pdo = null;
        $stmt = null;

        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "Offers is Deleted."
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