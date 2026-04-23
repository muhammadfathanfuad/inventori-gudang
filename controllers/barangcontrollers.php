<?php
// barangController.php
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
            $gambar_path = '';
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = __DIR__ . '/../assets/images/barang/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $file_extension;
                $gambar_path = 'assets/images/barang/' . $filename;
                move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $filename);
            }

            addBarang(
                $gambar_path,
                $_POST['nama_barang'],
                $_POST['deskripsi'],
                $_POST['kategori'],
                $_POST['harga_satuan'],
                $_POST['lokasi'],
                $_POST['created_by']
            );
            header('Location: /views/manager/barang.php?success=created');
            exit;
            break;

        case 'update':
            $gambar_path = null;
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = __DIR__ . '/../assets/images/barang/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $file_extension;
                $gambar_path = 'assets/images/barang/' . $filename;
                move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $filename);
            }

            updateBarang(
                $_POST['id'],
                $gambar_path,
                $_POST['nama_barang'],
                $_POST['deskripsi'],
                $_POST['kategori'],
                $_POST['harga_satuan'],
                $_POST['lokasi'],
                $_POST['created_by']
            );
            header('Location: /views/manager/barang.php?success=updated');
            exit;
            break;

        case 'update_modal':
            $id = $_POST['id'];
            $barang_masuk_id = $_POST['barang_masuk_id'];
            $created_by = $_POST['created_by'];
            $deskripsi = $_POST['deskripsi'];
            $jumlah_stok = $_POST['jumlah_stok'];
            $tanggal_masuk = $_POST['tanggal_masuk'];
            $tanggal_kadaluarsa = $_POST['tanggal_kadaluarsa'];
            $supplier = $_POST['supplier'];

            // Include barangmasukcontrollers.php to use updateBarangMasuk function
            require_once __DIR__ . '/barangmasukcontrollers.php';

            // Update jumlah_stok using existing function
            updateStok($id, $jumlah_stok);

            // Update deskripsi in barang table
            $sql = "UPDATE barang SET deskripsi = :deskripsi, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND created_by = :created_by";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'deskripsi' => $deskripsi,
                'id' => $id,
                'created_by' => $created_by
            ]);

            // Update barang_masuk record using the proper updateBarangMasuk function with id
            $result = updateBarangMasuk(
                $barang_masuk_id,
                $id,
                $jumlah_stok,
                $tanggal_masuk,
                $tanggal_kadaluarsa,
                $supplier,
                '', // keterangan empty
                $created_by,
                $_SESSION['role'] ?? ''
            );

            header('Location: /views/karyawan/daftar-barang.php?success=updated');
            exit;
            break;

            case 'delete':
                deleteBarang($_POST['id'], $_POST['created_by']);
                header('Location: /views/manager/barang.php?success=deleted');
                exit;
                break;
        }
    }
}

// Menambahkan barang baru (hanya data dasar)
function addBarang($gambar_path, $nama_barang, $deskripsi, $kategori, $harga_satuan, $lokasi, $created_by)
{
    global $pdo;

    $sql = "INSERT INTO barang (gambar, nama_barang, deskripsi, kategori, harga_satuan, lokasi, status, created_by)
            VALUES (:gambar, :nama_barang, :deskripsi, :kategori, :harga_satuan, :lokasi, 'baik', :created_by)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'gambar' => $gambar_path,
        'nama_barang' => $nama_barang,
        'deskripsi' => $deskripsi,
        'kategori' => $kategori,
        'harga_satuan' => $harga_satuan,
        'lokasi' => $lokasi,
        'created_by' => $created_by
    ]);

    return $pdo->lastInsertId();
}

