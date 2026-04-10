<?php
include('../koneksi/koneksi.php');

if (isset($_POST['tanggal']) && isset($_POST['judul']) && isset($_POST['isi']) && isset($_POST['tipe'])) {
  $tanggal = $_POST['tanggal'];
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tipe = $_POST['tipe'];

  if (empty($tanggal) || empty($judul) || empty($isi) || empty($tipe)) {
    header("Location:tambahtentanglthera.php?notif=tambahkosong");
  } else {
    $sql = "INSERT INTO `berita_althera` (`tanggal`, `judul`, `isi`, `tipe`) 
            VALUES ('$tanggal', '$judul', '$isi', '$tipe')";
    mysqli_query($koneksi, $sql);
    header("Location:tentangalthera.php?notif=tambahberhasil");
  }
}
?>
