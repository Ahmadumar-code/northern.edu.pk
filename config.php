<?php
// // config.php
// $host = 'localhost';

// $dbname = 'nu_users';
// $username = 'root';
// $password = '';

// try {
//     $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//     $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
//     // For testing
// } catch (PDOException $e) {
//     die("Connection failed: " . $e->getMessage());
// }

// // config.php - SIMPLE VERSION
// $host = 'localhost';
// $user = 'root';
// $pass = '';
// $dbname = 'nu_users'; // Correct database name


    // blow code is for cpanel start here comment this code when work on local from here 

$host = 'localhost';

$dbname = 'nu_users';
$username = 'root';
$password = '';

try {
    $pdo = new PDO( "mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // For testing
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// config.php - SIMPLE VERSION
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'nu_users'; // Correct database name




//  code for server end here 



// Try to connect
$conn = @new mysqli($host, $user, $pass, $dbname);

// If connection fails, try to create database
if ($conn->connect_error) {
    $temp_conn = new mysqli($host, $user, $pass);
    if (!$temp_conn->connect_error) {
        $temp_conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
        $temp_conn->close();

        // Try again
        $conn = new mysqli($host, $user, $pass, $dbname);
    }
}

// If still error, show simple message
if ($conn->connect_error) {
    // For debugging - show error
    echo "Database Error: " . $conn->connect_error;
    exit();
}

$conn->set_charset("utf8mb4");
