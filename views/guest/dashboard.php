<?php
// Set base path for assets
$base_path = '../../';

// Include barang controllers
require_once '../../controllers/barangcontrollers.php';
require_once '../../controllers/tugaskaryawancontrollers.php';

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

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h4 class="header-title">Daftar Barang</h4>
                                        </div>
                                    </div>

                                    <table id="barang-datatable" class="table table-striped dt-responsive nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>Gambar</th>
                                                <th>Nama Barang</th>
                                                <th>Kategori</th>
                                                <th>Jumlah Stok</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($barang_list as $barang): ?>
                                                <tr>
                                                    <td>
                                                        <a data-bs-toggle="offcanvas" href="#offcanvasRight" aria-controls="offcanvasRight"
                                                            data-nama="<?php echo htmlspecialchars($barang['nama_barang'] ?? ''); ?>"
                                                            data-deskripsi="<?php echo htmlspecialchars($barang['deskripsi'] ?? ''); ?>"
                                                            data-kategori="<?php echo htmlspecialchars($barang['kategori'] ?? ''); ?>"
                                                            data-stok="<?php echo htmlspecialchars($barang['jumlah_stok'] ?? ''); ?>"
                                                            data-status="<?php echo htmlspecialchars($barang['status'] ?? ''); ?>"
                                                            data-supplier="<?php echo htmlspecialchars($barang['supplier'] ?? ''); ?>">
                                                            <img src="<?php echo $base_path . $barang['gambar']; ?>"
                                                                alt="<?php echo htmlspecialchars($barang['nama_barang'] ?? ''); ?>"
                                                                class="rounded" style="width: 48px;">
                                                        </a>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($barang['nama_barang']); ?></td>
                                                    <!-- <td><?php //echo htmlspecialchars($barang['deskripsi']); 
                                                                ?></td> -->
                                                    <td><?php echo htmlspecialchars($barang['kategori']); ?></td>
                                                    <td>
                                                        <?php
                                                        $stock_class = '';
                                                        $stock_badge = '';
                                                        switch ($barang['status']) {
                                                            case 'low_stock':
                                                                $stock_class = 'text-warning';
                                                                $stock_badge = '<span class="badge bg-warning-subtle text-warning ms-1">Stok Menipis</span>';
                                                                break;
                                                            case 'sold_out':
                                                                $stock_class = 'text-danger';
                                                                $stock_badge = '<span class="badge bg-danger-subtle text-danger ms-1">Habis</span>';
                                                                break;
                                                            case 'expired':
                                                                $stock_class = 'text-danger';
                                                                $stock_badge = '<span class="badge bg-danger-subtle text-danger ms-1">Kadaluarsa</span>';
                                                                break;
                                                        }
                                                        ?>
                                                        <span class="<?php echo $stock_class; ?>"><?php echo htmlspecialchars($barang['jumlah_stok']); ?></span>
                                                        <?php echo $stock_badge; ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($barang['status']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div> <!-- end row-->

                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                        <div class="offcanvas-header">
                            <h5 id="offcanvasRightLabel">Detail Barang</h5>
                            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div class="text-center mb-3">
                                <img id="detail-gambar" src="" alt="Gambar Barang" class="img-fluid rounded" style="max-width: 200px;">
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th>Nama Barang</th>
                                            <td id="detail-nama"></td>
                                        </tr>
                                        <tr>
                                            <th>Deskripsi</th>
                                            <td id="detail-deskripsi"></td>
                                        </tr>
                                        <tr>
                                            <th>Kategori</th>
                                            <td id="detail-kategori"></td>
                                        </tr>
                                        <tr>
                                            <th>Jumlah Stok</th>
                                            <td id="detail-stok"></td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td id="detail-status"></td>
                                        </tr>
                                        <tr>
                                            <th>Supplier</th>
                                            <td id="detail-supplier"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> <!-- end offcanvas-->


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
            // Initialize DataTable
            $('#barang-datatable').DataTable({
                responsive: true
            });

            // Handle offcanvas detail view
            $('a[data-bs-toggle="offcanvas"]').on('click', function(e) {
                const link = $(this);
                const img = link.find('img');

                $('#detail-gambar').attr('src', img.attr('src'));
                $('#detail-nama').text(link.data('nama'));
                $('#detail-deskripsi').text(link.data('deskripsi'));
                $('#detail-kategori').text(link.data('kategori'));
                $('#detail-stok').text(link.data('stok'));
                $('#detail-status').text(link.data('status'));
                $('#detail-supplier').text(link.data('supplier') || 'N/A');
            });
        });
    </script>

</body>

</html>