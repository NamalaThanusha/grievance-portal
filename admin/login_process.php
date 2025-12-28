<?php
session_start();
include("../db/config.php");

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM admins
          WHERE email='$email'
          AND password='$password'";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    $_SESSION['admin'] = $email;
    header("Location: dashboard.php");
} else {
    echo "Invalid admin credentials";
}
?>
