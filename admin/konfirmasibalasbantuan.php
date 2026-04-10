<?php
include('../koneksi/koneksi.php');

if (isset($_POST['id_bantuan']) && isset($_POST['respon'])) {
  $id_bantuan = $_POST['id_bantuan'];
  $respon = mysqli_real_escape_string($koneksi, $_POST['respon']);

  $sql = "UPDATE bantuan SET respon_admin = '$respon' WHERE id_bantuan = '$id_bantuan'";
  mysqli_query($koneksi, $sql);

  header("Location:bantuan.php?notif=balasberhasil");
}
?>
