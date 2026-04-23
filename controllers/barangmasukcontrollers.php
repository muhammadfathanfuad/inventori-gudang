<?php
// barangMasukController.php
require_once __DIR__ . '/../config/database.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $result = addBarangMasuk(
                    $_POST['id_barang'],
                    $_POST['jumlah'],
                    $_POST['tanggal_masuk'],
                    $_POST['tanggal_kadaluarsa'],
                    $_POST['supplier'],
                    $_POST['keterangan'],
                    $_POST['created_by']
                );
                error_log("POST data for create: " . print_r($_POST, true));
                if ($result) {
                    if (isset($_SESSION['role_id']) && $_SESSION['role_id'] === 3) {
                        header('Location: /views/karyawan/barang-masuk.php?success=created');
                    } else {
                        header('Location: /views/manager/barang-masuk.php?success=created');
                    }
                } else {
                    error_log("Failed to create barang masuk");
                    if (isset($_SESSION['role_id']) && $_SESSION['role_id'] === 3) {
                        header('Location: /views/karyawan/barang-masuk.php?error=failed');
                    } else {
                        header('Location: /views/manager/barang-masuk.php?error=failed');
                    }
                }
                exit;
                break;
                
            case 'update':
                error_log("Update POST data: " . print_r($_POST, true));
                $role = $_SESSION['role'] ?? '';
                $result = updateBarangMasuk(
                    $_POST['id'],
                    $_POST['id_barang'],
                    $_POST['jumlah'],
                    $_POST['tanggal_masuk'],
                    $_POST['tanggal_kadaluarsa'],
                    $_POST['supplier'],
                    $_POST['keterangan'],
                    $_POST['created_by'],
                    $role
                );
                if ($result === true) {
                    if ($role === 'karyawan') {
                        header('Location: /views/karyawan/barang-masuk.php?success=updated');
                    } else {
                        header('Location: /views/manager/barang-masuk.php?success=updated');
                    }
                } else {
                    error_log("Failed to update barang masuk");
                    if ($role === 'karyawan') {
                        header('Location: /views/karyawan/barang-masuk.php?error=failed');
                    } else {
                        header('Location: /views/manager/barang-masuk.php?error=failed');
                    }
                }
                exit;
                break;
                
            case 'delete':
                $role = $_SESSION['role'] ?? '';
                deleteBarangMasuk($_POST['id'], $_POST['created_by'], $role);
                if ($role === 'karyawan') {
                    header('Location: /views/karyawan/barang-masuk.php?success=deleted');
                } else {
                    header('Location: /views/manager/barang-masuk.php?success=deleted');
                }
                exit;
                break;
        }
    }
}

// Menambahkan barang masuk
function addBarangMasuk($id_barang, $jumlah, $tanggal_masuk, $tanggal_kadaluarsa, $supplier, $keterangan, $created_by)
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        // Convert empty expiration date to null
        if (empty($tanggal_kadaluarsa)) {
            $tanggal_kadaluarsa = null;
        }

        // Insert ke tabel barang_masuk
        $sql = "INSERT INTO barang_masuk (id_barang, jumlah, tanggal_masuk, tanggal_kadaluarsa, supplier, keterangan, created_by, created_at)
                VALUES (:id_barang, :jumlah, :tanggal_masuk, :tanggal_kadaluarsa, :supplier, :keterangan, :created_by, CURRENT_TIMESTAMP)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id_barang' => $id_barang,
            'jumlah' => $jumlah,
            'tanggal_masuk' => $tanggal_masuk,
            'tanggal_kadaluarsa' => $tanggal_kadaluarsa,
            'supplier' => $supplier,
            'keterangan' => $keterangan,
            'created_by' => $created_by
        ]);

        // Update stok barang
        $sql = "UPDATE barang SET jumlah_stok = jumlah_stok + :jumlah, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :id_barang";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['jumlah' => $jumlah, 'id_barang' => $id_barang, 'created_by' => $created_by]);

        $pdo->commit();
        return true;
    } catch (PDOException $e) {
        $pdo->rollback();
        error_log("addBarangMasuk error: " . $e->getMessage());
        return false;
    }
}

