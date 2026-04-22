<?php
// Menyertakan file koneksi database
include "function.php";

// ============================================================
// FUNGSI TAMBAH TUGAS
// Dijalankan saat tombol "Simpan" di modal tambah ditekan
// Menggunakan Prepared Statement agar aman dari SQL Injection
// ============================================================
if (isset($_POST["tambahTugas"])) {

  // Mengambil data dari form
  // trim() digunakan untuk menghapus spasi di awal dan akhir teks
  $taskname  = trim($_POST['taskname']);
  $status    = $_POST['status'];
  $prioritas = $_POST['prioritas'];
  $tanggal   = $_POST['tanggal'];

  // Whitelist validasi: hanya nilai tertentu yang diizinkan
  // Ini mencegah user mengirim nilai sembarangan lewat form/Postman
  $status_valid    = ['selesai', 'belum selesai'];
  $prioritas_valid = ['tinggi', 'sedang', 'rendah'];

  // Cek: nama tugas tidak boleh kosong setelah spasi dihapus
  if (empty($taskname)) {
    echo "<script>alert('Nama tugas tidak boleh kosong!');</script>";

  // Cek: status dan prioritas harus salah satu dari nilai yang diizinkan
  } elseif (!in_array($status, $status_valid) || !in_array($prioritas, $prioritas_valid)) {
    echo "<script>alert('Input tidak valid!');</script>";

  // Cek: format tanggal harus YYYY-MM-DD (contoh: 2025-04-22)
  // preg_match digunakan untuk mencocokkan pola teks dengan regex
  } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    echo "<script>alert('Format tanggal tidak valid!');</script>";

  } else {
    // Prepared Statement: query disiapkan dulu sebelum diisi data
    // Tanda tanya (?) adalah placeholder pengganti nilai asli
    // Cara ini mencegah SQL Injection karena data dan query dipisah
    $stmt = $con->prepare("INSERT INTO todolist (taskname, status, prioritas, tanggal) VALUES (?, ?, ?, ?)");

    // bind_param: mengisi setiap tanda tanya dengan variabel
    // "ssss" artinya 4 parameter, semuanya bertipe string (s)
    $stmt->bind_param("ssss", $taskname, $status, $prioritas, $tanggal);

    // execute() menjalankan query ke database
    if ($stmt->execute()) {
      // Jika berhasil, kembali ke halaman utama
      header("Location: index.php");
      // exit() wajib setelah header redirect
      // agar kode di bawahnya tidak ikut dieksekusi
      exit;
    } else {
      echo "<script>alert('Gagal menambah tugas!');</script>";
    }

    // Menutup prepared statement, membebaskan memori
    $stmt->close();
  }
}

// ============================================================
// FUNGSI EDIT TUGAS
// Dijalankan saat tombol "Simpan" di modal edit ditekan
// ID tugas dikirim lewat input hidden di dalam form edit
// ============================================================
if (isset($_POST["editTugas"])) {

  // (int) = type casting: memaksa nilai jadi angka bulat
  // Ini penting karena ID tidak boleh mengandung huruf atau simbol
  $id        = (int) $_POST['id'];
  $taskname  = trim($_POST['taskname']);
  $status    = $_POST['status'];
  $prioritas = $_POST['prioritas'];
  $tanggal   = $_POST['tanggal'];

  $status_valid    = ['selesai', 'belum selesai'];
  $prioritas_valid = ['tinggi', 'sedang', 'rendah'];

  // Validasi data, sama seperti fungsi tambah
  if (empty($taskname)) {
    echo "<script>alert('Nama tugas tidak boleh kosong!');</script>";

  } elseif (!in_array($status, $status_valid) || !in_array($prioritas, $prioritas_valid)) {
    echo "<script>alert('Input tidak valid!');</script>";

  } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    echo "<script>alert('Format tanggal tidak valid!');</script>";

  } elseif ($id <= 0) {
    // ID harus angka positif (minimal 1)
    echo "<script>alert('ID tugas tidak valid!');</script>";

  } else {
    // Prepared Statement untuk UPDATE
    // "ssssi" = 4 string (s) dan 1 integer (i) untuk WHERE id
    $stmt = $con->prepare("UPDATE todolist SET taskname=?, status=?, prioritas=?, tanggal=? WHERE id=?");
    $stmt->bind_param("ssssi", $taskname, $status, $prioritas, $tanggal, $id);

    if ($stmt->execute()) {
      header("Location: index.php");
      exit;
    } else {
      echo "<script>alert('Gagal mengedit tugas!');</script>";
    }

    $stmt->close();
  }
}

// ============================================================
// FUNGSI HAPUS TUGAS
// Dijalankan saat user klik tombol hapus dan konfirmasi "OK"
// ID tugas dikirim lewat URL: fungsiCRUD.php?hapus=5
// ============================================================
if (isset($_GET['hapus'])) {

  // (int) casting wajib untuk data yang datang dari URL
  // Karena URL bisa dimanipulasi oleh siapapun
  $id = (int) $_GET['hapus'];

  // Hanya proses jika ID valid (angka positif)
  if ($id > 0) {
    // Prepared Statement untuk DELETE
    // "i" = tipe integer
    $stmt = $con->prepare("DELETE FROM todolist WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
  }

  // Redirect kembali ke halaman utama setelah proses hapus
  header("Location: index.php");
  exit;
}
