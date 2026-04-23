<?php
// Set base path for assets
$base_path = '../../';

// Include session handling
require_once '../../layouts/session.php';

// Include barang controllers
require_once '../../controllers/barangcontrollers.php';
require_once '../../controllers/tugaskaryawancontrollers.php';

// Get all barang
$barang_list = getAllBarang();

// Get assigned barang IDs for current user
$assigned_barang_ids = getAssignedBarangIdsByUser($_SESSION['user_id']);

?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>Manajemen Barang | Inventory System</title>
    <?php include '../../layouts/title-meta.php'; ?>
    <!-- Datatables css -->
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <?php include '../../layouts/head-css.php'; ?>

    <!-- <style>
        #barang-datatable th,
        #barang-datatable td {
            white-space: normal !important;
            /* Izinkan teks membungkus */
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 150px;
            /* Contoh, sesuaikan maksimal lebar kolom */
            vertical-align: top;
        }
    </style> -->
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

                    <!-- Notifications -->
                    <?php if (!empty($notifications)): ?>
                        <div class="row">
                            <div class="col-12">
                                <?php foreach ($notifications as $notification): ?>
                                    <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
                                        <?php echo $notification['message']; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h4 class="header-title">Daftar Barang</h4>
                                        </div>
                                        <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-barang-modal">
                                            <i class="ri-add-line me-1"></i> Tambah Barang
                                        </button> -->
                                    </div>

                                    <table id="barang-datatable" class="table table-striped dt-responsive nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>Gambar</th>
                                                <th>Nama Barang</th>
                                                <!-- <th>Deskripsi</th> -->
                                                <th>Kategori</th>
                                                <th>Jumlah Stok</th>
                                                <!-- <th>Harga Satuan</th> -->
                                                <th>Lokasi</th>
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
                                                            data-harga="<?php echo $barang['harga_satuan'] ?? ''; ?>"
                                                            data-lokasi="<?php echo htmlspecialchars($barang['lokasi'] ?? ''); ?>"
                                                            data-status="<?php echo htmlspecialchars($barang['status'] ?? ''); ?>"
                                                            data-tanggal-masuk="<?php echo htmlspecialchars($barang['tanggal_masuk'] ?? ''); ?>"
                                                            data-tanggal-kadaluarsa="<?php echo htmlspecialchars($barang['tanggal_kadaluarsa'] ?? ''); ?>"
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
                                                    <!-- <td>Rp <?php //echo number_format($barang['harga_satuan'], 0, ',', '.'); 
                                                                ?></td> -->
                                                    <td><?php echo htmlspecialchars($barang['lokasi']); ?></td>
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
                                            <th>Harga Satuan</th>
                                            <td id="detail-harga"></td>
                                        </tr>
                                        <tr>
                                            <th>Lokasi</th>
                                            <td id="detail-lokasi"></td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td id="detail-status"></td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Masuk</th>
                                            <td id="detail-tanggal-masuk"></td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Kadaluarsa</th>
                                            <td id="detail-tanggal-kadaluarsa"></td>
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

            // Update Barang Modal
            $('#update-barang-modal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const modal = $(this);

                modal.find('#update-id').val(button.data('id'));
                modal.find('#update-barang-masuk-id').val(button.data('barang-masuk-id'));
                modal.find('#update-nama').val(button.data('nama'));
                modal.find('#update-deskripsi').val(button.data('deskripsi'));
                modal.find('#update-kategori').val(button.data('kategori'));
                modal.find('#update-stok').val(button.data('stok'));
                modal.find('#update-harga').val(button.data('harga'));
                modal.find('#update-lokasi').val(button.data('lokasi'));
                modal.find('#update-status').val(button.data('status'));
            });


            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);

            // Handle offcanvas detail view
            $('a[data-bs-toggle="offcanvas"]').on('click', function(e) {
                const link = $(this);
                const img = link.find('img');

                $('#detail-gambar').attr('src', img.attr('src'));
                $('#detail-nama').text(link.data('nama'));
                $('#detail-deskripsi').text(link.data('deskripsi'));
                $('#detail-kategori').text(link.data('kategori'));
                $('#detail-stok').text(link.data('stok'));
                // Format harga as Rupiah currency
                const harga = link.data('harga');
                const formattedHarga = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }).format(harga);

                $('#detail-harga').text(formattedHarga);
                $('#detail-lokasi').text(link.data('lokasi'));
                $('#detail-status').text(link.data('status'));
                $('#detail-tanggal-masuk').text(link.data('tanggal-masuk') || 'N/A');
                $('#detail-tanggal-kadaluarsa').text(link.data('tanggal-kadaluarsa') || 'N/A');
                $('#detail-supplier').text(link.data('supplier') || 'N/A');
                $('#detail-created').text(link.data('created_by') || 'N/A');
            });
        });
    </script>

</body>

</html>