<?php
session_start();
require('connect.php');
$con = connectdb();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo "<script>alert('Please fill both email and password');</script>";
        exit();
    }

    $query = "SELECT * FROM admistrator_details WHERE email_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        echo "<pre>";
        print_r($_POST);
        echo "</pre>";
        echo "<pre>";
        print_r($row);
        echo "</pre>";

        if ($password==$row['passward']) {

            $_SESSION['Admin_name'] = $row['name'];
            $_SESSION['admin_id'] = $row['id'];
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Invalid password.');</script>";
            header("Location: index.php");
        }
    } else {
        echo "<script>alert('User not found.');</script>";
        header("Location: index.php");
    }
}
?>
