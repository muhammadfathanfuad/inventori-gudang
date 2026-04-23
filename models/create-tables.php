<?php
// create_tables.php
require_once '../config/database.php';

// SQL untuk membuat tabel 'role'
$sql_role = "
    CREATE TABLE IF NOT EXISTS role (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );
";

// SQL untuk membuat tabel 'users'
$sql_user = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        gambar VARCHAR(255) DEFAULT NULL,
        role_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (role_id) REFERENCES role(id)
    );
";

try {
    // Menjalankan query untuk membuat tabel
    $pdo->exec($sql_role);
    $pdo->exec($sql_user);

    $sql_tugas = "
    CREATE TABLE IF NOT EXISTS tugas_karyawan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_user INT NOT NULL,
        id_barang INT NOT NULL,
        status VARCHAR(50) DEFAULT 'ditugaskan',
        message TEXT,
        assigned_by INT,
        tanggal_penugasan DATE,
        deadline DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (id_barang) REFERENCES barang(id) ON DELETE CASCADE,
        FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql_tugas);

    echo "Tabel 'role', 'users', dan 'tugas_karyawan' berhasil dibuat!";
} catch (PDOException $e) {
    echo "Gagal membuat tabel: " . $e->getMessage();
}
