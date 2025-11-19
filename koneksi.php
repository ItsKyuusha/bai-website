<?php

$host = 'localhost';
$user = 'root';     
$pass = '';         
$dbname = 'db_bai'; 

function koneksiDB() {
    $conn = mysqli_connect($GLOBALS['host'], $GLOBALS['user'], $GLOBALS['pass'], $GLOBALS['dbname']);
    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
    return $conn;
}
?>
