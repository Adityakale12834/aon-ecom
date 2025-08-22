<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $offerType = $_POST["offerType"];
    $discountValue = $_POST["discountValue"];
    $bundleItems = $_POST["bundleItems"];
    $offerBadge = $_POST["offerBadge"];
    $priority = $_POST["priority"];
    $startDate = $_POST["startDate"];
    $endDate = $_POST["endDate"];
    $terms = $_POST["terms"];
    $isActive = $_POST["isActive"];
    $productId = $_POST['productId'];
    $current_time = date('Y-m-d H:i:s');
    echo $productId;
    try {
        require_once("./db.inc.php");
        $query = "INSERT INTO offers (product_id, offer_type, discount_value, badge_text, start_datetime,  end_datetime , terms_conditions,is_active ,display_priority, created_at , updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$productId, $offerType, $discountValue, $offerBadge, $startDate, $endDate, $terms, $isActive, $priority, $current_time, $current_time]);
        $pdo = null;
        $stmt = null;

        header("Location: ../admin/Offers.php");
        die();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        die($e->getMessage());

    }
} else {
    header("Location: ../admin/Offers.php");
}