<?php
include('../koneksi/koneksi.php');

if (isset($_POST['id_fakultas'])) {
  $id = $_POST['id_fakultas'];
  $nama = $_POST['nama'];
  $deskripsi = $_POST['deskripsi'];

  // Jika ada upload gambar baru
  if (!empty($_FILES['gambar']['name'])) {
    $file = $_FILES['gambar']['name'];
    $temp = $_FILES['gambar']['tmp_name'];
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $nama_file = "fakultas_" . time() . '.' . $ext;

    // Hapus gambar lama jika ada
    $sql_gambar_lama = "SELECT `gambar_fakultas` FROM `fakultas` WHERE `id_fakultas` = '$id'";
    $query_lama = mysqli_query($koneksi, $sql_gambar_lama);
    $data_lama = mysqli_fetch_assoc($query_lama);
    if (!empty($data_lama['gambar_fakultas']) && file_exists("gambar/fakultas/" . $data_lama['gambar_fakultas'])) {
      unlink("gambar/fakultas/" . $data_lama['gambar_fakultas']);
    }

    move_uploaded_file($temp, "gambar/fakultas/" . $nama_file);

    $sql = "UPDATE `fakultas` SET 
              `nama_fakultas` = '$nama', 
              `desk_fakultas` = '$deskripsi',
              `gambar_fakultas` = '$nama_file' 
            WHERE `id_fakultas` = '$id'";
  } else {
    $sql = "UPDATE `fakultas` SET 
              `nama_fakultas` = '$nama', 
              `desk_fakultas` = '$deskripsi' 
            WHERE `id_fakultas` = '$id'";
  }

  mysqli_query($koneksi, $sql);
  header("Location:fakultas.php?notif=editberhasil");
}
?>
