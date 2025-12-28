<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
include("../db/config.php");

$complaint_id = $_GET['id'];

$query = "UPDATE complaints 
          SET status = 'Resolved' 
          WHERE id = $complaint_id";

mysqli_query($conn, $query);

header("Location: dashboard.php");
?>
