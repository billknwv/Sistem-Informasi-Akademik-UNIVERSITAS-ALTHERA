<?php
include('../koneksi/koneksi.php');

if (isset($_POST['judul']) && isset($_POST['deskripsi'])) {
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];

  if (!empty($_FILES['gambar']['name'])) {
    $gambar = $_FILES['gambar']['name'];
    $file_tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($file_tmp, "image/" . $gambar);
  } else {
    $gambar = "";
  }

  $sql = "INSERT INTO `card_beranda` (`judul`, `deskripsi`, `gambar`) 
          VALUES ('$judul', '$deskripsi', '$gambar')";
  mysqli_query($koneksi, $sql);

  header("Location: card.php?notif=tambahberhasil");
}
?>
