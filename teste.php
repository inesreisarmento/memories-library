<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Apenas tentativa de conexão
$host = '127.0.0.1';
$user = 'memorieslibrary_user';
$password = '1/lmHYubljBW9VLs';
$database = 'memorieslibrary_db';
$port = 3306;

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

echo "Conexão OK!";
?>
