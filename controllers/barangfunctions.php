<?php
// barangfunctions.php
require_once __DIR__ . '/../config/database.php';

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
