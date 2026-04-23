<?php include '../../layouts/session.php'; ?>
<?php
$base_path = '../../';
require_once '../../controllers/barangcontrollers.php';
require_once '../../controllers/barangmasukcontrollers.php';
require_once '../../controllers/barangKeluarControllers.php';
require_once __DIR__ . '/../../controllers/karyawancontrollers.php';

$userId = $_SESSION['user_id'] ?? null;
// Fetch barang list for dropdowns
$barang_list = $userId ? getBarangByUserId($userId) : [];

$tasks = [];
if ($userId) {
    $tasks = getTaskCardsForUser($userId);
}
// Handle notifications from query params
$notification = '';
$notification_type = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'barang_not_found':
            $notification = 'Barang yang dimasukkan belum terdaftar. Silakan tambah barang terlebih dahulu.';
            $notification_type = 'danger';
            break;
        case 'insufficient_stock':
            $notification = 'Stok barang tidak mencukupi untuk barang keluar.';
            $notification_type = 'danger';
            break;
        default:
            $notification = 'Terjadi kesalahan.';
            $notification_type = 'danger';
    }
} elseif (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'created':
            $notification = 'Data berhasil ditambahkan.';
            $notification_type = 'success';
            break;
        case 'updated':
            $notification = 'Data berhasil diperbarui.';
            $notification_type = 'success';
            break;
        case 'deleted':
            $notification = 'Data berhasil dihapus.';
            $notification_type = 'success';
            break;
    }
}
?>

<?php include '../../layouts/main.php'; ?>

<head>
    <title>Form Manajemen Barang | Inventory System</title>
    <?php include '../../layouts/title-meta.php'; ?>
    <?php include '../../layouts/head-css.php'; ?>
    <!-- Datatables css -->
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-fixedcolumns-bs5/css/fixedColumns.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-fixedheader-bs5/css/fixedHeader.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-select-bs5/css/select.bootstrap5.min.css" rel="stylesheet" type="text/css" />
</head>

<body>
    <div class="wrapper">
        <?php include 'menu.php'; ?>
        <div class="content-page">
            <div class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                        <li class="breadcrumb-item active">Form Manajemen Barang</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Form Barang Masuk</h4>
                            </div>
                        </div>
                    </div>

                    <?php if ($notification): ?>
                        <div class="alert alert-<?php echo $notification_type; ?> alert-dismissible fade show" role="alert">
                            <?php echo $notification; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <!-- Eksperimen start -->
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">

                                    <form method="POST" action="../../controllers/barangmasukcontrollers.php">
                                        <input type="hidden" name="action" value="create">
                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                        <div class="mb-3">
                                            <label for="id_barang_masuk" class="form-label">Pilih Barang</label>
                                            <select class="form-select" id="id_barang_masuk" name="id_barang" required data-toggle="select2">
                                                <option value="">-- Pilih Barang --</option>
                                                <?php foreach ($barang_list as $barang): ?>
                                                    <option value="<?php echo $barang['id']; ?>"><?php echo htmlspecialchars($barang['nama_barang']); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="jumlah_masuk" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control" id="jumlah_masuk" name="jumlah" min="1" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                                            <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa (Optional)</label>
                                            <input type="date" class="form-control" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa">
                                        </div>
                                        <!-- Removed Status Rusak field as it does not exist in database -->
                                        <div class="mb-3">
                                            <label for="supplier" class="form-label">Supplier</label>
                                            <input type="text" class="form-control" id="supplier" name="supplier" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="keterangan" class="form-label">Keterangan</label>
                                            <textarea class="form-control" id="keterangan" name="keterangan" rows="2"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Tambah Barang Masuk</button>
                                    </form>
                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">On progres</h4>

                                    <table id="scroll-vertical-datatable" class="table table-striped dt-responsive nowrap w-100">
                                        <thead>
                                            <tr>
                                                <th>Tugas</th>
                                                <th>Deadline</th>
                                                <th>Message</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $onProgresTasks = getTugasByUserIdAndStatus($userId, 'on progres');
                                            if (count($onProgresTasks) > 0) {
                                                foreach ($onProgresTasks as $task) {
                                                    echo '<tr>';
                                                    echo '<td>' . htmlspecialchars($task['nama_barang']) . '</td>';
                                                    echo '<td>' . htmlspecialchars($task['deadline']) . '</td>';
                                                    echo '<td>' . htmlspecialchars($task['message']) . '</td>';
                                                    echo '</tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="4">No tasks in progress.</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>

                </div> <!-- container -->
            </div> <!-- content -->

            <?php include '../../layouts/footer.php'; ?>
        </div>
    </div>

    <?php include '../../layouts/right-sidebar.php'; ?>
    <?php include '../../layouts/footer-scripts.php'; ?>

    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>
    <!-- Datatables js -->
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-fixedcolumns-bs5/js/fixedColumns.bootstrap5.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/datatables.net-select/js/dataTables.select.min.js"></script>

    <!-- Datatable Demo Aapp js -->
    <script src="<?php echo $base_path; ?>assets/js/pages/demo.datatable-init.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);

        $(document).ready(function() {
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

            // Initialize Select2 for all dropdowns
            $('[data-toggle="select2"]').each(function() {
                initSelect2(this);
            });

            // Re-initialize Select2 when tabs are shown
            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                var target = $(e.target).attr("href"); // activated tab
                $(target).find('select[data-toggle="select2"]').each(function() {
                    initSelect2(this);
                });
            });
        });
    </script>
</body>

</html>