<?php
include '../../layouts/session.php';
// Set base path for assets
$base_path = '../../';

require_once __DIR__ . '/../../controllers/karyawancontrollers.php';

$userId = $_SESSION['user_id'] ?? null;

// Handle POST request to update task status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id']) && isset($_POST['action'])) {
    $taskId = intval($_POST['task_id']);
    $action = $_POST['action'];
    if ($action === 'accept') {
        handleUpdateTaskStatusRequest($userId, $taskId);
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=accepted");
        exit;
    } elseif ($action === 'reject') {
        handleRejectTaskStatusRequest($userId, $taskId);
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=rejected");
        exit;
    } elseif ($action === 'complete') {
        handleCompleteTaskStatusRequest($userId, $taskId);
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=completed");
        exit;
    }
}

$tasks = [];
if ($userId) {
    $tasks = getTaskCardsForUser($userId);
}

// Notification messages
$notificationMessage = '';
$notificationType = '';

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'accepted':
            $notificationMessage = 'Tugas berhasil diterima.';
            $notificationType = 'success';
            break;
        case 'rejected':
            $notificationMessage = 'Tugas berhasil ditolak.';
            $notificationType = 'warning';
            break;
    }
}
?>
<?php include '../../layouts/main.php'; ?>


<head>
    <title>Starter Page | Attex - Bootstrap 5 Admin & Dashboard Template</title>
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
    <!-- Begin page -->
    <div class="wrapper">

        <?php include 'menu.php'; ?>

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
                                <h4 class="page-title">Penugasan</h4>
                            </div>
                        </div>
                    </div>
                    <!-- Notifications -->
                    <?php if (!empty($notificationMessage)): ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-<?php echo $notificationType; ?> alert-dismissible fade show" role="alert">
                                    <?php echo $notificationMessage; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="row">
                        <?php if (count($tasks) > 0): ?>
                            <?php foreach ($tasks as $task): ?>
                                <div class="col-xl-6 col-lg-6" id="task-card-<?php echo $task['id']; ?>">
                                    <div class="card d-block">
                                        <div class="card-body">
                                            <div class="clearfix"></div>
                                            <h4>New Task</h4>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <!-- assignee -->
                                                    <p class="mt-2 mb-1 text-muted">Assigned To</p>
                                                    <div class="d-flex align-items-start">
                                                        <div class="w-100">
                                                            <h5 class="mt-1">
                                                                <?php echo htmlspecialchars($task['nama_user']); ?>
                                                            </h5>
                                                        </div>
                                                    </div>
                                                    <!-- end assignee -->
                                                </div>
                                                <!-- end col -->

                                                <div class="col-md-4">
                                                    <!-- start due date -->
                                                    <p class="mt-2 mb-1 text-muted">ID barang</p>
                                                    <div class="d-flex align-items-start">
                                                        <i class="ri-briefcase-line fs-18 text-success me-1"></i>
                                                        <div class="w-100">
                                                            <h5 class="mt-1">
                                                                <?php echo htmlspecialchars($task['nama_barang']); ?>
                                                            </h5>
                                                        </div>
                                                    </div>
                                                    <!-- end due date -->
                                                </div>

                                                <div class="col-md-4">
                                                    <!-- start due date -->
                                                    <p class="mt-2 mb-1 text-muted">Deadline</p>
                                                    <div class="d-flex align-items-start">
                                                        <i class="ri-calendar-todo-line fs-18 text-success me-1"></i>
                                                        <div class="w-100">
                                                            <h5 class="mt-1">
                                                                <?php echo htmlspecialchars($task['deadline']); ?>
                                                            </h5>
                                                        </div>
                                                    </div>
                                                    <!-- end due date -->
                                                </div>
                                                <!-- end col -->
                                                <h5 class="mt-3">Message:</h5>

                                                <p class="text-muted mb-4">
                                                    <?php echo nl2br(htmlspecialchars($task['message'])); ?>
                                                </p>
                                                <div class="modal-footer gap-1">
                                                    <form method="POST" style="display:inline;">
                                                        <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                                        <input type="hidden" name="action" value="reject">
                                                        <button type="submit" class="btn btn-danger">Tolak</button>
                                                    </form>
                                                    <form method="POST" style="display:inline;">
                                                        <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                                                        <input type="hidden" name="action" value="accept">
                                                        <button type="submit" class="btn btn-primary accept-task-btn">Terima</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- end row -->

                                            <!-- tombol -->
                                        </div>
                                        <!-- end card-body-->
                                    </div>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No tasks assigned.</p>
                        <?php endif; ?>
                        <!-- end col -->
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <!-- project card -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="header-title">On progres</h4>

                                            <table id="scroll-vertical-datatable" class="table table-striped dt-responsive nowrap w-100">
                                                <thead>
                                                    <tr>
                                                        <th>Tugas</th>
                                                        <th>Deadline</th>
                                                        <th>Action</th>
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
                                                            echo '<td>
                                                                    <form method="POST" style="display:inline;">
                                                                        <input type="hidden" name="task_id" value="' . htmlspecialchars($task['id']) . '">
                                                                        <input type="hidden" name="action" value="complete">
                                                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Mark as Complete">
                                                                            <i class="ri-check-line"></i>
                                                                        </button>
                                                                    </form>
                                                                  </td>';
                                                            echo '<td>' . htmlspecialchars($task['message']) . '</td>';
                                                            echo '</tr>';
                                                        }
                                                    } else {
                                                        echo '<tr><td colspan="4">No tasks in progress.</td></tr>';
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                        </div> <!-- end card body-->
                                    </div> <!-- end card -->
                                </div><!-- end col-->
                            </div><!-- end row-->
                            <!-- end card-->
                        </div>
                        <div class="col-xl-6 col-lg-5">
                            <!-- project card -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="header-title">Complete</h4>

                                            <table id="fixed-columns-datatable" class="table table-striped dt-responsive nowrap w-100">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Message</th>
                                                        <th>Ditugaskan oleh</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
                                                    <?php
                                                    $completeTasks = getTugasByUserIdAndStatus($userId, 'selesai');
                                                    if (count($completeTasks) > 0) {
                                                        foreach ($completeTasks as $task) {
                                                            echo '<tr>';
                                                            echo '<td>' . htmlspecialchars($task['nama_barang']) . '</td>';
                                                            echo '<td>' . htmlspecialchars($task['message']) . '</td>';
                                                            echo '<td>' . htmlspecialchars($task['assigned_by_name']) . '</td>';
                                                            echo '</tr>';
                                                        }
                                                    } else {
                                                        echo '<tr><td colspan="3">No completed tasks.</td></tr>';
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                        </div> <!-- end card body-->
                                    </div> <!-- end card -->
                                </div><!-- end col-->
                            </div><!-- end row-->
                            <!-- end card-->
                        </div>
                        <!-- end col -->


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
    </script>
    <!-- plugin js -->
    <script src="<?php echo $base_path; ?>assets/vendor/dropzone/min/dropzone.min.js"></script>
    <!-- init js -->
    <script src="<?php echo $base_path; ?>assets/js/pages/component.fileupload.js"></script>
    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>

</body>

</html>