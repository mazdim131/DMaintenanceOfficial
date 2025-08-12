<?php

$hostname = "Localhost";
$username = "root";
$password = "";
$database_name = "dimas";

$conn = mysqli_connect($hostname, $username, $password, $database_name);

if ($conn->connect_error) {
    echo "<script>alert('Koneksi database tidak ditemukan!');</script>";
    die('Error!');
} else {
    echo "<script>console.log('Koneksi database ready!');</script>";
}

?>