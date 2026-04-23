<?php
// userController.php
require_once __DIR__ . '/../config/database.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function handleUserPostRequest() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'create') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role_id = $_POST['role_id'] ?? '';
            $fileGambar = $_FILES['gambar'] ?? null;

            createUser($username, $email, $password, $role_id, $fileGambar);
            header('Location: /views/superadmin/user.php?success=created');
            exit;
        } elseif ($action === 'update') {
            $user_id = $_POST['user_id'] ?? '';
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role_id = $_POST['role_id'] ?? '';
            $fileGambar = $_FILES['gambar'] ?? null;

            updateUser($user_id, $username, $email, $password, $role_id, $fileGambar);
            header('Location: /views/superadmin/user.php?success=updated');
            exit;
        } elseif ($action === 'profile_update') {
            handleProfileUpdate();
        } elseif ($action === 'delete') {
            $user_id = $_POST['user_id'] ?? '';
            deleteUser($user_id);
            header('Location: /views/superadmin/user.php?success=deleted');
            exit;
        }
    }
}

function handleProfileUpdate() {
    global $pdo;

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user_id = $_POST['user_id'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $fileGambar = $_FILES['gambar'] ?? null;

    // Validate user_id matches session user_id
    if ($user_id != $_SESSION['user_id']) {
        // Redirect based on role
        $role_id = $_SESSION['role_id'] ?? null;
        if ($role_id == 1) {
            header('Location: /views/superadmin/profile.php?error=Unauthorized access.');
        } elseif ($role_id == 2) {
            header('Location: /views/manager/profile.php?error=Unauthorized access.');
        } else {
            header('Location: /views/karyawan/profile.php?error=Unauthorized access.');
        }
        exit;
    }

    // Fetch current user data
    $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // Redirect based on role
        $role_id = $_SESSION['role_id'] ?? null;
        if ($role_id == 1) {
            header('Location: /views/superadmin/profile.php?error=User not found.');
        } elseif ($role_id == 2) {
            header('Location: /views/manager/profile.php?error=User not found.');
        } else {
            header('Location: /views/karyawan/profile.php?error=User not found.');
        }
        exit;
    }

    // Validate old password if new password is provided
    if (!empty($new_password)) {
        if (empty($old_password)) {
            $role_id = $_SESSION['role_id'] ?? null;
            if ($role_id == 1) {
                header('Location: /views/superadmin/profile.php?error=Old password is required to change password.');
            } elseif ($role_id == 2) {
                header('Location: /views/manager/profile.php?error=Old password is required to change password.');
            } else {
                header('Location: /views/karyawan/profile.php?error=Old password is required to change password.');
            }
            exit;
        }
        if (!password_verify($old_password, $user['password'])) {
            $role_id = $_SESSION['role_id'] ?? null;
            if ($role_id == 1) {
                header('Location: /views/superadmin/profile.php?error=Old password is incorrect.');
            } elseif ($role_id == 2) {
                header('Location: /views/manager/profile.php?error=Old password is incorrect.');
            } else {
                header('Location: /views/karyawan/profile.php?error=Old password is incorrect.');
            }
            exit;
        }
        if ($new_password !== $confirm_password) {
            $role_id = $_SESSION['role_id'] ?? null;
            if ($role_id == 1) {
                header('Location: /views/superadmin/profile.php?error=New password and confirm password do not match.');
            } elseif ($role_id == 2) {
                header('Location: /views/manager/profile.php?error=New password and confirm password do not match.');
            } else {
                header('Location: /views/karyawan/profile.php?error=New password and confirm password do not match.');
            }
            exit;
        }
    }

    // Use new password if provided, else keep old password hash
    $password_to_save = !empty($new_password) ? $new_password : '';

    // Keep role_id unchanged
    $role_id = $user['role_id'];

    // Call updateUser function
    updateUser($user_id, $username, $email, $password_to_save, $role_id, $fileGambar);

    // Redirect back to profile.php with success message based on role
    $role_id = $_SESSION['role_id'] ?? null;
    if (headers_sent() === false) {
        if ($role_id == 1) {
            header('Location: /views/superadmin/profile.php?success=Profile updated successfully.');
        } elseif ($role_id == 2) {
            header('Location: /views/manager/profile.php?success=Profile updated successfully.');
        } else {
            header('Location: /views/karyawan/profile.php?success=Profile updated successfully.');
        }
        exit;
    } else {
        if ($role_id == 1) {
            echo "<script>window.location.href='../views/superadmin/profile.php?success=Profile updated successfully.';</script>";
        } elseif ($role_id == 2) {
            echo "<script>window.location.href='../views/manager/profile.php?success=Profile updated successfully.';</script>";
        } else {
            echo "<script>window.location.href='../views/karyawan/profile.php?success=Profile updated successfully.';</script>";
        }
        exit;
    }
}

