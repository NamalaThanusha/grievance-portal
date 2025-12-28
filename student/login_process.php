<?php
session_start();
include("../db/config.php");

$register_number = trim($_POST['register_number']);
$password = trim($_POST['password']);

$query = "SELECT id FROM students
          WHERE register_number='$register_number'
          AND password='$password'";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) == 1) {
    $_SESSION['student_register'] = $register_number;
    header("Location: dashboard.php");
    exit;
} else {
    echo "Invalid register number or password";
}
?>
