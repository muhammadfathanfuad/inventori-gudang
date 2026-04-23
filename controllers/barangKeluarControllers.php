<?php
// barangKeluarController.php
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
                $result = addBarangKeluar(
                    $_POST['id_barang'],
                    $_POST['jumlah'],
                    $_POST['tanggal_keluar'],
                    $_POST['deskripsi'],
                    $_POST['created_by']
                );
if ($result) {
    if (isset($_SESSION['role_id']) && $_SESSION['role_id'] === 3) {
        header('Location: /views/karyawan/barang-keluar.php?success=created');
    } else {
        header('Location: /views/manager/barang-keluar.php?success=created');
    }
} else {
    if (isset($_SESSION['role_id']) && $_SESSION['role_id'] === 3) {
        header('Location: /views/karyawan/barang-keluar.php?error=insufficient_stock');
    } else {
        header('Location: /views/manager/barang-keluar.php?error=insufficient_stock');
    }
}
                exit;
                break;
                
            case 'update':
updateBarangKeluar(
    $_POST['id'],
    $_POST['id_barang'],
    $_POST['jumlah'],
    $_POST['tanggal_keluar'],
    $_POST['deskripsi'],
    $_POST['created_by']
);
if (isset($_SESSION['role_id']) && $_SESSION['role_id'] === 3) {
    header('Location: /views/karyawan/barang-keluar.php?success=updated');
} else {
    header('Location: /views/manager/barang-keluar.php?success=updated');
}
exit;
                break;
                
            case 'delete':
deleteBarangKeluar($_POST['id'], $_POST['created_by']);
if (isset($_SESSION['role_id']) && $_SESSION['role_id'] === 3) {
    header('Location: /views/karyawan/barang-keluar.php?success=deleted');
} else {
    header('Location: /views/manager/barang-keluar.php?success=deleted');
}
exit;
                break;
        }
    }
}

// Menambahkan barang keluar
function addBarangKeluar($barang_id, $jumlah, $tanggal_keluar, $deskripsi, $created_by)
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        // Check current stock
        $sql = "SELECT jumlah_stok FROM barang WHERE id = :barang_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['barang_id' => $barang_id]);
        $currentStock = $stmt->fetchColumn();

        if ($currentStock < $jumlah) {
            $pdo->rollback();
            return false; // Insufficient stock
        }

        // Insert ke tabel barang_keluar
        $sql = "INSERT INTO barang_keluar (id_barang, jumlah, tanggal_keluar, keterangan, created_by, created_at)
                VALUES (:id_barang, :jumlah, :tanggal_keluar, :keterangan, :created_by, CURRENT_TIMESTAMP)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id_barang' => $barang_id,
            'jumlah' => $jumlah,
            'tanggal_keluar' => $tanggal_keluar,
            'keterangan' => $deskripsi,
            'created_by' => $created_by
        ]);

        // Update stok barang
        $newStock = $currentStock - $jumlah;
        $sql = "UPDATE barang SET jumlah_stok = :new_stock, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :barang_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['new_stock' => $newStock, 'barang_id' => $barang_id, 'created_by' => $created_by]);

        // Update status barang setelah stok diupdate
        updateItemStatus($barang_id);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollback();
        error_log("addBarangKeluar error: " . $e->getMessage());
        return false;
    }
}

