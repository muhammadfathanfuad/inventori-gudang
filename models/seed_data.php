<?php
// seed_data.php
// Script to populate the database with a lot of dummy data for testing

require_once __DIR__ . '/../config/database.php';

try {
    $pdo->beginTransaction();

    echo "Memulai proses seeding data...\n";

    // 1. Tambah Users tambahan (Karyawan)
    $usersData = [];
    for ($i = 2; $i <= 10; $i++) {
        $username = "karyawan" . $i;
        $email = "karyawan{$i}@example.com";
        $password = password_hash("123456", PASSWORD_DEFAULT);
        $role_id = 3; // karyawan
        
        $sql = "INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email, $password, $role_id]);
        $usersData[] = $pdo->lastInsertId();
    }
    echo "- Berhasil menambahkan " . count($usersData) . " akun karyawan tambahan.\n";

    // 2. Tambah Barang
    $kategori_list = ['Elektronik', 'Peralatan Kantor', 'Bahan Baku', 'Alat Kebersihan', 'Lainnya'];
    $supplier_list = ['PT. Maju Mundur', 'CV. Sukses Selalu', 'Toko Berkah', 'PT. Global Sentosa', 'Supplier A', 'Supplier B'];
    $lokasi_list = ['Gudang A', 'Gudang B', 'Gudang C', 'Rak 1', 'Rak 2', 'Rak 3', 'Lemari 1'];
    
    $barangData = [];
    for ($i = 1; $i <= 50; $i++) {
        $nama_barang = "Barang Sampel " . str_pad($i, 3, "0", STR_PAD_LEFT);
        $deskripsi = "Ini adalah deskripsi untuk barang sampel ke-" . $i;
        $kategori = $kategori_list[array_rand($kategori_list)];
        $jumlah_stok = rand(10, 500);
        $harga_satuan = rand(10, 100) * 1000;
        
        $tgl_masuk = date('Y-m-d', strtotime('-' . rand(1, 365) . ' days'));
        $tgl_kadaluarsa = date('Y-m-d', strtotime('+' . rand(-30, 365) . ' days'));
        
        $supplier = $supplier_list[array_rand($supplier_list)];
        $lokasi = $lokasi_list[array_rand($lokasi_list)];
        $created_by = 2; // Manager (ID 2 dari insert_data.php)
        
        // Cek status
        $status = 'baik';
        if ($jumlah_stok == 0) $status = 'terjual';
        elseif (strtotime($tgl_kadaluarsa) <= time()) $status = 'rusak';
        
        $sql = "INSERT INTO barang (nama_barang, deskripsi, kategori, jumlah_stok, harga_satuan, tanggal_masuk, tanggal_kadaluarsa, supplier, lokasi, status, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama_barang, $deskripsi, $kategori, $jumlah_stok, $harga_satuan, $tgl_masuk, $tgl_kadaluarsa, $supplier, $lokasi, $status, $created_by]);
        $barangData[] = $pdo->lastInsertId();
    }
    echo "- Berhasil menambahkan " . count($barangData) . " data barang beragam.\n";

    // 3. Tambah Barang Masuk & Barang Keluar
    $masukCount = 0;
    $keluarCount = 0;
    foreach ($barangData as $id_barang) {
        // Barang Masuk (1-3 transaksi per barang)
        for ($j = 0; $j < rand(1, 3); $j++) {
            $jumlah = rand(10, 100);
            $tgl_masuk = date('Y-m-d', strtotime('-' . rand(1, 100) . ' days'));
            $sql = "INSERT INTO barang_masuk (id_barang, jumlah, tanggal_masuk, keterangan, created_by) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_barang, $jumlah, $tgl_masuk, 'Restock reguler', 2]);
            $masukCount++;
        }
        
        // Barang Keluar (0-2 transaksi per barang)
        for ($j = 0; $j < rand(0, 2); $j++) {
            $jumlah = rand(1, 10);
            $tgl_keluar = date('Y-m-d', strtotime('-' . rand(1, 50) . ' days'));
            $sql = "INSERT INTO barang_keluar (id_barang, jumlah, tanggal_keluar, tujuan, keterangan, created_by) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_barang, $jumlah, $tgl_keluar, 'Divisi Operasional', 'Kebutuhan harian', 2]);
            $keluarCount++;
        }
    }
    echo "- Berhasil menambahkan $masukCount riwayat barang masuk.\n";
    echo "- Berhasil menambahkan $keluarCount riwayat barang keluar.\n";

    // 4. Tambah Tugas Karyawan
    $tugasCount = 0;
    $status_tugas = ['ditugaskan', 'on progres', 'selesai'];
    
    // Asign tasks to existing karyawan (id 3) and new karyawans
    $allKaryawanIds = array_merge([3], $usersData); 
    
    for ($i = 1; $i <= 30; $i++) {
        $id_user = $allKaryawanIds[array_rand($allKaryawanIds)];
        $id_barang = $barangData[array_rand($barangData)];
        $status = $status_tugas[array_rand($status_tugas)];
        
        $tgl_tugas = date('Y-m-d', strtotime('-' . rand(1, 30) . ' days'));
        $deadline = date('Y-m-d', strtotime($tgl_tugas . ' + ' . rand(1, 7) . ' days'));
        
        $sql = "INSERT INTO tugas_karyawan (id_user, id_barang, status, message, assigned_by, tanggal_penugasan, deadline) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_user, $id_barang, $status, "Tolong cek kondisi dan stok barang ini secara menyeluruh.", 2, $tgl_tugas, $deadline]);
        $tugasCount++;
    }
    echo "- Berhasil menambahkan $tugasCount penugasan karyawan.\n";

    $pdo->commit();
    echo "\n=== Seeding Selesai Sukses! ===\n";

} catch (PDOException $e) {
    $pdo->rollBack();
    echo "Seeding Error: " . $e->getMessage() . "\n";
}
