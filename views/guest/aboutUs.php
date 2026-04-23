<?php
$base_path = '../../';
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>About Us</title>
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Guest</a></li>
                                        <li class="breadcrumb-item active">About Us</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row justify-content-center">
                                        <div class="col-md-8 ">
                                            <div class="text-center">
                                                <h3 class="mt-3">About Us</h3>
                                                <p class="text-muted mt-3">Selamat datang di website warehouse inventory!</p>

                                                <a href="contact.php"><button type="button" class="btn btn-success mt-2"><i class="ri-mail-line me-1"></i> Hubungi Kami</button></a>
                                            </div>
                                        </div><!-- end col -->
                                    </div><!-- end row -->

                                    <div class="row pt-5">
                                        <div class="col-lg-10 offset-lg-1 text-start">
                                            <p>Kami adalah platform yang dirancang untuk membantu pengelolaan inventaris barang dan manajemen tugas karyawan secara efektif dan efisien. Dengan teknologi yang kami kembangkan, kami menyediakan solusi yang terintegrasi untuk mempermudah proses pencatatan barang masuk dan keluar, serta monitoring tugas-tugas karyawan dalam satu dashboard yang mudah digunakan.</p>

                                            <h5>Misi kami</h5>
                                            <ul>
                                                <li>Memberikan kemudahan dalam pengelolaan stok barang dengan akurasi data yang tinggi.</li>
                                                <li>Meningkatkan produktivitas dan transparansi dalam penugasan dan pelacakan tugas karyawan.</li>
                                                <li>Mendukung pengambilan keputusan cepat dan tepat dengan dashboard analitik komprehensif.</li>
                                            </ul>

                                            <h5>Visi kami</h5>
                                            <p>Menjadi sistem manajemen inventaris dan tugas karyawan terdepan yang diandalkan oleh bisnis dan organisasi di berbagai bidang usaha.</p>

                                            <h5>Nilai-nilai kami</h5>
                                            <ul>
                                                <li>Inovasi: Terus berinovasi untuk memberikan fitur yang relevan dan membantu.</li>
                                                <li>Keandalan: Menyajikan data yang akurat dan sistem yang stabil.</li>
                                                <li>Kemudahan: Fokus pada pengalaman pengguna yang sederhana dan intuitif.</li>
                                                <li>Kolaborasi: Mendorong kerja sama tim lewat manajemen tugas yang transparan.</li>
                                            </ul>

                                            <p>Kami berkomitmen untuk mendukung kesuksesan Anda dengan menyediakan alat yang tepat agar bisnis Anda dapat berjalan lebih efisien dan terorganisir.</p>
                                        </div>
                                    </div>
                                    <!-- end row -->
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <!-- container -->

            </div> <!-- content -->

            <?php include '../../layouts/footer.php'; ?>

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