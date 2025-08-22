<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm-password"];
    $role = $_POST["role"];

    if ($password !== $confirm_password) {
        echo "<script>
                        alert('Signup Successfully');
                        setTimeout(function() {
                        window.location.href = '../index.php';
                         }, 500);
                    </script>";
    } else {
        try {
            require_once("./db.inc.php");
            $query = "INSERT INTO users (email_id,password,role) VALUES (?,?,?)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$email, password_hash($password, PASSWORD_BCRYPT), $role]);
            $pdo = null;
            $stmt = null;

            header("Location: ../signin.php");
            die();
        } catch (PDOException $th) {
            echo $th->getMessage();
            die("Query Failed" . $th->getMessage());
        }
    }
} else {
    header("../index.php");
}