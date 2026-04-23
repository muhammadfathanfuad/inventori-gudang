<?php
include '../../layouts/session.php';
include '../../controllers/userControllers.php';

// Set base path for assets
$base_path = '../../';

// Fetch logged-in user data
// session_start(); // Remove this line because session is already started in session.php
$user = getUserById($_SESSION['user_id']);
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>Profile</title>
    <?php include '../../layouts/title-meta.php'; ?>

    <?php include '../../layouts/head-css.php'; ?>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <?php include '../../layouts/menu.php'; ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Attex</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Profile</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Profile</h4>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-xl-4 col-lg-5">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-column align-items-center text-center">
                                        <img src="<?php echo $base_path; ?>assets/images/users/<?php echo !empty($user['gambar']) ? htmlspecialchars($user['gambar']) : 'avatar-2.jpg'; ?>" alt="User Avatar" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                                        <div class="mt-3">
                                            <h4><?php echo htmlspecialchars($user['username']); ?></h4>
                                            <p class="text-secondary mb-1"><?php echo htmlspecialchars($user['role_name']); ?></p>
                                            <p class="text-muted font-size-sm"><?php echo htmlspecialchars($user['email']); ?></p>
                                        </div>
                                    </div>
                                </div> <!-- end card-body -->
                            </div> <!-- end card -->

                        </div> <!-- end col-->

                        <div class="col-xl-8 col-lg-7">
                            <div class="card">
                                <div class="card-body">
                                    <div class="tab-content">
                                        <form method="POST" action="../../controllers/userControllers.php" enctype="multipart/form-data">
                                            <h5 class="mb-4 text-uppercase"><i class="ri-contacts-book-2-line me-1"></i> Personal Info</h5>

                                            <?php if (isset($_GET['success'])): ?>
                                                <div class="alert alert-success" role="alert">
                                                    <?php echo htmlspecialchars($_GET['success']); ?>
                                                </div>
                                            <?php elseif (isset($_GET['error'])): ?>
                                                <div class="alert alert-danger" role="alert">
                                                    <?php echo htmlspecialchars($_GET['error']); ?>
                                                </div>
                                            <?php endif; ?>

                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label for="gambar" class="form-label">Profile Image</label>
                                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="username" class="form-label">Username</label>
                                                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="useremail" class="form-label">Email Address</label>
                                                        <input type="email" class="form-control" id="useremail" name="email" placeholder="Enter email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                                    </div>
                                                </div> <!-- end col -->
                                            </div> <!-- end row -->

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="oldpassword" class="form-label">Old Password</label>
                                                        <input type="password" class="form-control" id="oldpassword" name="old_password" placeholder="Enter old password">
                                                    </div>
                                                </div> <!-- end col -->
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="newpassword" class="form-label">New Password</label>
                                                        <input type="password" class="form-control" id="newpassword" name="new_password" placeholder="Enter new password">
                                                    </div>
                                                </div> <!-- end col -->
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="confirmpassword" class="form-label">Confirm New Password</label>
                                                        <input type="password" class="form-control" id="confirmpassword" name="confirm_password" placeholder="Confirm new password">
                                                    </div>
                                                </div> <!-- end col -->
                                            </div> <!-- end row -->

                                            <input type="hidden" name="action" value="profile_update">
                                            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['id']); ?>">

                                            <div class="text-end">
                                                <button type="submit" class="btn btn-success mt-2"><i class="ri-save-line"></i> Save</button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- end settings content-->
                                </div> <!-- end card body -->
                            </div> <!-- end card -->
                        </div> <!-- end col -->
                    </div>
                    <!-- end row-->

                </div>
                <!-- container -->

            </div>
            <!-- content -->

            <?php include '../../layouts/footer.php'; ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <?php include '../../layouts/right-sidebar.php'; ?>

    <?php include '../../layouts/footer-scripts.php'; ?>

    <!-- Chart.js -->
    <script src="<?php echo $base_path; ?>assets/vendor/chart.js/chart.min.js"></script>

    <!-- Profile Demo App js -->
    <script src="<?php echo $base_path; ?>assets/js/pages/demo.profile.js"></script>

    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>

</body>

</html>
