<?php
$base_path = '../../';
require_once '../../controllers/authcontrollers.php';

$message = '';
$show_form = false;
$token = $_GET['token'] ?? '';

if (!$token) {
    $message = "Invalid or missing token.";
} else {
    // Check token validity
    if (isset($_SESSION['password_reset']) &&
        $_SESSION['password_reset']['token'] === $token &&
        $_SESSION['password_reset']['expiry'] >= time()) {
        $show_form = true;
    } else {
        $message = "Invalid or expired token.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($password) || empty($confirm_password)) {
        $message = "Please fill in all password fields.";
        $show_form = true;
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $show_form = true;
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
        $show_form = true;
    } else {
        // Update password in database
        $email = $_SESSION['password_reset']['email'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        global $pdo;
        $sql = "UPDATE users SET password = :password WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $updated = $stmt->execute(['password' => $hashed_password, 'email' => $email]);

        if ($updated) {
            // Clear reset session data
            unset($_SESSION['password_reset']);
            // Redirect to login with success message
            $_SESSION['flash_message'] = "Password has been reset successfully. Please login.";
            header("Location: auth-login.php");
            exit;
        } else {
            $message = "Failed to update password. Please try again.";
            $show_form = true;
        }
    }
}
?>

<?php include '../../layouts/main.php'; ?>

<head>
    <title>Reset Password | Attex - Bootstrap 5 Admin & Dashboard Template</title>
    <?php include  '../../layouts/title-meta.php'; ?>
    <?php include  '../../layouts/head-css.php'; ?>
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
                                <h4 class="text-dark-50 text-center mt-0 fw-bold">Reset Password</h4>
                                <p class="text-muted mb-4"><?php echo htmlspecialchars($message); ?></p>
                            </div>

                            <?php if ($show_form): ?>
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="password" class="form-label">New Password</label>
                                    <input class="form-control" type="password" id="password" name="password" required placeholder="Enter new password">
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                                    <input class="form-control" type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm new password">
                                </div>
                                <div class="mb-0 text-center">
                                    <button class="btn btn-primary" type="submit">Reset Password</button>
                                </div>
                            </form>
                            <?php else: ?>
                            <div class="mb-0 text-center">
                                <a href="auth-login.php" class="btn btn-primary">Back to Login</a>
                                <a href="auth-recoverpw.php" class="btn btn-secondary ms-2">Try Again</a>
                            </div>
                            <?php endif; ?>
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
