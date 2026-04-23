<?php
$base_path = '../../';
require_once '../../controllers/userControllers.php';
require_once '../../controllers/tugaskaryawancontrollers.php';


$notifications = getUserNotifications();

$groupedTasks = getAllTugasKaryawan();
$employeeTaskHistory = getEmployeeTaskHistoryWithNoOngoing();
$groupedDetailedTasks = getGroupedDetailedTugasKaryawan();

// Ambil semua user sesuai role manager (kecuali manager dan superadmin)
$users = getUsers(2); // 2 adalah role_id untuk manager

// Ambil semua barang untuk dropdown
require_once '../../controllers/barangfunctions.php';
$barang_list = getAllBarang();
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>User Page</title>
    <?php include '../../layouts/title-meta.php'; ?>
    <!-- Datatables css -->
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-fixedcolumns-bs5/css/fixedColumns.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-fixedheader-bs5/css/fixedHeader.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-select-bs5/css/select.bootstrap5.min.css" rel="stylesheet" type="text/css" />

    <?php include '../../layouts/head-css.php'; ?>
    <link href="<?php echo $base_path; ?>assets/css/penugasan-user.css" rel="stylesheet" type="text/css" />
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
                                        <li class="breadcrumb-item active">User</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Starter</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Success/Error Messages -->
                    <?php if (isset($_GET['success'])): ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <?php
                                    echo htmlspecialchars($_GET['success']);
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
                                    <h4 class="header-title">Task Management</h4>
                                    <p class="text-muted fs-14">
                                        List of all task employe in the system.
                                    </p>
                                    <div class="table-responsive-sm">
                                        <table id="alternative-page-datatable" class="table table-striped dt-responsive w-100">
                                            <thead>
                                                <tr>
                                                    <th>Nama User</th>
                                                    <th>Nama Barang</th>
                                                    <th>Status</th>
                                                    <th>Pesan</th>
                                                    <th>Ditugaskan Oleh</th>
                                                    <th>Tanggal Penugasan</th>
                                                    <th>Deadline</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>


                                            <tbody>
                                                <?php foreach ($groupedDetailedTasks as $task): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($task['nama_user'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($task['nama_barang'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($task['statuses'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($task['messages'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($task['assigned_bys'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($task['tanggal_penugasan'] ?? ''); ?></td>
                                                        <td><?php echo htmlspecialchars($task['deadline'] ?? ''); ?></td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#update-karyawan-modal"
                                                                data-id_user="<?php echo htmlspecialchars($task['id_user'] ?? ''); ?>"
                                                                data-id_users="<?php echo htmlspecialchars($task['id_user'] ?? ''); ?>"
                                                                data-id_barangs="<?php echo htmlspecialchars($task['id_barang'] ?? ''); ?>"
                                                                data-nama_user="<?php echo htmlspecialchars($task['nama_user'] ?? ''); ?>"
                                                                data-nama_barang="<?php echo htmlspecialchars($task['nama_barang'] ?? ''); ?>"
                                                                data-statuses="<?php echo htmlspecialchars($task['statuses'] ?? ''); ?>"
                                                                data-messages="<?php echo htmlspecialchars($task['messages'] ?? ''); ?>"
                                                                data-assigned_bys="<?php echo htmlspecialchars($task['assigned_bys'] ?? ''); ?>"
                                                                data-tanggal_penugasan="<?php echo htmlspecialchars($task['tanggal_penugasan'] ?? ''); ?>"
                                                                data-deadline="<?php echo htmlspecialchars($task['deadline'] ?? ''); ?>">
                                                                <i class="ri-pencil-line"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#delete-karyawan-modal"
                                                                data-task_id="<?php echo htmlspecialchars($task['id_user']); ?>"
                                                                data-id_user="<?php echo htmlspecialchars($task['id_user']); ?>"
                                                                data-tanggal_penugasan="<?php echo htmlspecialchars($task['tanggal_penugasan']); ?>"
                                                                data-deadline="<?php echo htmlspecialchars($task['deadline']); ?>"
                                                                data-nama_user="<?php echo htmlspecialchars($task['nama_user'] ?? ''); ?>">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div> <!-- end row-->
                    <!-- Update Karyawan Modal -->
                    <div id="update-karyawan-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="update-karyawan-modalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="update-karyawan-modalLabel">Update Task</h4>
                                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="../../controllers/tugaskaryawancontrollers.php">
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" id="update-id-user">

                                        <div class="mb-3">
                                            <label for="add-id-karyawan" class="form-label">Nama karyawan</label>
                                            <select class="form-select" id="add-id-karyawan" name="id_user[]" required data-toggle="select2" multiple>
                                                <option value="">Pilih karyawan</option>
                                                <?php foreach ($users as $user): ?>
                                                    <option value="<?php echo $user['id']; ?>">
                                                        <?php echo htmlspecialchars($user['username']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="add-id-barang" class="form-label">Id barang</label>
                                            <select class="form-select" id="add-id-barang" name="id_barang[]" required data-toggle="select2" multiple>
                                                <option value="">Pilih Barang</option>
                                                <?php foreach ($barang_list as $barang): ?>
                                                    <option value="<?php echo $barang['id']; ?>">
                                                        <?php echo htmlspecialchars($barang['nama_barang']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-status" class="form-label">Status</label>
                                            <input type="text" class="form-control" id="update-status" name="status" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-message" class="form-label">Message</label>
                                            <textarea class="form-control" id="update-message" name="message" rows="3" required></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-assigned-bys" class="form-label">Assigned By</label>
                                            <input type="text" class="form-control" id="update-assigned-bys" name="assigned_by" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-tanggal-penugasan" class="form-label">Tanggal Penugasan</label>
                                            <input type="date" class="form-control" id="update-tanggal-penugasan" name="tanggal_penugasan" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="update-deadline" class="form-label">Deadline</label>
                                            <input type="date" class="form-control" id="update-deadline" name="deadline" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Update Task</button>
                                    </div>
                                </form>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

                    <!-- Delete Karyawan Modal -->
                    <div id="delete-karyawan-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="delete-karyawan-modalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content modal-filled bg-danger">
                                <div class="modal-body p-4">
                                    <div class="text-center">
                                        <i class="ri-close-circle-line h1"></i>
                                        <h4 class="mt-2">Hapus Task</h4>
                                        <p class="mt-3">Apakah Anda yakin ingin menghapus task untuk <strong id="delete-nama-user"></strong>?</p>
                                        <form method="POST" action="../../controllers/tugaskaryawancontrollers.php">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id_user" id="delete-id-user-user">
                                            <input type="hidden" name="tanggal_penugasan" id="delete-tanggal-penugasan">
                                            <input type="hidden" name="deadline" id="delete-deadline">
                                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-outline-light">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h4 class="header-title">User Management</h4>
                                            <p class="text-muted fs-14">List of all users in the system</p>
                                        </div>
                                    </div>

                                    <div class="table-responsive-sm fixed-height-3rows">
                                        <table class="table table-striped table-centered mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Username</th>
                                                    <th>Email</th>
                                                    <th>Role</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($users as $user): ?>
                                                    <tr>
                                                        <td class="table-user">
                                                            <?php echo htmlspecialchars($user['username']); ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                        <td>
                                                            <?php
                                                            switch ($user['role_id']) {
                                                                case 3:
                                                                    echo '<span class="badge bg-success">Karyawan</span>';
                                                                    break;
                                                                case 4:
                                                                    echo '<span class="badge bg-secondary">Guest</span>';
                                                                    break;
                                                                default:
                                                                    echo '<span class="badge bg-primary">Unknown</span>';
                                                            }
                                                            ?>
                                                        </td>

                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div> <!-- end table-responsive-->

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h4 class="header-title">employee task history</h4>
                                            <p class="text-muted fs-14">List of history all task employee in the system</p>
                                        </div>
                                    </div>

                                    <div class="table-responsive-sm fixed-height-3rows">
                                        <table id="employee-task-history" class="table table-striped table-centered mb-0" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Nama User</th>
                                                    <th>Status</th>
                                                    <th>Tanggal selesai</th>
                                                    <th>Jumlah Penugasan selesai</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($employeeTaskHistory as $task): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($task['nama_user']); ?></td>
                                                        <td><?php echo htmlspecialchars($task['status']); ?></td>
                                                        <td><?php echo htmlspecialchars($task['last_deadline']); ?></td>
                                                        <td><?php echo htmlspecialchars($task['jumlah_selesai']); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div> <!-- end table-responsive-->

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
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

    <?php include 'right-sidebar.php'; ?>

    <?php include '../../layouts/footer-scripts.php'; ?>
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
    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 with configuration
            function initSelect2(element, parent) {
                $(element).select2({
                    dropdownParent: parent || $('body'),
                    width: '100%',
                    placeholder: 'Cari dan pilih...',
                    allowClear: true,
                    dropdownCssClass: 'select2-dropdown',
                    templateSelection: function(data, container) {
                        // Add white text color for selected items
                        $(container).css('color', 'black');
                        return data.text;
                    }
                });
            }

            // Initialize Select2 for dropdowns with data-toggle="select2"
            $('[data-toggle="select2"]').each(function() {
                initSelect2(this, $(this).closest('.modal'));
            });
        });

        // Update Karyawan Modal
        document.getElementById('update-karyawan-modal').addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const idUser = button.getAttribute('data-id_user');
            const namaUser = button.getAttribute('data-nama_user');
            const namaBarang = button.getAttribute('data-nama_barang');
            const statuses = button.getAttribute('data-statuses');
            const messages = button.getAttribute('data-messages');
            const assignedBys = button.getAttribute('data-assigned_bys');
            const tanggalPenugasan = button.getAttribute('data-tanggal_penugasan');
            const deadline = button.getAttribute('data-deadline');

            document.getElementById('update-id-user').value = idUser;

            // Set selected options for nama user dropdown by value (multiple)
            const namaUserSelect = $('#add-id-karyawan');
            const idUsers = button.getAttribute('data-id_users');
            let userIdsArray = [];
            if (idUsers) {
                userIdsArray = idUsers.split(',').map(id => id.trim());
            }
            namaUserSelect.val(userIdsArray).trigger('change');

            // Set selected options for nama barang dropdown by value (multiple)
            const namaBarangSelect = $('#add-id-barang');
            const idBarangs = button.getAttribute('data-id_barangs');
            let barangIdsArray = [];
            if (idBarangs) {
                barangIdsArray = idBarangs.split(',').map(id => id.trim());
            }
            namaBarangSelect.val(barangIdsArray).trigger('change');

            // Set other input fields with default values
            $('#update-status').val(statuses);
            $('#update-message').val(messages);
            $('#update-assigned-bys').val(assignedBys);
            $('#update-tanggal-penugasan').val(tanggalPenugasan);
            $('#update-deadline').val(deadline);
        });

        // Delete Karyawan Modal
        document.getElementById('delete-karyawan-modal').addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const taskId = button.getAttribute('data-task_id');
            const namaUser = button.getAttribute('data-nama_user') || '';
            const tanggalPenugasan = button.getAttribute('data-tanggal_penugasan') || '';
            const deadline = button.getAttribute('data-deadline') || '';
            const idUser = button.getAttribute('data-id_user') || '';

            document.getElementById('delete-id-user-user').value = idUser;
            document.getElementById('delete-tanggal-penugasan').value = tanggalPenugasan;
            document.getElementById('delete-deadline').value = deadline;
            document.getElementById('delete-nama-user').textContent = namaUser;
        });

        // Auto-hide success alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

</body>

</html>