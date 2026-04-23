<?php
// insert_data.php
require_once '../config/database.php';

// Menambahkan data role ke tabel 'role' jika belum ada
function insertRole($name)
{
    global $pdo;
    $sql = "INSERT INTO role (name) VALUES (:name)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['name' => $name]);
}

// Menambahkan user ke tabel 'user'
function insertUser($username, $email, $password, $role_id)
{
    global $pdo;

    // Enkripsi password menggunakan password_hash
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role_id) 
            VALUES (:username, :email, :password, :role_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => $hashed_password,
        'role_id' => $role_id
    ]);
}

// Menambahkan role dan user otomatis saat file dijalankan
try {
    // Menambahkan role (Jika role belum ada)
    insertRole('superadmin');
    insertRole('manager');
    insertRole('karyawan');
    insertRole('guest');

    // Menambahkan user untuk masing-masing role
    insertUser('superadmin1', 'superadmin1@example.com', '123456', 1);
    insertUser('manager1', 'manager1@example.com', '123456', 2);
    insertUser('karyawan1', 'karyawan1@example.com', '123456', 3);
    insertUser('guest1', 'guest1@example.com', '123456', 4);

    echo "Data role dan user berhasil ditambahkan!";
} catch (PDOException $e) {
    echo "Gagal menambahkan data: " . $e->getMessage();
}
