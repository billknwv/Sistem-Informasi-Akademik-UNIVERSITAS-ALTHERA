<?php
include('../koneksi/koneksi.php');

// Ambil data dari form
$num_penelitian    = $_POST['num_penelitian'];
$judul_penelitian  = $_POST['judul_penelitian'];
$desk_penelitian   = $_POST['desk_penelitian'];

// Cek upload file gambar
$img_penelitian = '';
if (!empty($_FILES['img_penelitian']['name'])) {
    $lokasi_file = $_FILES['img_penelitian']['tmp_name'];
    $nama_file = $_FILES['img_penelitian']['name'];
    $direktori = 'gambar/penelitian/' . $nama_file;

    // Pindahkan file ke folder tujuan
    move_uploaded_file($lokasi_file, $direktori);

    // Simpan nama file ke variabel
    $img_penelitian = $nama_file;
}

// Validasi input
if (empty($num_penelitian)) {
    header("Location:tambahpenelitian.php?notif=tambahkosong&jenis=num_penelitian");
} else if (empty($judul_penelitian)) {
    header("Location:tambahpenelitian.php?notif=tambahkosong&jenis=judul_penelitian");
} else if (empty($desk_penelitian)) {
    header("Location:tambahpenelitian.php?notif=tambahkosong&jenis=desk_penelitian");
} else if (empty($img_penelitian)) {
    header("Location:tambahpenelitian.php?notif=tambahkosong&jenis=img_penelitian");
} else {
    // Query insert
    $sql = "INSERT INTO `penelitian` (`num_penelitian`, `judul_penelitian`, `desk_penelitian`, `img_penelitian`) 
            VALUES ('$num_penelitian', '$judul_penelitian', '$desk_penelitian', '$img_penelitian')";
    mysqli_query($koneksi, $sql);

    header("Location:penelitian.php?notif=tambahberhasil");
}
