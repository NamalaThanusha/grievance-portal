<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-7 col-md-9">
            <div class="card shadow-lg my-5">
                <div class="card-body p-4">

                    <h4 class="text-center text-gray-900 mb-4">Student Registration</h4>

                    <form method="POST" action="register_process.php">
                        <input class="form-control mb-3" name="name" placeholder="Full Name" required>
                        <input class="form-control mb-3" name="register_number" placeholder="Register Number" required>
                        <input class="form-control mb-3" name="email" placeholder="Email" required>
                        <input type="password" class="form-control mb-3" name="password" placeholder="Password" required>

                        <button class="btn btn-primary btn-block">
                            Register
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/sb-admin-2.min.js"></script>

</body>
</html>
