<?php
// Set base path for assets
$base_path = '../../';

// Include session handling
require_once '../../layouts/session.php';

// Include barang keluar controllers
require_once '../../controllers/barangKeluarControllers.php';
require_once '../../controllers/barangcontrollers.php';

// Get all barang keluar
$barang_keluar_list = getAllBarangKeluar();
$barang_list = getAllBarang(); // For dropdown selection in forms
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>Manajemen Barang Keluar | Inventory System</title>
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
                                        <li class="breadcrumb-item active">Manajemen Barang Keluar</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Manajemen Barang Keluar</h4>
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
                                            echo 'Barang keluar berhasil ditambahkan!';
                                            break;
                                        case 'updated':
                                            echo 'Barang keluar berhasil diupdate!';
                                            break;
                                        case 'deleted':
                                            echo 'Barang keluar berhasil dihapus!';
                                            break;
                                    }
                                    ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php
                                    switch ($_GET['error']) {
                                        case 'insufficient_stock':
                                            echo 'Stok barang tidak mencukupi!';
                                            break;
                                        default:
                                            echo 'Terjadi kesalahan!';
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
                                            <h4 class="header-title">Daftar Barang Keluar</h4>
                                            <p class="text-muted fs-14">Kelola data barang keluar di sistem inventory</p>
                                        </div>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-barang-keluar-modal">
                                            <i class="ri-add-line me-1"></i> Tambah Barang Keluar
                                        </button>
                                    </div>

                                    <table id="barang-keluar-datatable" class="table table-striped dt-responsive nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>Nama Barang</th>
                                                <th>Jumlah</th>
                                                <th>Tanggal Keluar</th>
                                                <th>Deskripsi</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($barang_keluar_list as $barang_keluar): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($barang_keluar['nama_barang']); ?></td>
                                                    <td><?php echo htmlspecialchars($barang_keluar['jumlah']); ?></td>
                                                    <td><?php echo htmlspecialchars($barang_keluar['tanggal_keluar']); ?></td>
                                                    <td><?php echo htmlspecialchars($barang_keluar['keterangan']); ?></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#update-barang-keluar-modal"
                                                            data-id="<?php echo $barang_keluar['id']; ?>"
                                                            data-barang-id="<?php echo $barang_keluar['id_barang']; ?>"
                                                            data-barang-nama="<?php echo htmlspecialchars($barang_keluar['nama_barang']); ?>"
                                                            data-jumlah="<?php echo htmlspecialchars($barang_keluar['jumlah']); ?>"
                                                            data-tanggal-keluar="<?php echo htmlspecialchars($barang_keluar['tanggal_keluar']); ?>"
                                                            data-deskripsi="<?php echo htmlspecialchars($barang_keluar['keterangan']); ?>">
                                                            <i class="ri-pencil-line"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger ms-1"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#delete-barang-keluar-modal"
                                                            data-id="<?php echo $barang_keluar['id']; ?>"
                                                            data-nama="<?php echo htmlspecialchars($barang_keluar['nama_barang']); ?>">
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

                    <!-- Add Barang Keluar Modal -->
                    <div id="add-barang-keluar-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="add-barang-keluar-modalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="add-barang-keluar-modalLabel">Tambah Barang Keluar</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="../../controllers/barangKeluarControllers.php">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="create">
                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                        <div class="mb-3">
                                            <label for="add-barang-id" class="form-label">Nama Barang</label>
                                            <select class="form-select" id="add-barang-id" name="id_barang" required data-toggle="select2">
                                                <option value="">Pilih Barang</option>
                                                <?php foreach ($barang_list as $barang): ?>
                                                    <option value="<?php echo $barang['id']; ?>" data-stok="<?php echo $barang['jumlah_stok']; ?>">
                                                        <?php echo htmlspecialchars($barang['nama_barang']); ?> (Stok: <?php echo $barang['jumlah_stok']; ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-jumlah" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control" id="add-jumlah" name="jumlah" required min="1">
                                            <small class="text-muted" id="stok-info"></small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-tanggal-keluar" class="form-label">Tanggal Keluar</label>
                                            <input type="date" class="form-control" id="add-tanggal-keluar" name="tanggal_keluar" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="add-deskripsi" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" id="add-deskripsi" name="deskripsi" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Tambah Barang Keluar</button>
                                    </div>
                                </form>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

                    <!-- Update Barang Keluar Modal -->
                    <div id="update-barang-keluar-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="update-barang-keluar-modalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="update-barang-keluar-modalLabel">Update Barang Keluar</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="../../controllers/barangKeluarControllers.php">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" id="update-id">
                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                        <div class="mb-3">
                                            <label for="update-barang-nama" class="form-label">Nama Barang</label>
                                            <input type="text" class="form-control" id="update-barang-nama" readonly>
                                            <input type="hidden" name="id_barang" id="update-barang-id">
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-jumlah" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control" id="update-jumlah" name="jumlah" required min="1">
                                            <small class="text-muted" id="update-stok-info"></small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-tanggal-keluar" class="form-label">Tanggal Keluar</label>
                                            <input type="date" class="form-control" id="update-tanggal-keluar" name="tanggal_keluar" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-deskripsi" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" id="update-deskripsi" name="deskripsi" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Update Barang Keluar</button>
                                    </div>
                                </form>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

                    <!-- Delete Barang Keluar Modal -->
                    <div id="delete-barang-keluar-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="delete-barang-keluar-modalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content modal-filled bg-danger">
                                <div class="modal-body p-4">
                                    <div class="text-center">
                                        <i class="ri-close-circle-line h1"></i>
                                        <h4 class="mt-2">Hapus Barang Keluar</h4>
                                        <p class="mt-3">Apakah Anda yakin ingin menghapus data barang keluar <strong id="delete-nama"></strong>?</p>
                                        <form method="POST" action="../../controllers/barangKeluarControllers.php">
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
            $('#barang-keluar-datatable').DataTable({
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

            // Show stock info when barang is selected
            $('#add-barang-id, #update-barang-id').on('change', function() {
                const selectedOption = $(this).find('option:selected');
                const stok = selectedOption.data('stok');
                const infoElement = $(this).closest('.modal-body').find('[id$="-stok-info"]');

                if (stok !== undefined) {
                    infoElement.text(`Stok tersedia: ${stok}`);
                    $(this).closest('.modal-body').find('input[name="jumlah"]').attr('max', stok);
                } else {
                    infoElement.text('');
                    $(this).closest('.modal-body').find('input[name="jumlah"]').removeAttr('max');
                }
            });

            // Re-initialize Select2 when modals are shown
            $('#add-barang-keluar-modal, #update-barang-keluar-modal').on('shown.bs.modal', function() {
                $(this).find('select[data-toggle="select2"]').each(function() {
                    initSelect2(this, $(this).closest('.modal'));
                });
            });

            // Update Barang Keluar Modal
            $('#update-barang-keluar-modal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const modal = $(this);

                modal.find('#update-id').val(button.data('id'));
                modal.find('#update-barang-id').val(button.data('barang-id'));
                modal.find('#update-barang-nama').val(button.data('barang-nama'));
                modal.find('#update-jumlah').val(button.data('jumlah'));
                modal.find('#update-tanggal-keluar').val(button.data('tanggal-keluar'));
                modal.find('#update-deskripsi').val(button.data('deskripsi'));

                // Trigger change event to show stock info
                // modal.find('#update-barang-id').trigger('change'); // no longer needed
            });

            // Delete Barang Keluar Modal
            $('#delete-barang-keluar-modal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const modal = $(this);

                modal.find('#delete-id').val(button.data('id'));
                modal.find('#delete-nama').text(button.data('nama'));
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);

            // Set default date to today
            const today = new Date().toISOString().split('T')[0];
            $('#add-tanggal-keluar').val(today);
        });
    </script>

</body>

</html>