// Menampilkan daftar barang masuk
function getAllBarangMasuk()
{
    global $pdo;

    $sql = "SELECT bm.*, b.nama_barang, b.gambar, b.kategori, b.lokasi 
            FROM barang_masuk bm 
            JOIN barang b ON bm.id_barang = b.id 
            ORDER BY bm.created_at DESC";
    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Memperbarui data barang masuk
function updateBarangMasuk($id, $id_barang, $jumlah, $tanggal_masuk, $tanggal_kadaluarsa, $supplier, $keterangan, $created_by, $role = '') 
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        // Convert empty expiration date to null
        if (empty($tanggal_kadaluarsa)) {
            $tanggal_kadaluarsa = null;
        }

        // Get old quantity
        $sql = "SELECT jumlah, id_barang FROM barang_masuk WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $oldData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($oldData) {
            // Update barang_masuk
            if ($role === 'karyawan') {
                $sql = "UPDATE barang_masuk SET id_barang = :id_barang, jumlah = :jumlah, tanggal_masuk = :tanggal_masuk, 
                        tanggal_kadaluarsa = :tanggal_kadaluarsa, supplier = :supplier, keterangan = :keterangan 
                        WHERE id = :id AND created_by = :created_by";
                $params = [
                    'id' => $id,
                    'id_barang' => $id_barang,
                    'jumlah' => $jumlah,
                    'tanggal_masuk' => $tanggal_masuk,
                    'tanggal_kadaluarsa' => $tanggal_kadaluarsa,
                    'supplier' => $supplier,
                    'keterangan' => $keterangan,
                    'created_by' => $created_by
                ];
            } else {
                // For manager or other roles, no created_by check
                $sql = "UPDATE barang_masuk SET id_barang = :id_barang, jumlah = :jumlah, tanggal_masuk = :tanggal_masuk, 
                        tanggal_kadaluarsa = :tanggal_kadaluarsa, supplier = :supplier, keterangan = :keterangan 
                        WHERE id = :id";
                $params = [
                    'id' => $id,
                    'id_barang' => $id_barang,
                    'jumlah' => $jumlah,
                    'tanggal_masuk' => $tanggal_masuk,
                    'tanggal_kadaluarsa' => $tanggal_kadaluarsa,
                    'supplier' => $supplier,
                    'keterangan' => $keterangan
                ];
            }
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            // Adjust stock - remove old quantity and add new quantity
            $stockDifference = $jumlah - $oldData['jumlah'];
            
            if ($oldData['id_barang'] == $id_barang) {
                // Same item, just adjust the difference
                $sql = "UPDATE barang SET jumlah_stok = jumlah_stok + :difference, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :id_barang";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['difference' => $stockDifference, 'id_barang' => $id_barang, 'created_by' => $created_by]);
            } else {
                // Different item, remove from old and add to new
                $sql = "UPDATE barang SET jumlah_stok = jumlah_stok - :old_jumlah, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :old_id_barang";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['old_jumlah' => $oldData['jumlah'], 'old_id_barang' => $oldData['id_barang'], 'created_by' => $created_by]);

                $sql = "UPDATE barang SET jumlah_stok = jumlah_stok + :jumlah, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :id_barang";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['jumlah' => $jumlah, 'id_barang' => $id_barang, 'created_by' => $created_by]);
            }
        }

        $pdo->commit();
        return true;
    } catch (PDOException $e) {
        $pdo->rollback();
        error_log("updateBarangMasuk error: " . $e->getMessage());
        return false;
    }
}

// Menghapus barang masuk
function deleteBarangMasuk($id, $created_by, $role = '')
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        if ($role === 'karyawan') {
            // Get data before delete with created_by check
            $sql = "SELECT jumlah, id_barang FROM barang_masuk WHERE id = :id AND created_by = :created_by";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id, 'created_by' => $created_by]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($data) {
                // Delete from barang_masuk
                $sql = "DELETE FROM barang_masuk WHERE id = :id AND created_by = :created_by";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $id, 'created_by' => $created_by]);

                // Reduce stock
                $sql = "UPDATE barang SET jumlah_stok = GREATEST(0, jumlah_stok - :jumlah), updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :id_barang";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['jumlah' => $data['jumlah'], 'id_barang' => $data['id_barang'], 'created_by' => $created_by]);
            }
        } else {
            // For manager or other roles, no created_by check
            $sql = "SELECT jumlah, id_barang FROM barang_masuk WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($data) {
                // Delete from barang_masuk
                $sql = "DELETE FROM barang_masuk WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['id' => $id]);

                // Reduce stock
                $sql = "UPDATE barang SET jumlah_stok = GREATEST(0, jumlah_stok - :jumlah), updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :id_barang";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['jumlah' => $data['jumlah'], 'id_barang' => $data['id_barang'], 'created_by' => $created_by]);
            }
        }

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollback();
    }
}

// Get barang masuk by ID
function getBarangMasukById($id)
{
    global $pdo;
    
    $sql = "SELECT bm.*, b.nama_barang 
            FROM barang_masuk bm 
            JOIN barang b ON bm.id_barang = b.id 
            WHERE bm.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
