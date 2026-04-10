<?php
include('../koneksi/koneksi.php');


$kategori = $_POST['kategori'];
$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];

if (empty($kategori)) {
    header("Location:tambahseleksimasuk.php?notif=tambahkosong&jenis=kategori");
} else if (empty($judul)) {
    header("Location:tambahseleksimasuk.php?notif=tambahkosong&jenis=judul");
} else if (empty($deskripsi)) {
    header("Location:tambahseleksimasuk.php?notif=tambahkosong&jenis=deskripsi");
} else {
    $sql = "INSERT INTO `seleksi_masuk`
            (`kategori`, `judul`, `deskripsi`)
            VALUES
            ('$kategori', '$judul', '$deskripsi')";
    mysqli_query($koneksi, $sql);
    header("Location:seleksimasuk.php?notif=tambahberhasil");
}
?>