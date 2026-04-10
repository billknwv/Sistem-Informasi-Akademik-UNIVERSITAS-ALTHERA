<?php
include('../koneksi/koneksi.php');
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_admin   = $_SESSION['id_admin'];
  $pass_lama  = $_POST['pass_lama'];
  $pass_baru  = $_POST['pass_baru'];
  $konfirmasi = $_POST['konfirmasi'];

  // Validasi input kosong
  if (empty($pass_lama) || empty($pass_baru) || empty($konfirmasi)) {
    $error = "Semua field wajib diisi.";
  } else {
    // Ambil password lama dari database
    $sql   = "SELECT password FROM admin WHERE id_admin = '$id_admin'";
    $query = mysqli_query($koneksi, $sql);
    $data  = mysqli_fetch_assoc($query);

    if (!$data) {
      $error = "Admin tidak ditemukan.";
    } else {
      $pass_db = $data['password'];

      // Bandingkan password lama
      if ($pass_lama !== $pass_db) {
        $error = "Password lama salah.";
      } elseif ($pass_baru !== $konfirmasi) {
        $error = "Password baru dan konfirmasi tidak cocok.";
      } else {
        // Update password baru (plaintext)
        $update = mysqli_query($koneksi, "UPDATE admin SET password = '$pass_baru' WHERE id_admin = '$id_admin'");

        if ($update) {
          $success = "Password berhasil diubah.";
        } else {
          $error = "Gagal mengubah password.";
        }
      }
    }
  }
}
?>



<!DOCTYPE html>
<html>

<head>
  <?php include("includes/head.php"); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <?php include("includes/header.php"); ?>
    <?php include("includes/sidebar.php"); ?>

    <div class="content-wrapper">
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3><i class="fas fa-user-lock"></i> Ubah Password</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Ubah Password</li>
              </ol>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card card-info">
          <div class="card-header">
            <h3 class="card-title"><i class="far fa-list-alt"></i> Form Pengaturan Password</h3>
          </div>

          <form class="form-horizontal" method="POST" action="">
            <div class="card-body">
              <h6>
                <i class="text-blue"><i class="fas fa-info-circle"></i> Silahkan memasukkan password lama dan password baru Anda untuk mengubah password.</i>
              </h6><br>

              <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
              <?php endif; ?>

              <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
              <?php endif; ?>

              <div class="form-group row">
                <label for="pass_lama" class="col-sm-3 col-form-label">Password Lama</label>
                <div class="col-sm-7">
                  <input type="password" class="form-control" id="pass_lama" name="pass_lama">
                </div>
              </div>

              <div class="form-group row">
                <label for="pass_baru" class="col-sm-3 col-form-label">Password Baru</label>
                <div class="col-sm-7">
                  <input type="password" class="form-control" id="pass_baru" name="pass_baru">
                </div>
              </div>

              <div class="form-group row">
                <label for="konfirmasi" class="col-sm-3 col-form-label">Konfirmasi Password Baru</label>
                <div class="col-sm-7">
                  <input type="password" class="form-control" id="konfirmasi" name="konfirmasi">
                </div>
              </div>
            </div>

            <div class="card-footer">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-info float-right"><i class="fas fa-save"></i> Simpan</button>
              </div>
            </div>
          </form>
        </div>
      </section>
    </div>

    <?php include("includes/footer.php"); ?>
  </div>
  <?php include("includes/script.php"); ?>
</body>

</html>