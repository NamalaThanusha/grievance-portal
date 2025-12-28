<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>College Grievance Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

    <!-- SB Admin -->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <span class="navbar-brand ml-3">
        <i class="fas fa-university mr-2"></i>
        College Grievance System
    </span>
</nav>

<!-- MAIN CONTENT -->
<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg">
                <div class="card-body text-center p-5">

                    <h2 class="text-primary mb-3">
                        Welcome to College Grievance Management System
                    </h2>

                    <p class="text-muted mb-4">
                        A secure platform for students to raise grievances and for administrators
                        to review and resolve them efficiently.
                    </p>

                    <div class="row mt-4">

                        <!-- STUDENT SECTION -->
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-primary shadow-sm h-100">
                                <div class="card-body">
                                    <i class="fas fa-user-graduate fa-3x text-primary mb-3"></i>
                                    <h5 class="mb-3">Student Portal</h5>

                                    <a href="student/login.php" class="btn btn-primary btn-block mb-2">
                                        Student Login
                                    </a>

                                    <a href="student/register.php" class="btn btn-outline-primary btn-block">
                                        Student Registration
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- ADMIN SECTION -->
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-danger shadow-sm h-100">
                                <div class="card-body">
                                    <i class="fas fa-user-shield fa-3x text-danger mb-3"></i>
                                    <h5 class="mb-3">Admin Portal</h5>

                                    <a href="admin/login.php" class="btn btn-danger btn-block">
                                        Admin Login
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<!-- FOOTER -->
<footer class="text-center text-muted mt-5 mb-3">
    © <?php echo date("Y"); ?> College Grievance Management System
</footer>

<!-- JS -->
<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/sb-admin-2.min.js"></script>

</body>
</html>
