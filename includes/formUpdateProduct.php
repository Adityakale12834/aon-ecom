<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uploadDir = '../uploads/';

    // Ensure upload directory exists
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Get form data
    $product_id = $_POST["product_id"];
    $name = $_POST["name"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $stock_quantity = $_POST["stock_quantity"];
    $description = $_POST["description"];
    $existing_image = $_POST["existing_image"];
    $current_time = date('Y-m-d H:i:s');

    // Initialize image filename with existing image
    $imageFileName = $existing_image;

    // Handle file upload if a new image was provided
    if (!empty($_FILES['image']['name'])) {
        $fileName = basename($_FILES['image']['name']);
        $fileTmp = $_FILES['image']['tmp_name'];
        $fileError = $_FILES['image']['error'];

        // Only process if no upload error
        if ($fileError === UPLOAD_ERR_OK) {
            $check = getimagesize($fileTmp);
            if ($check !== false) {
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $newFileName = uniqid('img_', true) . '.' . $fileExt;
                $uploadPath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmp, $uploadPath)) {
                    // Delete old image if it exists and is different from new one
                    if (!empty($existing_image) && file_exists($uploadDir . $existing_image) && $existing_image !== $newFileName) {
                        unlink($uploadDir . $existing_image);
                    }
                    $imageFileName = $newFileName;
                }
            }
        }
    }

    try {
        require_once("./db.inc.php");

        // Update query including all fields
        $query = "UPDATE products SET 
                 name = ?, 
                 description = ?, 
                 price = ?, 
                 stock_quantity = ?, 
                 category = ?, 
                 updated_at = ?, 
                 image = ?
                 WHERE product_id = ?";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            $name,
            $description,
            $price,
            $stock_quantity,
            $category,
            $current_time,
            $imageFileName,
            $product_id
        ]);

        $pdo = null;
        $stmt = null;

        header("Location: ../admin/Products.php");
        die();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        die("Query Failed: " . $e->getMessage());
    }
} else {
    header("Location: ../admin/Products.php");
}