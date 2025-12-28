<?php
session_start();

if (!isset($_SESSION['student_register'])) {
    header("Location: login.php");
    exit;
}
include("../db/config.php");

$register_number = $_SESSION['student_register'];

$q = "SELECT id FROM students WHERE register_number='$register_number'";
$r = mysqli_query($conn, $q);
$student = mysqli_fetch_assoc($r);

$student_id = $student['id'];

$category = $_POST['category'];
$description = $_POST['description'];

$query = "INSERT INTO complaints (student_id, category, description)
          VALUES ('$student_id', '$category', '$description')";

mysqli_query($conn, $query);

echo "Complaint submitted successfully!";
