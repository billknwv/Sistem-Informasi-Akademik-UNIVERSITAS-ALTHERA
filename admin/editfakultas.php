<?php
session_start(); // WAJIB ADA
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}
include('../koneksi/koneksi.php');
if (isset($_GET['data'])) {
  $id_fakultas = $_GET['data'];

  $sql = "SELECT `nama_fakultas`, `desk_fakultas`, `gambar_fakultas`
          FROM `fakultas` WHERE `id_fakultas` = '$id_fakultas'";
  $query = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_assoc($query);
  $nama = $data['nama_fakultas'];
  $desk = $data['desk_fakultas'];
  $gambar = $data['gambar_fakultas'];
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
              <h3><i class="fas fa-edit"></i> Edit Fakultas</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card card-info">
          <div class="card-header">
            <h3 class="card-title">
              <i class="far fa-edit"></i> Form Edit Data Fakultas
            </h3>
            <div class="card-tools">
              <a href="fakultas.php" class="btn btn-sm btn-warning float-right">
                <i class="fas fa-arrow-alt-circle-left"></i> Kembali
              </a>
            </div>
          </div>

          <form class="form-horizontal" method="post" action="konfirmasieditfakultas.php" enctype="multipart/form-data">
            <input type="hidden" name="id_fakultas" value="<?php echo $id_fakultas; ?>">
            <div class="card-body">
              <div class="form-group row">
                <label for="nama" class="col-sm-3 col-form-label">Nama Fakultas</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $nama; ?>">
                </div>
              </div>

              <div class="form-group row">
                <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
                <div class="col-sm-7">
                  <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5"><?php echo $desk; ?></textarea>
                </div>
              </div>

              <div class="form-group row">
                <label for="gambar" class="col-sm-3 col-form-label">Gambar</label>
                <div class="col-sm-7">
                  <input type="file" class="form-control" id="gambar" name="gambar">
                  <?php if (!empty($gambar)) { ?>
                    <img src="gambar/fakultas/<?php echo $gambar; ?>" width="150px" class="mt-2">
                  <?php } ?>
                </div>
              </div>
            </div>

            <div class="card-footer">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-info float-right">
                  <i class="fas fa-save"></i> Simpan Perubahan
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
