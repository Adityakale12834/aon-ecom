<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $current_time = date('Y-m-d H:i:s');
    // echo ($current_time);
    try {
        require_once("./db.inc.php");

        if ($status == "Shipped") {
            $query = "UPDATE orders SET status = :status, shipped_date = :curr_time WHERE order_id = :order_id";
        } else if ($status == "Delivered") {
            $query = "UPDATE orders SET status = :status, delivery_date = :curr_time WHERE order_id = :order_id";
        } else {
            $query = "UPDATE orders SET status = :status WHERE order_id = :order_id";
        }

        $stmt = $pdo->prepare($query);

        if ($status == "Shipped" || $status == "Delivered") {
            $stmt->execute([
                'status' => $status,
                'curr_time' => $current_time,
                'order_id' => $order_id
            ]);
        } else {
            $stmt->execute([
                'status' => $status,
                'order_id' => $order_id
            ]);
        }

        $pdo = null;
        $stmt = null;

        header("Location: ../admin/Orders.php");
        die();
    } catch (PDOException $th) {
        die("Query Failed: " . $th->getMessage());
    }
} else {
    header("Location: ../admin/Dashboard.php");
    die();
}