<?php
require_once __DIR__ . '/../config/database.php';

try {
    // Create barang table
    $sql_barang = "
    CREATE TABLE IF NOT EXISTS barang (
        id INT AUTO_INCREMENT PRIMARY KEY,
        gambar VARCHAR(255),
        nama_barang VARCHAR(100) NOT NULL,
        deskripsi TEXT,
        kategori VARCHAR(50),
        jumlah_stok INT NOT NULL,
        harga_satuan DECIMAL(10,2) NOT NULL,
        tanggal_masuk DATE,
        tanggal_kadaluarsa DATE,
        supplier VARCHAR(100),
        lokasi VARCHAR(100),
        status VARCHAR(50) DEFAULT 'baik',
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (created_by) REFERENCES users(id)
    )";

    $pdo->exec($sql_barang);
    echo "Barang table created successfully!\n";

    // Create barang_masuk table
    $sql_barang_masuk = "
    CREATE TABLE IF NOT EXISTS barang_masuk (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_barang INT NOT NULL,
        jumlah INT NOT NULL,
        tanggal_masuk DATE NOT NULL,
        tanggal_kadaluarsa DATE NULL,
        supplier VARCHAR(100) NULL,
        keterangan TEXT,
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_barang) REFERENCES barang(id) ON DELETE CASCADE,
        FOREIGN KEY (created_by) REFERENCES users(id)
    )";

    $pdo->exec($sql_barang_masuk);
    echo "Barang masuk table created successfully!\n";

    // Create barang_keluar table
    $sql_barang_keluar = "
    CREATE TABLE IF NOT EXISTS barang_keluar (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_barang INT NOT NULL,
        jumlah INT NOT NULL,
        tanggal_keluar DATE NOT NULL,
        tujuan VARCHAR(100),
        keterangan TEXT,
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_barang) REFERENCES barang(id) ON DELETE CASCADE,
        FOREIGN KEY (created_by) REFERENCES users(id)
    )";

    $pdo->exec($sql_barang_keluar);
    echo "Barang keluar table created successfully!\n";

    echo "All tables created successfully!";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
}
