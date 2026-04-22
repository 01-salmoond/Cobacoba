<?php
// ============================================================
// function.php - Koneksi ke Database
// File ini diinclude di setiap halaman yang butuh database
// ============================================================

// mysqli = ekstensi PHP untuk koneksi ke MySQL
// Parameter: host, username, password, nama_database
$con = new mysqli("localhost", "root", "", "dbtugasharian");

// Mengecek apakah koneksi berhasil atau tidak
// connect_error akan berisi pesan error jika koneksi gagal
if ($con->connect_error) {
  // die() akan menghentikan program dan menampilkan pesan error
  die("Koneksi gagal: " . $con->connect_error);
}

// Mengatur encoding karakter ke UTF-8
// Ini penting agar teks bahasa Indonesia tampil dengan benar
$con->set_charset("utf8");
