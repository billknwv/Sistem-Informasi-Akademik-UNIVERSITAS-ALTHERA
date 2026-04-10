<?php
include('../koneksi/koneksi.php');

if (isset($_POST['kategori']) && isset($_POST['judul']) && isset($_POST['deskripsi']) && isset($_POST['id'])) {
  $kategori = $_POST['kategori'];
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];
  $id = $_POST['id'];

  if (empty($kategori) || empty($judul) || empty($deskripsi)) {
    header("Location: editseleksimasuk.php?data=$id&notif=editkosong");
  } else {
    $sql = "UPDATE seleksi_masuk 
            SET kategori='$kategori', judul='$judul', deskripsi='$deskripsi' 
            WHERE id_seleksi_masuk='$id'";
    mysqli_query($koneksi, $sql);
    header("Location: seleksimasuk.php?notif=editberhasil");
  }
}
?>
