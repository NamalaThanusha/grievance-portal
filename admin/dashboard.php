<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("../db/config.php");

$query = "
SELECT complaints.id, students.name, students.register_number,
       complaints.category, complaints.description, complaints.status
FROM complaints
JOIN students ON complaints.student_id = students.id
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap 4 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

    <!-- SB Admin 2 CSS -->
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">

<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand navbar-dark bg-primary shadow">
    <span class="navbar-brand ml-3">College Grievance – Admin</span>

    <ul class="navbar-nav ml-auto mr-3">
        <li class="nav-item">
            <a class="btn btn-danger btn-sm" href="../logout.php">Logout</a>
        </li>
    </ul>
</nav>

<!-- MAIN CONTENT -->
<div class="container-fluid mt-4">

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h6 class="m-0 font-weight-bold text-white">Student Complaints</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>Student Name</th>
                            <th>Register No</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['register_number']; ?></td>
                            <td><?= $row['category']; ?></td>
                            <td><?= $row['description']; ?></td>
                            <td>
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php } else { ?>
                                    <span class="badge badge-success">Resolved</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'Pending') { ?>
                                    <a href="update_status.php?id=<?= $row['id']; ?>" 
                                       class="btn btn-success btn-sm">
                                        Resolve
                                    </a>
                                <?php } else { ?>
                                    ✔
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>

<!-- JS -->
<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/sb-admin-2.min.js"></script>

</body>
</html>
