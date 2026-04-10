<?php
session_start(); // WAJIB ADA
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}
include('../koneksi/koneksi.php');

if (isset($_GET['data'])) {
  $id_bantuan = $_GET['data'];

  $sql = "SELECT m.nama_mhs, b.pesan, b.respon_admin 
          FROM bantuan b 
          JOIN mahasiswa m ON b.id_mhs = m.id_mhs 
          WHERE b.id_bantuan = '$id_bantuan'";
  $query = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_assoc($query);
}
?>

<!DOCTYPE html>
<html>

<head>
  <?php include("includes/head.php") ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <?php include("includes/header.php") ?>
    <?php include("includes/sidebar.php") ?>

    <div class="content-wrapper">
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3><i class="fas fa-eye"></i> Detail Bantuan</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-comment-dots"></i> Detail Balasan</h3>
            <div class="card-tools">
              <a href="bantuan.php" class="btn btn-sm btn-warning float-right">
                <i class="fas fa-arrow-alt-circle-left"></i> Kembali
              </a>
            </div>
          </div>

          <div class="card-body">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Nama Mahasiswa</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" value="<?php echo $data['nama_mhs']; ?>" readonly>
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Pesan Mahasiswa</label>
              <div class="col-sm-7">
                <textarea class="form-control" rows="4" readonly><?php echo $data['pesan']; ?></textarea>
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Respon Admin</label>
              <div class="col-sm-7">
                <textarea class="form-control" rows="5" readonly><?php echo $data['respon_admin']; ?></textarea>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <?php include("includes/footer.php") ?>
  </div>

  <?php include("includes/script.php") ?>
</body>

</html>
