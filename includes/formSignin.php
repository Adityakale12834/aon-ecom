<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    try {
        require_once("./db.inc.php");
        $query = "SELECT * FROM users WHERE email_id = :email_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(["email_id" => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        // echo "". var_dump($user). "";
        if (!empty($user)) {
            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["email"] = $user["email_id"];

                if ($user['role'] == 'admin') {
                    echo "<script>
                        alert('Login Successfully');
                        setTimeout(function() {
                        window.location.href = '../admin/dashboard.php';
                         }, 500);
                    </script>";
                    die();
                }
                echo "<script>
                        alert('Login Successfully');
                        setTimeout(function() {
                        window.location.href = '../HomePage.php';
                         }, 500);
                    </script>";
                die();
            } else {
                echo "<script>
                        alert('Incorrect Password');
                        setTimeout(function() {
                        window.location.href = '../signin.php';
                        }, 500);
                    </script>";

                die();
            }
        } else {
            echo "<script>
                    alert('User Not Found');
                    setTimeout(function() {
                        window.location.href = './signin.php';
                    }, 500);
                </script>";
            die();
        }
    } catch (PDOException $e) {
        echo "Exception Occured At Login" . $e->getMessage();
        die("Error Occured at Login" . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
}