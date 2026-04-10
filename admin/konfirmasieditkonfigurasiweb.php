<?php
session_start();
include('../koneksi/koneksi.php');

if (isset($_POST['nama_univ'])) {
  $nama_univ = $_POST['nama_univ'];

  // Jika ada file logo baru yang diupload
  if (!empty($_FILES['foto']['name'])) {
    $lokasi_file = $_FILES['foto']['tmp_name'];
    $nama_file = $_FILES['foto']['name'];
    $direktori = 'image/' . $nama_file;
    move_uploaded_file($lokasi_file, $direktori);

    // Update termasuk logo
    $sql = "UPDATE konfigurasi_web SET foto='$nama_file', nama_univ='$nama_univ'";
    mysqli_query($koneksi, $sql);
  } else {
    // Update tanpa ubah logo
    $sql = "UPDATE konfigurasi_web SET nama_univ='$nama_univ'";
    mysqli_query($koneksi, $sql);
  }

  header("Location:konfigurasiweb.php?notif=editberhasil");
}
