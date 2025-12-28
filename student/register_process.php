<?php
include("../db/config.php");

$name = trim($_POST['name']);
$register_number = trim($_POST['register_number']);
$password = trim($_POST['password']);

$query = "INSERT INTO students (name, register_number, password)
          VALUES ('$name', '$register_number', '$password')";

if (mysqli_query($conn, $query)) {
    echo "Registration successful. <a href='login.php'>Login here</a>";
} else {
    echo "Registration failed. Register number may already exist.";
}
?>
