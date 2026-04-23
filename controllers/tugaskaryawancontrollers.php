<?php
// tugasKaryawanController.php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("POST data received: " . print_r($_POST, true));
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                addTugasKaryawan(
                    $_POST['id_user'],
                    $_POST['id_barang'], // multiple id_barang dipisah koma
                    $_POST['message'],
                    $_SESSION['user_id'], // assigned_by dari session user yang login
                    $_POST['tanggal_penugasan'],
                    $_POST['deadline']
                );
                header('Location: /views/manager/penugasan-user.php?success=created');
                exit;
                break;

case 'update':
    $id = $_POST['id'] ?? '';
    $id_user = isset($_POST['id_user']) && is_array($_POST['id_user']) ? $_POST['id_user'][0] : ($_POST['id_user'] ?? '');
    $id_barang = isset($_POST['id_barang']) && is_array($_POST['id_barang']) ? $_POST['id_barang'][0] : ($_POST['id_barang'] ?? '');
    $status = $_POST['status'] ?? '';
    $message = $_POST['message'] ?? '';
    $tanggal_penugasan = $_POST['tanggal_penugasan'] ?? '';
    $deadline = $_POST['deadline'] ?? '';

    try {
        // Validate required fields
        if (empty($id) || empty($status) || empty($id_user) || empty($id_barang)) {
            throw new Exception('Semua field wajib diisi');
        }
        
        $pdo->beginTransaction();
        
        // Ambil assigned_by yang lama karena form bisa saja mengirimkan nama (string) bukan ID
        $checkSql = "SELECT assigned_by FROM tugas_karyawan WHERE id = ?";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$id]);
        $assigned_by = $checkStmt->fetchColumn();
        
        if ($assigned_by === false) {
            throw new Exception('Tugas tidak ditemukan');
        }

        updateTugasKaryawan($id, $id_user, $id_barang, $status, $message, $assigned_by, $tanggal_penugasan, $deadline);
        $pdo->commit();

        $messageStr = "Berhasil mengupdate penugasan barang.";

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            // AJAX request, return JSON response
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => $messageStr]);
            exit;
        } else {
            // Normal POST request, redirect
            header('Location: /views/manager/user.php?success=' . urlencode($messageStr));
            exit;
        }
    } catch (Exception $e) {
        error_log("Exception caught in update action: " . $e->getMessage());
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollback();
        }
        
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Gagal mengupdate penugasan: ' . $e->getMessage()]);
            exit;
        } else {
            header('Location: /views/manager/user.php?error=' . urlencode('Gagal mengupdate penugasan.'));
            exit;
        }
    }
    break;

            case 'delete':
                $id_user = $_POST['id_user'] ?? null;
                $tanggal_penugasan = $_POST['tanggal_penugasan'] ?? null;
                $deadline = $_POST['deadline'] ?? null;
                if ($id_user && $tanggal_penugasan && $deadline) {
                    deleteTugasKaryawanByGroup($id_user, $tanggal_penugasan, $deadline);

                    // Fetch user names for notification message
                error_log("Raw id_user: " . var_export($id_user, true));
                $userIds = explode(',', $id_user);
                $userIds = array_filter(array_map('trim', $userIds), function($v) { return $v !== ''; });
                error_log("Filtered userIds: " . var_export($userIds, true));
                if (count($userIds) > 0) {
                    $placeholders = implode(',', array_fill(0, count($userIds), '?'));
                    $sql = "SELECT username FROM users WHERE id IN ($placeholders)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($userIds);
                    $usernames = $stmt->fetchAll(PDO::FETCH_COLUMN);
                } else {
                    $usernames = [];
                }

                $usernamesStr = implode(', ', $usernames);
                if (empty($usernamesStr)) {
                    $usernamesStr = 'tidak diketahui';
                }
                $message = "Berhasil menghapus penugasan pada karyawan: " . $usernamesStr;
            } else {
                $message = "Penugasan tidak ditemukan atau data tidak lengkap.";
            }
            error_log("Notification message: " . $message);
            header('Location: /views/manager/user.php?success=' . urlencode($message));
            exit;
                break;
        }
    }
}

