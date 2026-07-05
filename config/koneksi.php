<?php
/**
 * config/koneksi.php
 * Koneksi database menggunakan mysqli (prosedural) - tanpa PDO.
 */

$host     = "localhost";
$user     = "root";
$pass     = "";
$dbname   = "db_smarttone";

$koneksi = mysqli_connect($host, $user, $pass, $dbname);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
