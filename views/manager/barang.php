<?php
// Set base path for assets
$base_path = '../../';

// Include session handling
require_once '../../layouts/session.php';

// Include barang controllers
require_once '../../controllers/barangcontrollers.php';

// Get all barang
$barang_list = getAllBarang();

$notifications = getBarangNotifications();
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
                                            <p class="text-muted fs-14">Kelola data barang di sistem inventory</p>
                                        </div>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-barang-modal">
                                            <i class="ri-add-line me-1"></i> Tambah Barang
                                        </button>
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
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($barang_list as $barang): ?>
                                                <tr>
                                                    <td>
                                                        <a data-bs-toggle="offcanvas" href="#offcanvasRight" aria-controls="offcanvasRight"
                                                            data-nama="<?php echo htmlspecialchars($barang['nama_barang']); ?>"
                                                            data-deskripsi="<?php echo htmlspecialchars($barang['deskripsi']); ?>"
                                                            data-kategori="<?php echo htmlspecialchars($barang['kategori']); ?>"
                                                            data-stok="<?php echo htmlspecialchars($barang['jumlah_stok']); ?>"
                                                            data-harga="<?php echo $barang['harga_satuan']; ?>"
                                                            data-lokasi="<?php echo htmlspecialchars($barang['lokasi']); ?>"
                                                            data-status="<?php echo htmlspecialchars($barang['status']); ?>"
                                                            data-created_by="<?php echo htmlspecialchars($barang['created_by']); ?>">
                                                            <img src="<?php echo $base_path . $barang['gambar']; ?>"
                                                                alt="<?php echo htmlspecialchars($barang['nama_barang']); ?>"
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
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#update-barang-modal"
                                                            data-id="<?php echo $barang['id']; ?>"
                                                            data-nama="<?php echo htmlspecialchars($barang['nama_barang']); ?>"
                                                            data-deskripsi="<?php echo htmlspecialchars($barang['deskripsi']); ?>"
                                                            data-kategori="<?php echo htmlspecialchars($barang['kategori']); ?>"
                                                            data-stok="<?php echo htmlspecialchars($barang['jumlah_stok']); ?>"
                                                            data-harga="<?php echo $barang['harga_satuan']; ?>"
                                                            data-lokasi="<?php echo htmlspecialchars($barang['lokasi']); ?>"
                                                            data-status="<?php echo htmlspecialchars($barang['status']); ?>">
                                                            <i class="ri-pencil-line"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger ms-1"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#delete-barang-modal"
                                                            data-id="<?php echo $barang['id']; ?>"
                                                            data-nama="<?php echo htmlspecialchars($barang['nama_barang']); ?>"
                                                            data-tugas-aktif="<?php echo $barang['tugas_aktif_count'] ?? 0; ?>">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </td>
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
                                            <th>Created_by</th>
                                            <td id="detail-created"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> <!-- end offcanvas-->

                    <!-- Add Barang Modal -->
                    <div id="add-barang-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="add-barang-modalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="add-barang-modalLabel">Tambah Barang Baru</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="../../controllers/barangcontrollers.php" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="create">
                                        <!-- Add created_by from session -->
                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                        <div class="mb-3">
                                            <label for="add-gambar" class="form-label">Gambar Barang</label>
                                            <input type="file" class="form-control" id="add-gambar" name="gambar" accept="image/*" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-nama" class="form-label">Nama Barang</label>
                                            <input type="text" class="form-control" id="add-nama" name="nama_barang" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-deskripsi" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" id="add-deskripsi" name="deskripsi" rows="3" required></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-kategori" class="form-label">Kategori</label>
                                            <input type="text" class="form-control" id="add-kategori" name="kategori" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-stok" class="form-label">Jumlah Stok</label>
                                            <input type="number" class="form-control" id="add-stok" name="jumlah_stok" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-harga" class="form-label">Harga Satuan</label>
                                            <input type="number" class="form-control" id="add-harga" name="harga_satuan" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-lokasi" class="form-label">Lokasi</label>
                                            <input type="text" class="form-control" id="add-lokasi" name="lokasi" required>
                                        </div>

                                        <!-- <div class="mb-3">
                                            <label for="add-status" class="form-label">Status</label>
                                            <input type="text" class="form-control" id="add-status" name="status" required>
                                        </div> -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Tambah Barang</button>
                                    </div>
                                </form>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

                    <!-- Update Barang Modal -->
                    <div id="update-barang-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="update-barang-modalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="update-barang-modalLabel">Update Barang</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="../../controllers/barangcontrollers.php" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" id="update-id">
                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                        <div class="mb-3">
                                            <label for="update-gambar" class="form-label">Gambar Barang</label>
                                            <input type="file" class="form-control" id="update-gambar" name="gambar" accept="image/*">
                                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-nama" class="form-label">Nama Barang</label>
                                            <input type="text" class="form-control" id="update-nama" name="nama_barang" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-deskripsi" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" id="update-deskripsi" name="deskripsi" rows="3" required></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-kategori" class="form-label">Kategori</label>
                                            <input type="text" class="form-control" id="update-kategori" name="kategori" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-stok" class="form-label">Jumlah Stok</label>
                                            <input type="number" class="form-control" id="update-stok" name="jumlah_stok" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-harga" class="form-label">Harga Satuan</label>
                                            <input type="number" class="form-control" id="update-harga" name="harga_satuan" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-lokasi" class="form-label">Lokasi</label>
                                            <input type="text" class="form-control" id="update-lokasi" name="lokasi" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-status" class="form-label">Status</label>
                                            <input type="text" class="form-control" id="update-status" name="status" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Update Barang</button>
                                    </div>
                                </form>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

                    <!-- Delete Barang Modal -->
                    <div id="delete-barang-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="delete-barang-modalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content modal-filled bg-danger">
                                <div class="modal-body p-4">
                                    <div class="text-center">
                                        <i class="ri-close-circle-line h1"></i>
                                        <h4 class="mt-2">Hapus Barang</h4>
                                        <p class="mt-3">Apakah Anda yakin ingin menghapus barang <strong id="delete-nama"></strong>?</p>
                                        <div id="delete-barang-warning"></div>
                                        <form method="POST" action="../../controllers/barangcontrollers.php">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" id="delete-id">
                                            <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">
                                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-outline-light">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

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
                modal.find('#update-nama').val(button.data('nama'));
                modal.find('#update-deskripsi').val(button.data('deskripsi'));
                modal.find('#update-kategori').val(button.data('kategori'));
                modal.find('#update-stok').val(button.data('stok'));
                modal.find('#update-harga').val(button.data('harga'));
                modal.find('#update-lokasi').val(button.data('lokasi'));
                modal.find('#update-status').val(button.data('status'));
            });

            // Delete Barang Modal
            $('#delete-barang-modal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const modal = $(this);
                const tugasAktif = parseInt(button.data('tugas-aktif')) || 0;

                modal.find('#delete-id').val(button.data('id'));
                modal.find('#delete-nama').text(button.data('nama'));

                if (tugasAktif > 0) {
                    modal.find('#delete-barang-warning').html(`<div class="alert alert-warning mt-2 text-start" style="font-size: 0.9em;"><strong>Perhatian!</strong> Barang ini sedang ditugaskan kepada ${tugasAktif} karyawan. Menghapus barang ini juga akan menghapus/membatalkan data penugasan mereka.</div>`);
                } else {
                    modal.find('#delete-barang-warning').empty();
                }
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
                $('#detail-harga').text(link.data('harga'));
                $('#detail-lokasi').text(link.data('lokasi'));
                $('#detail-status').text(link.data('status'));
                $('#detail-created').text(link.data('created_by'));
            });
        });
    </script>

</body>

</html>