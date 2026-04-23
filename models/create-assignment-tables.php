<?php
require_once __DIR__ . '/../config/database.php';

try {
    // Create user_assignments table
    $sql_assignments = "
    CREATE TABLE IF NOT EXISTS user_assignments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        assigned_by INT,
        task_type VARCHAR(50),
        status VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (assigned_by) REFERENCES users(id)
    )";

    // Create notifications table
    $sql_notifications = "
    CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        title VARCHAR(100),
        message TEXT,
        type VARCHAR(50),
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";

    // Create barang_keluar table
    $sql_barang_keluar = "
    CREATE TABLE IF NOT EXISTS barang_keluar (
        id INT AUTO_INCREMENT PRIMARY KEY,
        barang_id INT,
        jumlah_keluar INT,
        tujuan VARCHAR(100),
        alasan TEXT,
        tanggal_keluar DATE,
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (barang_id) REFERENCES barang(id),
        FOREIGN KEY (created_by) REFERENCES users(id)
    )";

    // Execute the SQL statements
    $pdo->exec($sql_assignments);
    $pdo->exec($sql_notifications);
    $pdo->exec($sql_barang_keluar);

    echo "Tables created successfully!";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
}
