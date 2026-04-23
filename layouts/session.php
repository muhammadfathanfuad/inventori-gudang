<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect to login page
if (!isset($_SESSION['user_id'])) {
    $currentScript = basename($_SERVER['SCRIPT_NAME']);
    if ($currentScript !== 'auth-login.php') {
        header("Location: /views/login/auth-login.php");
        exit;
    }
}

// Check role-based access
$current_path = $_SERVER['PHP_SELF'];

// Define role-based access paths
$superadmin_paths = ['/views/superadmin/'];
$manager_paths = ['/views/manager/'];
$karyawan_paths = ['/views/karyawan/'];
$guest_paths = ['/views/guest/'];

// Check if user is accessing allowed paths based on their role
$allowed = false;
switch ($_SESSION['role_id']) {
    case 1: // Superadmin
        foreach ($superadmin_paths as $path) {
            if (strpos($current_path, $path) === 0) {
                $allowed = true;
                break;
            }
        }
        break;
    case 2: // Manager
        foreach ($manager_paths as $path) {
            if (strpos($current_path, $path) === 0) {
                $allowed = true;
                break;
            }
        }
        break;
    case 3: // Karyawan
        foreach ($karyawan_paths as $path) {
            if (strpos($current_path, $path) === 0) {
                $allowed = true;
                break;
            }
        }
        break;
    case 4: // Guest
        foreach ($guest_paths as $path) {
            if (strpos($current_path, $path) === 0) {
                $allowed = true;
                break;
            }
        }
        break;
}

if (!$allowed) {
    // Redirect to appropriate dashboard based on role
    switch ($_SESSION['role_id']) {
        case 1:
            header("Location: /views/superadmin/index.php");
            break;
        case 2:
            header("Location: /views/manager/index.php");
            break;
        case 3:
            header("Location: /views/karyawan/dashboard.php");
            break;
        case 4:
            header("Location: /views/guest/dashboard.php");
            break;
        default:
            header("Location: /views/login/auth-login.php");
    }
    exit;
}
