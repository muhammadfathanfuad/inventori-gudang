<!-- ========== Left Sidebar Start ========== -->
<?php
// Set base path for assets
$base_path = '../../';
?>
<div class="leftside-menu">
    <!-- Brand Logo Light -->
    <a href="index.php" class="logo logo-light">
        <span class="logo-lg">
            <img src="<?php echo $base_path; ?>assets/images/logo-light.png" alt="logo" />
        </span>
        <span class="logo-sm">
            <img src="<?php echo $base_path; ?>assets/images/logo-kecil.png" alt="small logo" />
        </span>
    </a>

    <!-- Brand Logo Dark -->
    <a href="index.php" class="logo logo-dark">
        <span class="logo-lg">
            <img src="<?php echo $base_path; ?>assets/images/logo-gelap.png" alt="dark logo" />
        </span>
        <span class="logo-sm">
            <img src="<?php echo $base_path; ?>assets/images/logo-kecil.png" alt="small logo" />
        </span>
    </a>

    <!-- Sidebar Hover Menu Toggle Button -->
    <div
        class="button-sm-hover"
        data-bs-toggle="tooltip"
        data-bs-placement="right"
        title="Show Full Sidebar">
        <i class="ri-checkbox-blank-circle-line align-middle"></i>
    </div>

    <!-- Full Sidebar Menu Close Button -->
    <div class="button-close-fullsidebar">
        <i class="ri-close-fill align-middle"></i>
    </div>

    <!-- Sidebar -left -->
    <div class="h-100" id="leftside-menu-container" data-simplebar>
        <!-- Leftbar User -->
        <div class="leftbar-user">
            <a href="pages-profile.php">
                <img
                    src="<?php echo $base_path; ?>assets/images/users/avatar-1.jpg"
                    alt="user-image"
                    height="42"
                    class="rounded-circle shadow-sm" />
                <span class="leftbar-user-name mt-2">Tosha Minner</span>
            </a>
        </div>

        <!--- Sidemenu -->
        <ul class="side-nav">
            <li class="side-nav-title">Navigation</li>

            <li class="side-nav-item">
                <a href="index.php" class="side-nav-link">
                    <i class="ri-home-4-line"></i>
                    <span> Dashboards </span>
                </a>
            </li>
            <li class="side-nav-title">Task form manager</li>
            <li class="side-nav-item">
                <a href="task.php" class="side-nav-link">
                    <i class="ri-task-line"></i>
                    <span> Task </span>
                </a>
            </li>
            <li class="side-nav-title">Manajemen barang</li>
            <li class="side-nav-item">
                <a href="daftar-barang.php" class="side-nav-link">
                    <i class="ri-clipboard-line"></i>
                    <span> Daftar Barang </span>
                </a>
            </li>
            <li class="side-nav-item">
                <a href="barang-masuk.php" class="side-nav-link">
                    <i class="ri-file-edit-line"></i>
                    <span> Barang Masuk </span>
                </a>
            </li>
            <li class="side-nav-item">
                <a href="barang-keluar.php" class="side-nav-link">
                    <i class="ri-logout-box-fill"></i>
                    <span> Barang Keluar </span>
                </a>
            </li>
            <li class="side-nav-title">Setting</li>
            <li class="side-nav-item">
                <a href="profile.php" class="side-nav-link">
                    <i class="ri-account-circle-line"></i>
                    <span> Profile </span>
                </a>
            </li>
        </ul>
        <!--- End Sidemenu -->

        <div class="clearfix"></div>
    </div>
</div>
<!-- ========== Left Sidebar End ========== -->