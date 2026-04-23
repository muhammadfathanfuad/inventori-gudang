<?php
// Set base path for assets
$base_path = '../../';
require_once '../../controllers/userControllers.php';

handleUserPostRequest();

// Get user data for update modal
$editUser = null;
if (isset($_GET['edit'])) {
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['id'] == $_GET['edit']) {
            $editUser = $user;
            break;
        }
    }
}

// Ambil semua user (kecuali Superadmin)
$users = getUsers();
?>
<?php include '../../layouts/main.php'; ?>

<head>
    <title>User Page</title>
    <?php include '../../layouts/title-meta.php'; ?>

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
                                    switch ($_GET['success']) {
                                        case 'created':
                                            echo 'User berhasil ditambahkan!';
                                            break;
                                        case 'updated':
                                            echo 'User berhasil diupdate!';
                                            break;
                                        case 'deleted':
                                            echo 'User berhasil dihapus!';
                                            break;
                                    }
                                    ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h4 class="header-title">User Management</h4>
                                            <p class="text-muted fs-14">List of all users in the system</p>
                                        </div>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-user-modal">
                                            <i class="ri-add-line me-1"></i> Add User
                                        </button>
                                    </div>

                                    <div class="table-responsive-sm">
                                        <table class="table table-striped table-centered mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Username</th>
                                                    <th>Email</th>
                                                    <th>Role</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($users as $user): ?>
                                                    <tr>
                                                        <td class="table-user">
                                                            <?php
                                                            $userImage = !empty($user['gambar']) ? $base_path . 'assets/images/users/' . $user['gambar'] : $base_path . 'assets/images/users/avatar-2.jpg';
                                                            ?>
                                                            <img src="<?php echo $userImage; ?>" alt="table-user" width="32" height="32" style="object-fit: cover;"  class="me-2 rounded-circle" />
                                                            <?php echo htmlspecialchars($user['username']); ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                        <td>
                                                            <?php
                                                            switch ($user['role_id']) {
                                                                case 2:
                                                                    echo '<span class="badge bg-info">Manager</span>';
                                                                    break;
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
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#update-user-modal"
                                                                data-user-id="<?php echo $user['id']; ?>"
                                                                data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                                                data-email="<?php echo htmlspecialchars($user['email']); ?>"
                                                                data-role="<?php echo $user['role_id']; ?>">
                                                                <i class="ri-settings-3-line"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger ms-1"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#delete-user-modal"
                                                                data-user-id="<?php echo $user['id']; ?>"
                                                                data-username="<?php echo htmlspecialchars($user['username']); ?>">
                                                                <i class="ri-delete-bin-2-line"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div> <!-- end table-responsive-->

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->

                        <!-- Add User Modal -->
                        <div id="add-user-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="add-user-modalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="add-user-modalLabel">Add New User</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="POST" action="" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <input type="hidden" name="action" value="create">
                                            <div class="mb-3">
                                                <label for="gambar" class="form-label">Foto User</label>
                                                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="add-username" name="username" placeholder="Username" required>
                                                <label for="add-username">Username</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="email" class="form-control" id="add-email" name="email" placeholder="name@example.com" required>
                                                <label for="add-email">Email address</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control" id="add-password" name="password" placeholder="Password" required>
                                                <label for="add-password">Password</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <select class="form-select" id="add-role" name="role_id" required>
                                                    <option value="">Select Role</option>
                                                    <option value="2">Manager</option>
                                                    <option value="3">Karyawan</option>
                                                    <option value="4">Guest</option>
                                                </select>
                                                <label for="add-role">Role</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Add User</button>
                                        </div>
                                    </form>
                                </div><!-- /.modal-content -->
                            </div><!-- /.modal-dialog -->
                        </div><!-- /.modal -->

                        <!-- Update User Modal -->
                        <div id="update-user-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="update-user-modalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="update-user-modalLabel">Update User</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="POST" action="" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="user_id" id="update-user-id">
                                            <div class="mb-3">
                                                <label for="gambar" class="form-label">Foto User</label>
                                                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="update-username" name="username" placeholder="Username" required>
                                                <label for="update-username">Username</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="email" class="form-control" id="update-email" name="email" placeholder="name@example.com" required>
                                                <label for="update-email">Email address</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="password" class="form-control" id="update-password" name="password" placeholder="Password">
                                                <label for="update-password">New Password (leave blank to keep current)</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <select class="form-select" id="update-role" name="role_id" required>
                                                    <option value="">Select Role</option>
                                                    <option value="2">Manager</option>
                                                    <option value="3">Karyawan</option>
                                                    <option value="4">Guest</option>
                                                </select>
                                                <label for="update-role">Role</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Update User</button>
                                        </div>
                                    </form>
                                </div><!-- /.modal-content -->
                            </div><!-- /.modal-dialog -->
                        </div><!-- /.modal -->

                        <!-- Delete User Modal -->
                        <div id="delete-user-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="delete-user-modalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content modal-filled bg-danger">
                                    <div class="modal-body p-4">
                                        <div class="text-center">
                                            <i class="ri-close-circle-line h1"></i>
                                            <h4 class="mt-2">Delete User</h4>
                                            <p class="mt-3">Are you sure you want to delete user <strong id="delete-username"></strong>? This action cannot be undone.</p>
                                            <form method="POST" action="" class="d-inline">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="user_id" id="delete-user-id">
                                                <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-outline-light">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div><!-- /.modal-content -->
                            </div><!-- /.modal-dialog -->
                        </div><!-- /.modal -->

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

    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>

    <script>
        // Update User Modal
        document.getElementById('update-user-modal').addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const username = button.getAttribute('data-username');
            const email = button.getAttribute('data-email');
            const role = button.getAttribute('data-role');

            document.getElementById('update-user-id').value = userId;
            document.getElementById('update-username').value = username;
            document.getElementById('update-email').value = email;
            document.getElementById('update-role').value = role;
        });

        // Delete User Modal
        document.getElementById('delete-user-modal').addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const username = button.getAttribute('data-username');

            document.getElementById('delete-user-id').value = userId;
            document.getElementById('delete-username').textContent = username;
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