function addTugasKaryawan($id_user, $id_barang_csv, $message, $assigned_by, $tanggal_penugasan, $deadline)
{
    global $pdo;

    // Handle multiple id_user and id_barang as arrays or strings
    $id_users = is_array($id_user) ? $id_user : [$id_user];
    $id_barangs = is_array($id_barang_csv) ? $id_barang_csv : explode(',', $id_barang_csv);

    foreach ($id_users as $user) {
        foreach ($id_barangs as $id_barang) {
            $sql = "INSERT INTO tugas_karyawan 
                    (id_user, id_barang, status, message, assigned_by, tanggal_penugasan, deadline) 
                    VALUES (:id_user, :id_barang, 'ditugaskan', :message, :assigned_by, :tanggal_penugasan, :deadline)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id_user' => $user,
                'id_barang' => trim($id_barang),
                'message' => $message,
                'assigned_by' => $assigned_by,
                'tanggal_penugasan' => $tanggal_penugasan,
                'deadline' => $deadline
            ]);
        }
    }
}

function updateTugasKaryawan($id, $id_user, $id_barang, $status, $message, $assigned_by, $tanggal_penugasan, $deadline)
{
    global $pdo;

    $sqlUpdate = "UPDATE tugas_karyawan SET 
                    id_user = :id_user,
                    id_barang = :id_barang,
                    status = :status,
                    message = :message,
                    assigned_by = :assigned_by,
                    tanggal_penugasan = :tanggal_penugasan,
                    deadline = :deadline
                  WHERE id = :id";

    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([
        'id' => $id,
        'id_user' => $id_user,
        'id_barang' => $id_barang,
        'status' => $status,
        'message' => $message,
        'assigned_by' => $assigned_by,
        'tanggal_penugasan' => $tanggal_penugasan,
        'deadline' => $deadline
    ]);
}

function updateTugasKaryawanStatus($id, $status)
{
    global $pdo;

    $sql = "UPDATE tugas_karyawan SET status = :status WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'status' => $status,
        'id' => $id
    ]);
}

function deleteTugasKaryawan($id, $assigned_by)
{
    global $pdo;

    // Delete only the task with the given id and assigned_by
    $sqlDelete = "DELETE FROM tugas_karyawan WHERE id = :id AND assigned_by = :assigned_by";
    $stmtDelete = $pdo->prepare($sqlDelete);
    $stmtDelete->execute([
        'id' => $id,
        'assigned_by' => $assigned_by
    ]);
}

function deleteTugasKaryawanByGroup($id_user, $tanggal_penugasan, $deadline)
{
    global $pdo;

    $sqlDelete = "DELETE FROM tugas_karyawan WHERE id_user = :id_user AND tanggal_penugasan = :tanggal_penugasan AND deadline = :deadline";
    $stmtDelete = $pdo->prepare($sqlDelete);
    $stmtDelete->execute([
        'id_user' => $id_user,
        'tanggal_penugasan' => $tanggal_penugasan,
        'deadline' => $deadline
    ]);
}

