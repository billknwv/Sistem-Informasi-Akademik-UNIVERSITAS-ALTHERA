<?php
include('../koneksi/koneksi.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = $_POST['id_penelitian'];
  $judul = $_POST['judul_penelitian'];
  $deskripsi = $_POST['desk_penelitian'];
  $nomor = $_POST['num_penelitian'];

  // Update gambar jika diunggah
  if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $nama_file = $_FILES['gambar']['name'];
    $tmp_file = $_FILES['gambar']['tmp_name'];
    $folder = 'image/' . $nama_file;

    move_uploaded_file($tmp_file, $folder);

    // Update semua termasuk gambar
    $sql = "UPDATE `penelitian` SET 
            `judul_penelitian`='$judul',
            `desk_penelitian`='$deskripsi',
            `num_penelitian`='$nomor',
            `img_penelitian`='$nama_file'
            WHERE `id_penelitian`='$id'";
  } else {
    // Update tanpa mengganti gambar
    $sql = "UPDATE `penelitian` SET 
            `judul_penelitian`='$judul',
            `desk_penelitian`='$deskripsi',
            `num_penelitian`='$nomor'
            WHERE `id_penelitian`='$id'";
  }

  mysqli_query($koneksi, $sql);

  // Redirect kembali dengan notifikasi
  header("Location: penelitian.php?notif=editberhasil");
}
?>
