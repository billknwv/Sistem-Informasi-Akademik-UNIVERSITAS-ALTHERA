<?php
session_start(); // WAJIB ADA
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}
include('../koneksi/koneksi.php');

if (isset($_GET['data'])) {
  $id_bantuan = $_GET['data'];

  $sql = "SELECT b.pesan, m.nama_mhs 
          FROM bantuan b 
          JOIN mahasiswa m ON b.id_mhs = m.id_mhs 
          WHERE b.id_bantuan = '$id_bantuan'";
  $query = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_assoc($query);
  $pesan = $data['pesan'];
  $nama = $data['nama_mhs'];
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
              <h3><i class="fas fa-reply"></i> Balas Permintaan Bantuan</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card card-info">
          <div class="card-header">
            <h3 class="card-title"><i class="far fa-edit"></i> Form Balasan</h3>
            <div class="card-tools">
              <a href="bantuan.php" class="btn btn-sm btn-warning float-right">
                <i class="fas fa-arrow-alt-circle-left"></i> Kembali
              </a>
            </div>
          </div>

          <form class="form-horizontal" method="post" action="konfirmasibalasbantuan.php">
            <input type="hidden" name="id_bantuan" value="<?php echo $id_bantuan; ?>">
            <div class="card-body">
              <div class="form-group row">
                <label for="nama" class="col-sm-3 col-form-label">Nama Mahasiswa</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" value="<?php echo $nama; ?>" readonly>
                </div>
              </div>

              <div class="form-group row">
                <label for="pesan" class="col-sm-3 col-form-label">Pesan Mahasiswa</label>
                <div class="col-sm-7">
                  <textarea class="form-control" rows="4" readonly><?php echo $pesan; ?></textarea>
                </div>
              </div>

              <div class="form-group row">
                <label for="respon" class="col-sm-3 col-form-label">Respon Admin</label>
                <div class="col-sm-7">
                  <textarea class="form-control" id="respon" name="respon" rows="5" required></textarea>
                </div>
              </div>
            </div>

            <div class="card-footer">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-info float-right">
                  <i class="fas fa-save"></i> Kirim Balasan
                </button>
              </div>
            </div>
          </form>
        </div>
      </section>
    </div>

    <?php include("includes/footer.php") ?>
  </div>

  <?php include("includes/script.php") ?>
</body>

</html>
