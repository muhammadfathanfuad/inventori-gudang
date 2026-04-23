<?php
require_once __DIR__ . '/../../controllers/authcontrollers.php';

// Remove session_start() here to avoid "session already started" error

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = forgotPassword($email);
    } else {
        $message = "Please enter a valid email address.";
    }

    // Store message in session and redirect to login page
    $_SESSION['flash_message'] = $message;
    header("Location: auth-login.php");
    exit;
}
?>

<?php include '../../layouts/main.php'; ?>

<head>
    <title>Password Recovery Result | Attex - Bootstrap 5 Admin & Dashboard Template</title>
    <?php include '../../layouts/title-meta.php'; ?>
    <?php include '../../layouts/head-css.php'; ?>
</head>

<body class="authentication-bg">

    <?php include '../../layouts/background.php'; ?>

    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5 position-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-4 col-lg-5">
                    <div class="card">
                        <div class="card-header py-4 text-center bg-primary">
                            <a href="index.php">
                                <span><img src="../../assets/images/logo-light.png" alt=""></span>
                            </a>
                        </div>

                        <div class="card-body p-4">
                            <div class="text-center w-75 m-auto">
                                <h4 class="text-dark-50 text-center mt-0 fw-bold">Password Recovery</h4>
                                <p class="text-muted mb-4"><?php echo htmlspecialchars($message); ?></p>
                            </div>

                            <div class="mb-0 text-center">
                                <a href="auth-login.php" class="btn btn-primary">Back to Login</a>
                                <a href="auth-recoverpw.php" class="btn btn-secondary ms-2">Try Again</a>
                            </div>
                        </div> <!-- end card-body-->
                    </div>
                    <!-- end card -->

                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <p class="text-muted bg-body">Back to <a href="auth-login.php" class="text-muted ms-1 link-offset-3 text-decoration-underline"><b>Log In</b></a></p>
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->

                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

    <footer class="footer footer-alt fw-medium">
        <span class="bg-body">
            <script>
                document.write(new Date().getFullYear())
            </script> © Attex - Coderthemes.com
        </span>
    </footer>
    <?php include '../../layouts/footer-scripts.php'; ?>

    <!-- App js -->
    <script src="../../assets/js/app.min.js"></script>

</body>

</html>
