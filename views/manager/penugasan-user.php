<?php
include '../../layouts/session.php';
require_once '../../controllers/userControllers.php';
require_once '../../controllers/tugaskaryawancontrollers.php';
require_once '../../controllers/barangfunctions.php';
// Set base path for assets
$base_path = '../../';
// Ambil semua tugas karyawan
$tasks = getAllTugasKaryawan();
$employeeTaskHistory = getEmployeeTaskHistoryWithNoOngoing();

// Ambil semua user sesuai role manager (kecuali manager dan superadmin)
$users = getUsers(2); // 2 adalah role_id untuk manager

// Ambil semua barang untuk dropdown
$barang_list = getAllBarang();
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>Penugasan User</title>
    <?php include '../../layouts/title-meta.php'; ?>

    <?php include '../../layouts/head-css.php'; ?>
    <link href="<?php echo $base_path; ?>assets/css/penugasan-user.css" rel="stylesheet" type="text/css" />
    <!-- Datatables css -->
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-fixedcolumns-bs5/css/fixedColumns.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-fixedheader-bs5/css/fixedHeader.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $base_path; ?>assets/vendor/datatables.net-select-bs5/css/select.bootstrap5.min.css" rel="stylesheet" type="text/css" />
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
                                        <li class="breadcrumb-item active">Starter</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Starter</h4>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Employee Assignment Form</h4>
                                    <p class="text-muted fs-14">
                                        customize assignments to employees in the system
                                    </p>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <form method="POST" action="../../controllers/tugaskaryawancontrollers.php">
                                                <input type="hidden" name="action" value="create">
                                                <input type="hidden" name="assigned_by" value="<?php echo $_SESSION['user_id']; ?>">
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
                                                    <label for="message" class="form-label">Message</label>
                                                    <input type="text" id="message" name="message" class="form-control" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="tanggal_penugasan" class="form-label">Tanggal Penugasan</label>
                                                    <input class="form-control" id="tanggal_penugasan" type="date" name="tanggal_penugasan" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="deadline" class="form-label">Deadline</label>
                                                    <input class="form-control" id="deadline" type="date" name="deadline" required>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Submit</button>
                                                </div>
                                            </form>
                                        </div> <!-- end col -->
                                    </div>
                                    <div class="row">

                                    </div>
                                    <!-- end row-->
                                </div> <!-- end card-body -->
                            </div> <!-- end card -->
                        </div><!-- end col -->

                        <div class="col-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">employee task history</h4>
                                    <p class="text-muted fs-14">List of history all task employee in the system</p>
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="table-responsive-sm ">
                                                <table id="scroll-vertical-datatable" class="table table-striped table-centered mb-0 ">
                                                    <thead>
                                                        <tr>
                                                            <th>Nama User</th>
                                                            <th>Status</th>
                                                            <th>Penugasan Selesai</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($employeeTaskHistory as $task): ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($task['nama_user']); ?></td>
                                                                <td><?php echo htmlspecialchars($task['status']); ?></td>
                                                                <td><?php echo htmlspecialchars($task['last_deadline']); ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div> <!-- end table-responsive-->

                                        </div>

                                    </div>
                                    <div class="row">

                                    </div>
                                    <!-- end row-->
                                </div> <!-- end card-body -->
                            </div> <!-- end card -->
                        </div><!-- end col -->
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
    <!-- Datatable Demo Aapp js -->
    <script src="<?php echo $base_path; ?>assets/js/pages/demo.datatable-init.js"></script>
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
                initSelect2(this);
            });
        });
    </script>

</body>

</html>