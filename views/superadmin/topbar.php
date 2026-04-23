<?php
// Set base path for assets
$base_path = '../../';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../controllers/userControllers.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $user = getUserById($_SESSION['user_id']);
}

$photo = $base_path . 'assets/images/users/avatar-2.jpg';
if ($user && !empty($user['gambar']) && file_exists(__DIR__ . '/../../assets/images/users/' . $user['gambar'])) {
    $photo = $base_path . 'assets/images/users/' . $user['gambar'];
}

$username = $user['username'] ?? 'Guest User';
$role = $user['role_name'] ?? 'User';
?>
<div class="navbar-custom">
    <div class="topbar container-fluid">
        <div class="d-flex align-items-center gap-lg-2 gap-1">


            <div class="logo-topbar">

                <a href="index.php" class="logo-light">
                    <span class="logo-lg">
                        <img src="<?php echo $base_path; ?>assets/images/logo.png" alt="logo">
                    </span>
                    <span class="logo-sm">
                        <img src="<?php echo $base_path; ?>assets/images/logo-sm.png" alt="small logo">
                    </span>
                </a>


                <a href="index.php" class="logo-dark">
                    <span class="logo-lg">
                        <img src="<?php echo $base_path; ?>assets/images/logo-dark.png" alt="dark logo">
                    </span>
                    <span class="logo-sm">
                        <img src="<?php echo $base_path; ?>assets/images/logo-sm.png" alt="small logo">
                    </span>
                </a>
            </div>


            <button class="button-toggle-menu">
                <i class="ri-menu-2-fill"></i>
            </button>


            <button class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <div class="lines">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>
        </div>

        <ul class="topbar-menu d-flex align-items-center gap-3">
            <li class="dropdown d-lg-none">
                <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="ri-search-line fs-22"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-animated dropdown-lg p-0">
                    <form class="p-3">
                        <input type="search" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                    </form>
                </div>
            </li>


            <li class="d-none d-sm-inline-block">
                <a class="nav-link" data-bs-toggle="offcanvas" href="#theme-settings-offcanvas">
                    <i class="ri-settings-3-line fs-22"></i>
                </a>
            </li>

            <li class="d-none d-sm-inline-block">
                <div class="nav-link" id="light-dark-mode" data-bs-toggle="tooltip" data-bs-placement="left" title="Theme Mode">
                    <i class="ri-moon-line fs-22"></i>
                </div>
            </li>


            <li class="d-none d-md-inline-block">
                <a class="nav-link" href="" data-toggle="fullscreen">
                    <i class="ri-fullscreen-line fs-22"></i>
                </a>
            </li>

            <li class="dropdown">
                <a class="nav-link dropdown-toggle arrow-none nav-user px-2" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <span class="account-user-avatar">
                        <img src="<?php echo $photo; ?>" alt="user-image" width="32" height="32" style="object-fit: cover;" class="rounded-circle">
                    </span>
                    <span class="d-lg-flex flex-column gap-1 d-none">
                        <h5 class="my-0"><?php echo htmlspecialchars($username); ?></h5>
                        <h6 class="my-0 fw-normal"><?php echo htmlspecialchars($role); ?></h6>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown">

                    <div class=" dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Welcome !</h6>
                    </div>


                    <a href="profile.php" class="dropdown-item">
                        <i class="ri-account-circle-line fs-18 align-middle me-1"></i>
                        <span>My Account</span>
                    </a>

                    <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#logout-modal">
                        <i class="ri-logout-box-line fs-18 align-middle me-1"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</div>

<!-- Logout Confirmation Modal -->
<div id="logout-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="logout-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content modal-filled bg-warning">
            <div class="modal-body p-4">
                <div class="text-center">
                    <i class="ri-logout-box-line h1"></i>
                    <h4 class="mt-2">Confirm Logout</h4>
                    <p class="mt-3">Are you sure you want to logout from your account?</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
<a href="../login/logout.php" class="btn btn-outline-light">Logout</a>
                    </div>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->