// Menampilkan daftar barang keluar
function getAllBarangKeluar()
{
    global $pdo;

    $sql = "SELECT bk.*, b.nama_barang, b.gambar, b.kategori, b.lokasi 
            FROM barang_keluar bk 
            JOIN barang b ON bk.id_barang = b.id 
            ORDER BY bk.created_at DESC";
    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Memperbarui data barang keluar
function updateBarangKeluar($id, $barang_id, $jumlah, $tanggal_keluar, $deskripsi, $created_by)
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        // Get old data
        $sql = "SELECT jumlah, id_barang FROM barang_keluar WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $oldData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($oldData) {
            // Check if we have enough stock for the update
            if ($oldData['id_barang'] == $barang_id) {
                // Same item, check if we can adjust
                $sql = "SELECT jumlah_stok FROM barang WHERE id = :barang_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['barang_id' => $barang_id]);
                $currentStock = $stmt->fetchColumn();
                
                $adjustedStock = $currentStock + $oldData['jumlah']; // Add back old quantity
                if ($adjustedStock < $jumlah) {
                    $pdo->rollback();
                    return false; // Insufficient stock
                }
            }

            // Update barang_keluar
            $sql = "UPDATE barang_keluar SET id_barang = :id_barang, jumlah = :jumlah, tanggal_keluar = :tanggal_keluar, 
                    keterangan = :keterangan WHERE id = :id AND created_by = :created_by";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id' => $id,
                'id_barang' => $barang_id,
                'jumlah' => $jumlah,
                'tanggal_keluar' => $tanggal_keluar,
                'keterangan' => $deskripsi,
                'created_by' => $created_by
            ]);

            // Adjust stock
            if ($oldData['id_barang'] == $barang_id) {
                // Same item, adjust the difference
                $stockDifference = $oldData['jumlah'] - $jumlah; // Positive means we return stock
                $sql = "UPDATE barang SET jumlah_stok = jumlah_stok + :difference, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :barang_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['difference' => $stockDifference, 'barang_id' => $barang_id, 'created_by' => $created_by]);
            } else {
                // Different item, return to old and subtract from new
                $sql = "UPDATE barang SET jumlah_stok = jumlah_stok + :old_jumlah, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :old_barang_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['old_jumlah' => $oldData['jumlah'], 'old_barang_id' => $oldData['id_barang'], 'created_by' => $created_by]);

                $sql = "UPDATE barang SET jumlah_stok = jumlah_stok - :jumlah, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :barang_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['jumlah' => $jumlah, 'barang_id' => $barang_id, 'created_by' => $created_by]);
            }

            updateItemStatus($oldData['id_barang']);
            if ($oldData['id_barang'] != $barang_id) {
                updateItemStatus($barang_id);
            }
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollback();
        return false;
    }
}

// Menghapus barang keluar
function deleteBarangKeluar($id, $created_by)
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        // Get data before delete
        $sql = "SELECT jumlah, id_barang FROM barang_keluar WHERE id = :id AND created_by = :created_by";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id, 'created_by' => $created_by]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            // Delete from barang_keluar
            $sql = "DELETE FROM barang_keluar WHERE id = :id AND created_by = :created_by";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id, 'created_by' => $created_by]);

            // Return stock
            $sql = "UPDATE barang SET jumlah_stok = jumlah_stok + :jumlah, updated_at = CURRENT_TIMESTAMP, created_by = :created_by WHERE id = :barang_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['jumlah' => $data['jumlah'], 'barang_id' => $data['id_barang'], 'created_by' => $created_by]);

            // Update status
            updateItemStatus($data['id_barang']);
        }

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollback();
    }
}

// Update item status based on current stock
function updateItemStatus($barang_id)
{
    global $pdo;
    
    $sql = "SELECT jumlah_stok FROM barang WHERE id = :barang_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['barang_id' => $barang_id]);
    $stock = $stmt->fetchColumn();
    
    if ($stock == 0) {
        $sql = "UPDATE barang SET status = 'terjual' WHERE id = :barang_id";
    } else {
        $sql = "UPDATE barang SET status = 'baik' WHERE id = :barang_id AND status = 'terjual'";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['barang_id' => $barang_id]);
}

// Get barang keluar by ID
function getBarangKeluarById($id)
{
    global $pdo;
    
    $sql = "SELECT bk.*, b.nama_barang 
            FROM barang_keluar bk 
            JOIN barang b ON bk.id_barang = b.id 
            WHERE bk.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
