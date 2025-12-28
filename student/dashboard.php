<?php
session_start();
if (!isset($_SESSION['student_register'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-primary shadow">
    <span class="navbar-brand ml-3">College Grievance – Student</span>
    <a href="../logout.php" class="btn btn-danger btn-sm mr-3">Logout</a>
</nav>

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-body">
            <h4>Welcome, <?= $_SESSION['student_register']; ?></h4>
            <p class="text-muted">Submit and track your grievances</p>

            <a href="add_complaint.php" class="btn btn-primary">
                Submit New Complaint
            </a>
        </div>
    </div>

</div>

<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/sb-admin-2.min.js"></script>

</body>
</html>
