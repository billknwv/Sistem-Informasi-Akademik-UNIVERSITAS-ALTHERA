<?php
include('../koneksi/koneksi.php');

if (isset($_POST['id_card'])) {
  $id_card = $_POST['id_card'];
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];

  if (!empty($_FILES['gambar']['name'])) {
    $gambar = $_FILES['gambar']['name'];
    $file_tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($file_tmp, "image/" . $gambar);
    $sql = "UPDATE `card_beranda` SET `judul`='$judul', `deskripsi`='$deskripsi', `gambar`='$gambar' WHERE `id_card`='$id_card'";
  } else {
    $sql = "UPDATE `card_beranda` SET `judul`='$judul', `deskripsi`='$deskripsi' WHERE `id_card`='$id_card'";
  }

  mysqli_query($koneksi, $sql);
  header("Location: card.php?notif=editberhasil");
}
?>
