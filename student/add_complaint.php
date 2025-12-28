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
    <title>Submit Complaint</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-primary shadow">
    <span class="navbar-brand ml-3">Submit Complaint</span>
    <a href="dashboard.php" class="btn btn-light btn-sm mr-3">Back</a>
</nav>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-body">

            <form method="POST" action="save_complaint.php">
                <div class="form-group">
                    <label>Category</label>
                    <input class="form-control" name="category" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" name="description" rows="4" required></textarea>
                </div>

                <button class="btn btn-primary">
                    Submit Complaint
                </button>
            </form>

        </div>
    </div>
</div>

<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/sb-admin-2.min.js"></script>

</body>
</html>