function getAllTugasKaryawan()
{
    global $pdo;

    // Group tasks by user, tanggal_penugasan, deadline
    $sql = "SELECT 
                tk.id_user, 
                u.username AS nama_user, 
                GROUP_CONCAT(DISTINCT b.nama_barang SEPARATOR ', ') AS nama_barang,
                GROUP_CONCAT(DISTINCT tk.status SEPARATOR ', ') AS statuses,
                GROUP_CONCAT(DISTINCT tk.message SEPARATOR '; ') AS messages,
                tk.tanggal_penugasan,
                tk.deadline
            FROM tugas_karyawan tk
            LEFT JOIN users u ON tk.id_user = u.id
            LEFT JOIN barang b ON tk.id_barang = b.id
            GROUP BY tk.id_user, tk.tanggal_penugasan, tk.deadline
            ORDER BY tk.deadline ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDetailedTugasKaryawan()
{
    global $pdo;

    $sql = "SELECT tk.*, u.username AS nama_user, b.nama_barang 
            FROM tugas_karyawan tk
            LEFT JOIN users u ON tk.id_user = u.id
            LEFT JOIN barang b ON tk.id_barang = b.id
            ORDER BY tk.deadline ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getGroupedDetailedTugasKaryawan()
{
    global $pdo;

    $sql = "SELECT 
                tk.id_user,
                u.username AS nama_user,
                GROUP_CONCAT(DISTINCT b.nama_barang SEPARATOR ', ') AS nama_barang,
                GROUP_CONCAT(DISTINCT tk.id_barang SEPARATOR ',') AS id_barang,
                GROUP_CONCAT(DISTINCT tk.status SEPARATOR ', ') AS statuses,
                GROUP_CONCAT(DISTINCT tk.message SEPARATOR '; ') AS messages,
                GROUP_CONCAT(DISTINCT tk.assigned_by SEPARATOR ', ') AS assigned_bys,
                DATE_FORMAT(tk.tanggal_penugasan, '%Y-%m-%d') AS tanggal_penugasan,
                DATE_FORMAT(tk.deadline, '%Y-%m-%d') AS deadline
            FROM tugas_karyawan tk
            LEFT JOIN users u ON tk.id_user = u.id
            LEFT JOIN barang b ON tk.id_barang = b.id
            GROUP BY tk.id_user, tk.tanggal_penugasan, tk.deadline
            ORDER BY tk.deadline ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Removed duplicate getNotifications function to avoid redeclaration error.
 * Please use getNotifications function from controllers/barangcontrollers.php instead.
 */

function getEmployeeTaskHistoryWithNoOngoing()
{
    global $pdo;

    // Select all users with role_id 3 (employees)
    // For each user, check if they have ongoing assignments (status != 'selesai')
    // If no ongoing assignment, get the last deadline of their previous completed task
    // Also get the count of completed tasks (status = 'selesai')
    // Return user name, status, last assignment deadline, and count of completed tasks

    $sql = "
        SELECT 
            u.id AS id_user,
            u.username AS nama_user,
            COALESCE(ongoing.status, 'no ongoing assignment') AS status,
            COALESCE(last_task.deadline, '-') AS last_deadline,
            COALESCE(completed_tasks.jumlah_selesai, 0) AS jumlah_selesai
        FROM users u
        LEFT JOIN (
            SELECT 
                tk.id_user, 
                GROUP_CONCAT(DISTINCT tk.status SEPARATOR ', ') AS status
            FROM tugas_karyawan tk
            WHERE tk.status != 'selesai'
            GROUP BY tk.id_user
        ) AS ongoing ON u.id = ongoing.id_user
        LEFT JOIN (
            SELECT 
                tk.id_user, 
                MAX(tk.deadline) AS deadline
            FROM tugas_karyawan tk
            WHERE tk.status = 'selesai'
            GROUP BY tk.id_user
        ) AS last_task ON u.id = last_task.id_user
        LEFT JOIN (
            SELECT 
                tk.id_user,
                COUNT(*) AS jumlah_selesai
            FROM tugas_karyawan tk
            WHERE tk.status = 'selesai'
            GROUP BY tk.id_user
        ) AS completed_tasks ON u.id = completed_tasks.id_user
        WHERE u.role_id IN (3)
        ORDER BY u.username ASC
    ";

    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get array of barang IDs assigned to a specific user
 * @param int $userId
 * @return array
 */
function getAssignedBarangIdsByUser($userId)
{
    global $pdo;

    // Changed status filter from 'ditugaskan' to 'on progres' as per user feedback
    $sql = "SELECT DISTINCT id_barang FROM tugas_karyawan WHERE id_user = :user_id AND status = 'on progres'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    $result = $stmt->fetchAll(PDO::FETCH_COLUMN);

    return $result ?: [];
}
