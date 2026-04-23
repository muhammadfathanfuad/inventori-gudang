<?php
// karyawanController.php
require_once __DIR__ . '/../config/database.php'; // Adjust path as needed

/**
 * Ambil semua tugas yang ditugaskan ke karyawan tertentu.
 * 
 * @param int $userId ID user karyawan
 * @return array List tugas berupa associative array, berisi info detail barang dan tugas
 */
function getTugasByUserId($userId)
{
    global $pdo;
    $sql = "SELECT 
                tk.id, 
                tk.id_user, 
                tk.id_barang, 
                tk.status, 
                tk.message, 
                tk.assigned_by, 
                tk.tanggal_penugasan, 
                tk.deadline, 
                u.username AS nama_user, 
                b.nama_barang AS nama_barang
            FROM tugas_karyawan tk
            INNER JOIN users u ON tk.id_user = u.id
            INNER JOIN barang b ON tk.id_barang = b.id
            WHERE tk.id_user = :user_id 
              AND tk.status = 'ditugaskan'
            ORDER BY tk.deadline ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Cek apakah user memiliki tugas untuk barang tertentu (untuk validasi akses update barang)
 * 
 * @param int $userId ID user
 * @param int $barangId ID barang
 * @return bool true jika user ditugaskan pada barang, false jika tidak
 */
function checkUserHasTugasForBarang($userId, $barangId)
{
    global $pdo;
    $sql = "SELECT COUNT(*) FROM tugas_karyawan 
            WHERE id_user = :id_user 
              AND id_barang = :id_barang 
              AND status != 'dibatalkan'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id_user' => $userId,
        'id_barang' => $barangId
    ]);
    $count = $stmt->fetchColumn();
    return ($count > 0);
}

/**
 * Mendapatkan menu tugas berupa card untuk frontend karyawan
 * Fungsi ini bisa digunakan untuk API atau rendering view
 * 
 * @param int $userId ID karyawan
 * @return array List tugas dalam bentuk array data siap render
 */
function getTaskCardsForUser($userId)
{
    $tugasList = getTugasByUserId($userId);
    $cards = [];
    foreach ($tugasList as $tugas) {
        $cards[] = [
            'id' => $tugas['id'],
            'nama_user' => $tugas['nama_user'],
            'barang_id' => $tugas['id_barang'],
            'nama_barang' => $tugas['nama_barang'],
            'status' => $tugas['status'],
            'message' => $tugas['message'],
            'tanggal_penugasan' => $tugas['tanggal_penugasan'],
            'deadline' => $tugas['deadline'],
        ];
    }
    return $cards;
}

/**
 * Fungsi validasi sebelum mengijinkan user update data barang berdasarkan tugasnya
 * 
 * @param int $userId
 * @param int $barangId
 * @return void throws exception jika tidak punya hak akses
 */
function validateUserAccessUpdateBarang($userId, $barangId)
{
    if (!checkUserHasTugasForBarang($userId, $barangId)) {
        http_response_code(403);
        exit(json_encode(['error' => 'Anda tidak memiliki hak akses untuk mengupdate barang ini.']));
    }
}

/**
 * Ambil tugas dengan status tertentu yang ditugaskan ke karyawan tertentu.
 * 
 * @param int $userId ID user karyawan
 * @param string $status Status tugas yang ingin diambil
 * @return array List tugas berupa associative array, berisi info detail barang dan tugas
 */
function getTugasByUserIdAndStatus($userId, $status)
{
    global $pdo;
    $sql = "SELECT 
                tk.id, 
                tk.id_user, 
                tk.id_barang, 
                tk.status, 
                tk.message, 
                tk.assigned_by, 
                tk.tanggal_penugasan, 
                tk.deadline, 
                u.username AS nama_user, 
                b.nama_barang AS nama_barang,
                u2.username AS assigned_by_name
            FROM tugas_karyawan tk
            INNER JOIN users u ON tk.id_user = u.id
            INNER JOIN barang b ON tk.id_barang = b.id
            LEFT JOIN users u2 ON tk.assigned_by = u2.id
            WHERE tk.id_user = :user_id 
              AND tk.status = :status
            ORDER BY tk.deadline ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId, 'status' => $status]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Update only the status of a tugas_karyawan by id
 * 
 * @param int $id Task id
 * @param string $status New status
 * @return void
 */
function updateTugasKaryawanStatus($id, $status)
{
    global $pdo;
    try {
        $sql = "UPDATE tugas_karyawan SET status = :status WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'status' => $status
        ]);
    } catch (PDOException $e) {
        error_log("Failed to update tugas_karyawan status: " . $e->getMessage());
        throw $e;
    }
}

/**
 * Handle POST request to update task status to 'on progres'
 * 
 * @param int $userId
 * @param int $taskId
 * @return void
 */
function handleUpdateTaskStatusRequest($userId, $taskId)
{
    // Validate task belongs to user
    $tasks = getTaskCardsForUser($userId);
    $taskIds = array_column($tasks, 'id');
    if (!in_array($taskId, $taskIds)) {
        http_response_code(403);
        exit('Unauthorized');
    }

    try {
        updateTugasKaryawanStatus($taskId, 'on progres');
    } catch (Exception $e) {
        http_response_code(500);
        exit('Failed to update task status');
    }
}

/**
 * Handle POST request to update task status to 'dikembalikan'
 * 
 * @param int $userId
 * @param int $taskId
 * @return void
 */
function handleRejectTaskStatusRequest($userId, $taskId)
{
    // Validate task belongs to user
    $tasks = getTaskCardsForUser($userId);
    $taskIds = array_column($tasks, 'id');
    if (!in_array($taskId, $taskIds)) {
        http_response_code(403);
        exit('Unauthorized');
    }

    try {
        updateTugasKaryawanStatus($taskId, 'dikembalikan');
    } catch (Exception $e) {
        http_response_code(500);
        exit('Failed to update task status');
    }
}

/**
 * Handle POST request to update task status to 'selesai'
 * 
 * @param int $userId
 * @param int $taskId
 * @return void
 */
function handleCompleteTaskStatusRequest($userId, $taskId)
{
    // Validate task belongs to user and is in 'on progres' status
    $tasks = getTugasByUserIdAndStatus($userId, 'on progres');
    $taskIds = array_column($tasks, 'id');
    if (!in_array($taskId, $taskIds)) {
        http_response_code(403);
        exit('Unauthorized');
    }

    try {
        updateTugasKaryawanStatus($taskId, 'selesai');
    } catch (Exception $e) {
        http_response_code(500);
        exit('Failed to update task status');
    }
}

