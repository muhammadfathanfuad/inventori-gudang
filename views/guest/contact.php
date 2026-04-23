<?php
$base_path = '../../';
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>Contact</title>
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Contact</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Contact</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-11">
                            <div class="card">
                                <div class="card-body">
                                    <div class="tab-content">
                                        <form method="POST" action="../../controllers/userControllers.php" enctype="multipart/form-data">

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
                                                <div class="col-md-6 mb-3">
                                                    <label for="name" class="form-label">Name</label>
                                                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="email" class="form-label">Email Address</label>
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label for="subject" class="form-label">Subject</label>
                                                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter subject" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label for="message" class="form-label">Message</label>
                                                    <textarea class="form-control" id="message" name="message" rows="5" placeholder="Enter your message" required></textarea>
                                                </div>
                                            </div>

                                            <input type="hidden" name="action" value="contact_submit">

                                            <div class="text-end">
                                                <button type="submit" class="btn btn-success mt-2"><i class="ri-send-plane-line"></i> Send</button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- end settings content-->
                                </div> <!-- end card body -->
                            </div> <!-- end card -->
                        </div> <!-- end col -->

                </div> <!-- container -->

            </div> <!-- content -->

            <?php include 'footer.php'; ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <?php include '../../layouts/right-sidebar.php'; ?>

    <?php include '../../layouts/footer-scripts.php'; ?>

    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>

</body>

</html>