// Menampilkan daftar barang dengan status dan notifikasi
function getAllBarang()
{
    global $pdo;

    // Update status barang yang kadaluarsa
    updateExpiredItems();

    $sql = "SELECT b.*, 
            (SELECT COUNT(*) FROM tugas_karyawan tk WHERE tk.id_barang = b.id AND tk.status IN ('ditugaskan', 'on progres')) as tugas_aktif_count,
            CASE 
                WHEN b.status = 'terjual' OR b.jumlah_stok = 0 THEN 'danger'
                WHEN b.status = 'rusak' THEN 'danger'
                WHEN b.jumlah_stok <= 5 THEN 'warning'
                ELSE ''
            END as row_class
            FROM barang b 
            ORDER BY b.created_at DESC";
    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Memperbarui data barang
function updateBarang($id, $gambar_path, $nama_barang, $deskripsi, $kategori, $harga_satuan, $lokasi, $created_by)
{
    global $pdo;

    if ($gambar_path) {
        $sql = "UPDATE barang SET gambar = :gambar, nama_barang = :nama_barang, deskripsi = :deskripsi, 
                kategori = :kategori, harga_satuan = :harga_satuan, lokasi = :lokasi, 
                updated_at = CURRENT_TIMESTAMP WHERE id = :id AND created_by = :created_by";
        $params = [
            'id' => $id,
            'gambar' => $gambar_path,
            'nama_barang' => $nama_barang,
            'deskripsi' => $deskripsi,
            'kategori' => $kategori,
            'harga_satuan' => $harga_satuan,
            'lokasi' => $lokasi,
            'created_by' => $created_by
        ];
    } else {
        $sql = "UPDATE barang SET nama_barang = :nama_barang, deskripsi = :deskripsi, 
                kategori = :kategori, harga_satuan = :harga_satuan, lokasi = :lokasi, 
                updated_at = CURRENT_TIMESTAMP WHERE id = :id AND created_by = :created_by";
        $params = [
            'id' => $id,
            'nama_barang' => $nama_barang,
            'deskripsi' => $deskripsi,
            'kategori' => $kategori,
            'harga_satuan' => $harga_satuan,
            'lokasi' => $lokasi,
            'created_by' => $created_by
        ];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
}

    // Memperbarui jumlah stok barang
    function updateStok($id, $jumlah_stok)
    {
        global $pdo;

        $sql = "UPDATE barang SET jumlah_stok = :jumlah_stok, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['jumlah_stok' => $jumlah_stok, 'id' => $id]);

        // Update status jika stok habis
        if ($jumlah_stok == 0) {
            $sql = "UPDATE barang SET status = 'terjual' WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
        } else {
            $sql = "UPDATE barang SET status = 'baik' WHERE id = :id AND status = 'terjual'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
        }
    }

// Menghapus barang
function deleteBarang($id, $created_by)
{
    global $pdo;

    $sql = "DELETE FROM barang WHERE id = :id AND created_by = :created_by";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id, 'created_by' => $created_by]);
}

// Update status barang yang kadaluarsa
function updateExpiredItems()
{
    global $pdo;

    $sql = "UPDATE barang 
            SET status = 'rusak' 
            WHERE tanggal_kadaluarsa <= CURDATE() 
            AND status = 'baik'";
    $pdo->exec($sql);
}

// Update status barang yang habis
function updateSoldOutItems()
{
    global $pdo;

    $sql = "UPDATE barang SET status = 'terjual' WHERE jumlah_stok = 0 AND status != 'terjual'";
    $pdo->exec($sql);
}

// Get barang by ID
function getBarangById($id)
{
    global $pdo;

    $sql = "SELECT * FROM barang WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get notifications for low stock and expired items
function getBarangNotifications()
{
    global $pdo;
    
    $notifications = [];
    
    // Low stock items (<=5)
    $sql = "SELECT nama_barang, jumlah_stok FROM barang WHERE jumlah_stok <= 5 AND jumlah_stok > 0 AND status = 'baik'";
    $stmt = $pdo->query($sql);
    $lowStock = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($lowStock as $item) {
        $notifications[] = [
            'type' => 'warning',
            'message' => "Stok {$item['nama_barang']} hampir habis ({$item['jumlah_stok']} tersisa)"
        ];
    }
    
    // Expired items
    $sql = "SELECT DISTINCT nama_barang 
            FROM barang 
            WHERE tanggal_kadaluarsa <= CURDATE() AND status = 'baik'";
    $stmt = $pdo->query($sql);
    $expired = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($expired as $item) {
        $notifications[] = [
            'type' => 'danger',
            'message' => "Barang {$item['nama_barang']} telah kadaluarsa"
        ];
    }
    
    // Near expiry items (7 days)
    $sql = "SELECT DISTINCT nama_barang, tanggal_kadaluarsa
            FROM barang 
            WHERE tanggal_kadaluarsa > CURDATE() 
            AND tanggal_kadaluarsa <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            AND status = 'baik'";
    $stmt = $pdo->query($sql);
    $nearExpiry = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($nearExpiry as $item) {
        $daysLeft = floor((strtotime($item['tanggal_kadaluarsa']) - time()) / (60 * 60 * 24));
        $notifications[] = [
            'type' => 'warning',
            'message' => "Barang {$item['nama_barang']} akan kadaluarsa dalam {$daysLeft} hari"
        ];
    }
    
    // Sold out items
    $sql = "SELECT nama_barang FROM barang WHERE status = 'terjual'";
    $stmt = $pdo->query($sql);
    $soldOut = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($soldOut as $item) {
        $notifications[] = [
            'type' => 'info',
            'message' => "Barang {$item['nama_barang']} telah habis terjual"
        ];
    }
    
    return $notifications;
}

// New function to get barang assigned to a specific user
function getBarangByUserId($userId)
{
    global $pdo;

    $sql = "SELECT DISTINCT b.* 
            FROM barang b
            INNER JOIN tugas_karyawan tk ON b.id = tk.id_barang
            WHERE tk.id_user = :userId AND tk.status = 'on progres'
            ORDER BY b.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['userId' => $userId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
