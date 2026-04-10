<?php
include('../koneksi/koneksi.php');

if (isset($_POST['id']) && isset($_POST['kategori']) && isset($_POST['nama'])) {
  $id = $_POST['id'];
  $kategori = $_POST['kategori'];
  $nama = $_POST['nama'];

  if (empty($kategori) || empty($nama)) {
    header("Location: editbeasiswa.php?data=$id&notif=editkosong");
  } else {
    $sql = "UPDATE beasiswa 
            SET id_kategori='$kategori', nama_beasiswa='$nama' 
            WHERE id='$id'";
    mysqli_query($koneksi, $sql);
    header("Location: beasiswa.php?notif=editberhasil");
  }
}
?>
