<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $uploadDir = '../uploads/';

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $name = $_POST["name"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $stock_quantity = $_POST["stock_quantity"];
    $status = $_POST["status"];
    $description = $_POST["description"];
    $id = generateProductId();
    $current_time = date('Y-m-d H:i:s');
    echo $id;

    $fileName = basename(path: $_FILES['image']['name']);
    $fileTmp = $_FILES['image']['tmp_name'];
    $fileSize = $_FILES['image']['size'];
    $fileError = $_FILES['image']['error'];
    $fileType = $_FILES['image']['type'];

    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = uniqid('img_', true) . '.' . $fileExt;
    $uploadPath = $uploadDir . $newFileName;


    if ($fileError === UPLOAD_ERR_OK) {
        $check = getimagesize($fileTmp);
        if ($check !== false) {
            if (move_uploaded_file($fileTmp, to: $uploadPath)) {
                echo "Image uploaded successfully: " . htmlspecialchars($newFileName);
            } else {
                echo "Error moving uploaded file";
            }
        } else {
            echo "File is not an image";
        }
    } else {
        echo "Upload error: " . $fileError;
    }

    try {
        require_once("./db.inc.php");
        $query = "INSERT INTO products (product_id, name, description, price, stock_quantity, category, created_at, updated_at, image) VALUES (?,?,?,?,?,?,?,?,?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$id, $name, $description, $price, $stock_quantity, $category, $current_time, $current_time, $newFileName]);
        $pdo = null;
        $stmt = null;

        header("Location: ../admin/Products.php");
        die();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        die("Query Failed" . $th->getMessage());
    }
} else {
    header("Location: ../admin/Products.php");
}

function generateProductId()
{
    $prefix = 'PRD';
    $datePart = date('Ymd');

    $micro = explode(' ', microtime());
    $microPart = substr(str_replace('.', '', $micro[0]), 0, 4);

    return $prefix . $datePart . '-' . strtoupper(bin2hex(random_bytes(2)));
}
