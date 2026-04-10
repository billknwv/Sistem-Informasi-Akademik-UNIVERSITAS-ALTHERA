<?php
include('../koneksi/koneksi.php');

if (isset($_POST['id_berita']) && isset($_POST['tanggal']) && isset($_POST['judul']) && isset($_POST['isi']) && isset($_POST['tipe'])) {
  $id = $_POST['id_berita'];
  $tanggal = $_POST['tanggal'];
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tipe = $_POST['tipe'];

  if (empty($tanggal) || empty($judul) || empty($isi) || empty($tipe)) {
    header("Location:edittentangalthera.php?data=$id&notif=editkosong");
  } else {
    $sql = "UPDATE `berita_althera`
            SET `tanggal` = '$tanggal',
                `judul` = '$judul',
                `isi` = '$isi',
                `tipe` = '$tipe'
            WHERE `id_berita_althera` = '$id'";
    mysqli_query($koneksi, $sql);
    header("Location:tentangalthera.php?notif=editberhasil");
  }
}
?>
