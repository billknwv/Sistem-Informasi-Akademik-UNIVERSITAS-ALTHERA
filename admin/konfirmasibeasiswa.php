<?php
include('../koneksi/koneksi.php');

if (isset($_POST['kategori']) && isset($_POST['nama'])) {
  $kategori = $_POST['kategori'];
  $nama = $_POST['nama'];

  if (empty($kategori) || empty($nama)) {
    header("Location: tambahbeasiswa.php?notif=tambahkosong");
  } else {
    $sql = "INSERT INTO beasiswa (id_kategori, nama_beasiswa) 
            VALUES ('$kategori', '$nama')";
    mysqli_query($koneksi, $sql);
    header("Location: beasiswa.php?notif=tambahberhasil");
  }
}
?>
