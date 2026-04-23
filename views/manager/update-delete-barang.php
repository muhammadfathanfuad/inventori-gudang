<?php
// Set base path for assets
$base_path = '../../';
require_once '../../controllers/barangcontrollers.php';

// Get all barang
$barang_list = getAllBarang();
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>Manajemen Barang | Inventory System</title>
    <?php include '../../layouts/title-meta.php'; ?>
    <!-- Datatables css -->
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                        <li class="breadcrumb-item active">Manajemen Barang</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Manajemen Barang</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Success/Error Messages -->
                    <?php if (isset($_GET['success'])): ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <?php
                                    switch ($_GET['success']) {
                                        case 'created':
                                            echo 'Barang berhasil ditambahkan!';
                                            break;
                                        case 'updated':
                                            echo 'Barang berhasil diupdate!';
                                            break;
                                        case 'deleted':
                                            echo 'Barang berhasil dihapus!';
                                            break;
                                    }
                                    ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                             <h4 class="header-title">Manajemen Barang</h4>
                                             <p class="text-muted fs-14">Kelola data barang di sistem inventory</p>
                                         </div>
                                     </div>

                                     <div class="table-responsive">
                                         <table id="barang-datatable" class="table table-striped dt-responsive nowrap w-100">
                                             <thead>
                                                 <tr>
                                                     <th>Gambar</th>
                                                     <th>Nama Barang</th>
                                                     <th>Kategori</th>
                                                     <th>Jumlah Stok</th>
                                                     <th>Harga Satuan</th>
                                                     <th>Tanggal Masuk</th>
                                                     <th>Tanggal Kadaluarsa</th>
                                                     <th>Status</th>
                                                 </tr>
                                             </thead>
                                             <tbody>
                                                 <?php foreach ($barang_list as $barang): ?>
                                                     <tr>
                                                         <td>
                                                             <img src="<?php echo $base_path . $barang['gambar']; ?>" alt="<?php echo htmlspecialchars($barang['nama_barang']); ?>" class="rounded" style="width: 48px;">
                                                         </td>
                                                         <td><?php echo htmlspecialchars($barang['nama_barang']); ?></td>
                                                         <td><?php echo htmlspecialchars($barang['kategori']); ?></td>
                                                         <td class="text-center">
                                                            <?php
                                                                $stok = htmlspecialchars($barang['jumlah_stok']);
                                                                if ($stok > 100) {
                                                                    echo '<span class="badge bg-success">' . $stok . '</span>';
                                                                } elseif ($stok > 20) {
                                                                    echo '<span class="badge bg-warning">' . $stok . '</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-danger">' . $stok . '</span>';
                                                                }
                                                            ?>
                                                         </td>
                                                         <td>Rp. <?php echo number_format($barang['harga_satuan'], 0, ',', '.'); ?></td>
                                                         <td><?php echo htmlspecialchars($barang['tanggal_masuk']); ?></td>
                                                         <td><?php echo htmlspecialchars($barang['tanggal_kadaluarsa']); ?></td>
                                                         <td>
                                                            <?php
                                                                $tanggal_kadaluarsa = strtotime($barang['tanggal_kadaluarsa']);
                                                                $sekarang = time();

                                                                if ($tanggal_kadaluarsa < $sekarang) {
                                                                    echo '<span class="badge bg-danger">Kadaluarsa</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-success">Aktif</span>';
                                                                }
                                                            ?>
                                                         </td>
                                                     </tr>
                                                 <?php endforeach; ?>
                                             </tbody>
                                         </table>
                                     </div> <!-- end card body-->
                                 </div> <!-- end card -->
                             </div><!-- end col-->
                         </div> <!-- end row-->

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

    <!-- Datatables js -->
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>

    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable with improved options
            $('#barang-datatable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                order: [[5, 'desc']], // Sort by tanggal_masuk by default
                language: {
                    paginate: {
                        previous: "<i class='ri-arrow-left-s-line'>",
                        next: "<i class='ri-arrow-right-s-line'>"
                    }
                },
                drawCallback: function() {
                    $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
                }
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>

</body>

</html>