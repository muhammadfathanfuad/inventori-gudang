<?php
// Set base path for assets
$base_path = '../../';

// Include session handling
require_once '../../layouts/session.php';

// Include barang masuk controllers
require_once '../../controllers/barangmasukcontrollers.php';
require_once '../../controllers/barangcontrollers.php';

// Get all barang masuk
$barang_masuk_list = getAllBarangMasuk();
$barang_list = getAllBarang(); // For dropdown selection in forms
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>Manajemen Barang Masuk | Inventory System</title>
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
                                        <li class="breadcrumb-item active">Manajemen Barang Masuk</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Manajemen Barang Masuk</h4>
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
                                            echo 'Barang masuk berhasil ditambahkan!';
                                            break;
                                        case 'updated':
                                            echo 'Barang masuk berhasil diupdate!';
                                            break;
                                        case 'deleted':
                                            echo 'Barang masuk berhasil dihapus!';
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
                                            <h4 class="header-title">Daftar Barang Masuk</h4>
                                            <p class="text-muted fs-14">Kelola data barang masuk di sistem inventory</p>
                                        </div>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-barang-masuk-modal">
                                            <i class="ri-add-line me-1"></i> Tambah Barang Masuk
                                        </button>
                                    </div>

                                    <table id="barang-masuk-datatable" class="table table-striped dt-responsive nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>Nama Barang</th>
                                                <th>Jumlah</th>
                                                <th>Tanggal Masuk</th>
                                                <th>Tanggal Kadaluarsa</th>
                                                <th>Supplier</th>
                                                <th>Keterangan</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($barang_masuk_list as $barang_masuk): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($barang_masuk['nama_barang']); ?></td>
                                                    <td><?php echo htmlspecialchars($barang_masuk['jumlah']); ?></td>
                                                    <td><?php echo htmlspecialchars($barang_masuk['tanggal_masuk']); ?></td>
                                                    <td><?php echo htmlspecialchars($barang_masuk['tanggal_kadaluarsa'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($barang_masuk['supplier'] ?? ''); ?></td>
                                                    <td><?php echo htmlspecialchars($barang_masuk['keterangan'] ?? ''); ?></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#update-barang-masuk-modal"
                                                            data-id="<?php echo $barang_masuk['id']; ?>"
                                                            data-id-barang="<?php echo $barang_masuk['id_barang']; ?>"
                                                            data-barang-nama="<?php echo htmlspecialchars($barang_masuk['nama_barang']); ?>"
                                                            data-jumlah="<?php echo htmlspecialchars($barang_masuk['jumlah'] ?? ''); ?>"
                                                            data-tanggal-masuk="<?php echo htmlspecialchars($barang_masuk['tanggal_masuk'] ?? ''); ?>"
                                                            data-tanggal-kadaluarsa="<?php echo htmlspecialchars($barang_masuk['tanggal_kadaluarsa'] ?? ''); ?>"
                                                            data-supplier="<?php echo htmlspecialchars($barang_masuk['supplier'] ?? ''); ?>"
                                                            data-keterangan="<?php echo htmlspecialchars($barang_masuk['keterangan'] ?? ''); ?>">
                                                            <i class="ri-pencil-line"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger ms-1"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#delete-barang-masuk-modal"
                                                            data-id="<?php echo $barang_masuk['id']; ?>"
                                                            data-nama="<?php echo htmlspecialchars($barang_masuk['nama_barang']); ?>">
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

                    <!-- Add Barang Masuk Modal -->
                    <div id="add-barang-masuk-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="add-barang-masuk-modalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="add-barang-masuk-modalLabel">Tambah Barang Masuk</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="../../controllers/barangmasukcontrollers.php">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="create">
                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                        <div class="mb-3">
                                            <label for="add-id-barang" class="form-label">Nama Barang</label>
                                            <select class="form-select" id="add-id-barang" name="id_barang" required data-toggle="select2">
                                                <option value="">Pilih Barang</option>
                                                <?php foreach ($barang_list as $barang): ?>
                                                    <option value="<?php echo $barang['id']; ?>">
                                                        <?php echo htmlspecialchars($barang['nama_barang']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-jumlah" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control" id="add-jumlah" name="jumlah" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-tanggal-masuk" class="form-label">Tanggal Masuk</label>
                                            <input type="date" class="form-control" id="add-tanggal-masuk" name="tanggal_masuk" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-tanggal-kadaluarsa" class="form-label">Tanggal Kadaluarsa <small class="text-muted">(Opsional)</small></label>
                                            <input type="date" class="form-control" id="add-tanggal-kadaluarsa" name="tanggal_kadaluarsa">
                                        </div>

                                        <!-- Removed Status Rusak field as it does not exist in database -->

                                        <div class="mb-3">
                                            <label for="add-supplier" class="form-label">Supplier</label>
                                            <input type="text" class="form-control" id="add-supplier" name="supplier" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-keterangan" class="form-label">Keterangan</label>
                                            <textarea class="form-control" id="add-keterangan" name="keterangan" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Tambah Barang Masuk</button>
                                    </div>
                                </form>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

                    <!-- Update Barang Masuk Modal -->
                    <div id="update-barang-masuk-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="update-barang-masuk-modalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="update-barang-masuk-modalLabel">Update Barang Masuk</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="../../controllers/barangmasukcontrollers.php">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" id="update-id">
                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                        <div class="mb-3">
                                            <label for="update-barang-nama" class="form-label">Nama Barang</label>
                                            <input type="text" class="form-control" id="update-barang-nama" readonly>
                                            <input type="hidden" name="id_barang" id="update-id-barang">
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-jumlah" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control" id="update-jumlah" name="jumlah" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-tanggal-masuk" class="form-label">Tanggal Masuk</label>
                                            <input type="date" class="form-control" id="update-tanggal-masuk" name="tanggal_masuk" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-tanggal-kadaluarsa" class="form-label">Tanggal Kadaluarsa <small class="text-muted">(Opsional)</small></label>
                                            <input type="date" class="form-control" id="update-tanggal-kadaluarsa" name="tanggal_kadaluarsa">
                                        </div>

                                        <!-- Removed Status Rusak field as it does not exist in database -->

                                        <div class="mb-3">
                                            <label for="update-supplier" class="form-label">Supplier</label>
                                            <input type="text" class="form-control" id="update-supplier" name="supplier" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-keterangan" class="form-label">Keterangan</label>
                                            <textarea class="form-control" id="update-keterangan" name="keterangan" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Update Barang Masuk</button>
                                    </div>
                                </form>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

                    <!-- Delete Barang Masuk Modal -->
                    <div id="delete-barang-masuk-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="delete-barang-masuk-modalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content modal-filled bg-danger">
                                <div class="modal-body p-4">
                                    <div class="text-center">
                                        <i class="ri-close-circle-line h1"></i>
                                        <h4 class="mt-2">Hapus Barang Masuk</h4>
                                        <p class="mt-3">Apakah Anda yakin ingin menghapus data barang masuk <strong id="delete-nama"></strong>?</p>
                                        <form method="POST" action="../../controllers/barangmasukcontrollers.php">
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
            $('#barang-masuk-datatable').DataTable({
                responsive: true
            });

            // Initialize Select2 with configuration
            function initSelect2(element, parent) {
                $(element).select2({
                    // theme: 'bootstrap-5',
                    dropdownParent: parent || $('body'),
                    width: '100%',
                    placeholder: 'Cari dan pilih barang...',
                    allowClear: true,
                    dropdownCssClass: 'select2-dropdown'
                });
            }

            // Initialize Select2 for main page dropdowns
            $('[data-toggle="select2"]').each(function() {
                initSelect2(this);
            });

            // Re-initialize Select2 when modals are shown
            $('#add-barang-masuk-modal, #update-barang-masuk-modal').on('shown.bs.modal', function() {
                $(this).find('select[data-toggle="select2"]').each(function() {
                    initSelect2(this, $(this).closest('.modal'));
                });
            });

            // Update Barang Masuk Modal
            $('#update-barang-masuk-modal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const modal = $(this);

                modal.find('#update-id').val(button.data('id'));
                modal.find('#update-id-barang').val(button.data('id-barang'));
                modal.find('#update-barang-nama').val(button.data('barang-nama'));
                modal.find('#update-jumlah').val(button.data('jumlah'));
                modal.find('#update-tanggal-masuk').val(button.data('tanggal-masuk'));
                modal.find('#update-tanggal-kadaluarsa').val(button.data('tanggal-kadaluarsa'));
                modal.find('#update-supplier').val(button.data('supplier'));
                modal.find('#update-keterangan').val(button.data('keterangan'));
                // Removed setting status-rusak as it does not exist in database
                // modal.find('#update-status-rusak').val(button.data('status-rusak'));
            });

            // Delete Barang Masuk Modal
            $('#delete-barang-masuk-modal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const modal = $(this);

                modal.find('#delete-id').val(button.data('id'));
                modal.find('#delete-nama').text(button.data('nama'));
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>

</body>

</html>