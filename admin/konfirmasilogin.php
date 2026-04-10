<?php
session_start();
include('../koneksi/koneksi.php');

if (isset($_POST['login'])) {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  // Validasi input
  if (empty($username)) {
    header("Location: index.php?gagal=userKosong");
    exit;
  } elseif (empty($password)) {
    header("Location: index.php?gagal=passKosong");
    exit;
  }

  // Cek di database
  $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
  $query = mysqli_query($koneksi, $sql);

  if ($query && mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    $_SESSION['id_admin'] = $data['id_admin'];
    $_SESSION['username'] = $data['username'];

    // Redirect ke dashboard
    header("Location: konfigurasiweb.php");
    exit;
  } else {
    header("Location: index.php?gagal=userpassSalah");
    exit;
  }
}
?>