// Fungsi untuk menambahkan user baru
function createUser($username, $email, $password, $role_id, $fileGambar = null)
{
    global $pdo;

    $gambar = null;
    $uploadDir = __DIR__ . '/../assets/images/users/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($fileGambar && isset($fileGambar['error']) && $fileGambar['error'] === UPLOAD_ERR_OK) {
        if (in_array($fileGambar['type'], $allowedTypes) && $fileGambar['size'] <= $maxSize) {
            $fileExtension = pathinfo($fileGambar['name'], PATHINFO_EXTENSION);
            $fileName = 'user_' . time() . '_' . uniqid() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($fileGambar['tmp_name'], $uploadPath)) {
                $gambar = $fileName;
            }
        }
    }

    // Enkripsi password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role_id, gambar) 
            VALUES (:username, :email, :password, :role_id, :gambar)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => $hashed_password,
        'role_id' => $role_id,
        'gambar' => $gambar
    ]);
}

// Fungsi untuk mendapatkan semua user berdasarkan role yang sedang login
function getUsers($current_user_role = null)
{
    global $pdo;

    if ($current_user_role === null) {
        // Jika tidak ada role yang diberikan, ambil dari session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $current_user_role = $_SESSION['role_id'] ?? null;
    }

    if ($current_user_role == 1) {
        // Superadmin: tampilkan semua user kecuali superadmin
        $sql = "SELECT * FROM users WHERE role_id != 1";
    } elseif ($current_user_role == 2) {
        // Manager: tampilkan semua user kecuali manager dan superadmin
        $sql = "SELECT * FROM users WHERE role_id NOT IN (1, 2, 4)";
    } else {
        // Role lain: tidak bisa melihat user
        return [];
    }

    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk mengupdate data user
function updateUser($id, $username, $email, $password, $role_id, $fileGambar = null)
{
    global $pdo;

    $gambar = null;
    $uploadDir = __DIR__ . '/../assets/images/users/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($fileGambar && isset($fileGambar['error']) && $fileGambar['error'] === UPLOAD_ERR_OK) {
        if (in_array($fileGambar['type'], $allowedTypes) && $fileGambar['size'] <= $maxSize) {
            $fileExtension = pathinfo($fileGambar['name'], PATHINFO_EXTENSION);
            $fileName = 'user_' . time() . '_' . uniqid() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($fileGambar['tmp_name'], $uploadPath)) {
                $gambar = $fileName;

                // Delete old image if exists
                $sqlOld = "SELECT gambar FROM users WHERE id = :id LIMIT 1";
                $stmtOld = $pdo->prepare($sqlOld);
                $stmtOld->execute(['id' => $id]);
                $oldUser = $stmtOld->fetch(PDO::FETCH_ASSOC);
                if ($oldUser && !empty($oldUser['gambar'])) {
                    $oldImagePath = $uploadDir . $oldUser['gambar'];
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }
        }
    }

    // Enkripsi password jika ada perubahan
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    } else {
        // Ambil password lama jika password baru kosong
        $sqlOldPass = "SELECT password FROM users WHERE id = :id LIMIT 1";
        $stmtOldPass = $pdo->prepare($sqlOldPass);
        $stmtOldPass->execute(['id' => $id]);
        $oldUserPass = $stmtOldPass->fetch(PDO::FETCH_ASSOC);
        $hashed_password = $oldUserPass ? $oldUserPass['password'] : null;
    }

    $sql = "UPDATE users SET username = :username, email = :email, password = :password, role_id = :role_id" . ($gambar ? ", gambar = :gambar" : "") . "
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    $params = [
        'id' => $id,
        'username' => $username,
        'email' => $email,
        'password' => $hashed_password,
        'role_id' => $role_id
    ];

    if ($gambar) {
        $params['gambar'] = $gambar;
    }

    $stmt->execute($params);
}

// Fungsi untuk menghapus user
function deleteUser($id)
{
    global $pdo;

    // Delete user image before deleting user
    $uploadDir = __DIR__ . '/../assets/images/users/';
    $sqlOld = "SELECT gambar FROM users WHERE id = :id LIMIT 1";
    $stmtOld = $pdo->prepare($sqlOld);
    $stmtOld->execute(['id' => $id]);
    $oldUser = $stmtOld->fetch(PDO::FETCH_ASSOC);
    if ($oldUser && !empty($oldUser['gambar'])) {
        $oldImagePath = $uploadDir . $oldUser['gambar'];
        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }
    }

    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
}

// Fungsi untuk mendapatkan data user berdasarkan id, termasuk nama role
function getUserById($id)
{
    global $pdo;

    $sql = "SELECT u.id, u.username, u.email, u.gambar, r.name AS role_name
            FROM users u
            LEFT JOIN role r ON u.role_id = r.id
            WHERE u.id = :id
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getUserNotifications() {
    // Example: fetch notifications from session or database
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['notifications'])) {
        $notifications = $_SESSION['notifications'];
        // Clear notifications after fetching
        unset($_SESSION['notifications']);
        return $notifications;
    }
    return [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleUserPostRequest();
}
