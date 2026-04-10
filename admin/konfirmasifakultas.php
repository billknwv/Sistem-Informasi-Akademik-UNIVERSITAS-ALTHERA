<?php
include('../koneksi/koneksi.php');

// Ambil data dari form
$nama_fakultas = $_POST['nama_fakultas'];
$desk_fakultas = $_POST['desk_fakultas'];

// Cek upload file gambar
$gambar_fakultas = '';
if (!empty($_FILES['gambar_fakultas']['name'])) {
    $lokasi_file = $_FILES['gambar_fakultas']['tmp_name'];
    $nama_file = $_FILES['gambar_fakultas']['name'];
    $direktori = 'gambar/fakultas/' . $nama_file;

    // Pindahkan file ke folder tujuan
    move_uploaded_file($lokasi_file, $direktori);

    // Simpan nama file ke variabel
    $gambar_fakultas = $nama_file;
}

// Validasi input
if (empty($nama_fakultas)) {
    header("Location:tambahfakultas.php?notif=tambahkosong&jenis=nama_fakultas");
} else if (empty($desk_fakultas)) {
    header("Location:tambahfakultas.php?notif=tambahkosong&jenis=desk_fakultas");
} else if (empty($gambar_fakultas)) {
    header("Location:tambahfakultas.php?notif=tambahkosong&jenis=gambar_fakultas");
} else {
    // Query insert
    $sql = "INSERT INTO `fakultas` (`nama_fakultas`, `desk_fakultas`, `gambar_fakultas`) 
            VALUES ('$nama_fakultas', '$desk_fakultas', '$gambar_fakultas')";
    mysqli_query($koneksi, $sql);

    header("Location:fakultas.php?notif=tambahberhasil");
}
