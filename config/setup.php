<?php
// setup.php
// Script to initialize the Inventory_Gudang database automatically

require_once __DIR__ . '/env.php';
loadEnv(__DIR__ . '/../.env');

$host = $_ENV['DB_HOST'] ?? 'localhost';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? '';
$dbname = $_ENV['DB_NAME'] ?? 'db_inventory';

try {
    $pdo_test = new PDO("mysql:host=$host", $user, $pass);
    $pdo_test->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed to database server (Host: $host): " . $e->getMessage());
}

echo "<h2>Database Setup for Inventory Gudang</h2>";
echo "Connected successfully to MySQL server (Host: <b>$host</b>).<br>";

// 1. Create database
try {
    $pdo_test->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    echo "Database `$dbname` created/verified successfully.<br>";
} catch (PDOException $e) {
    die("Error creating database: " . $e->getMessage());
}

echo "<hr>";

// 2. Create tables and default user by including the model script
// The model script will output text, so we wrap it
echo "<h3>Executing Table Creation Script...</h3><pre>";

// The models directory is in the root directory (one level up from config)
$models_dir = __DIR__ . '/../models';

if (is_dir($models_dir)) {
    // Temporarily change directory so require_once in models work
    $old_dir = getcwd();
    chdir($models_dir);

    // Initialize user and role tables first
    echo "Initializing role and user tables...<br>";
    require_once 'create-tables.php';
    require_once 'insert_data.php';
    echo "<br>";

    require_once 'create-barang-table.php';
    chdir($old_dir);
} else {
    echo "Error: Models directory not found at $models_dir <br>";
}

echo "</pre>";

echo "<hr>";
echo "<h3>Setup Complete! <a href='../views/login/auth-login.php'>Go to App</a></h3>";
?>
