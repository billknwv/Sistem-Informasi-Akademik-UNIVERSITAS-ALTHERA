<?php
session_start(); // WAJIB ADA
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}
include('../koneksi/koneksi.php');

if (isset($_GET['data'])) {
  $id_card = $_GET['data'];
  $sql = "SELECT `judul`, `deskripsi`, `gambar` FROM `card_beranda` WHERE `id_card` = '$id_card'";
  $query = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_array($query);
  $judul = $data['judul'];
  $deskripsi = $data['deskripsi'];
  $gambar = $data['gambar'];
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
              <h3><i class="fas fa-edit"></i> Edit Card Beranda</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="card_beranda.php">Card Beranda</a></li>
                <li class="breadcrumb-item active">Edit Card</li>
              </ol>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card card-info">
          <div class="p-3 mb-2 bg-secondary text-white">
            <h3 class="card-title"><i class="far fa-list-alt"></i> Form Edit Card</h3>
            <div class="card-tools">
              <a href="card_beranda.php" class="btn btn-sm btn-warning float-right"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
          </div>
          <form class="form-horizontal" method="post" action="konfirmasieditcard.php" enctype="multipart/form-data">
            <div class="card-body">
              <input type="hidden" name="id_card" value="<?php echo $id_card; ?>">

              <div class="form-group row">
                <label for="judul" class="col-sm-3 col-form-label">Judul</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="judul" value="<?php echo $judul; ?>" required>
                </div>
              </div>

              <div class="form-group row">
                <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
                <div class="col-sm-7">
                  <textarea class="form-control" name="deskripsi" rows="3" required><?php echo $deskripsi; ?></textarea>
                </div>
              </div>

              <div class="form-group row">
                <label for="gambar" class="col-sm-3 col-form-label">Gambar</label>
                <div class="col-sm-7">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" name="gambar">
                    <label class="custom-file-label"><?php echo $gambar; ?></label>
                  </div>
                </div>
              </div>

            </div>
            <div class="card-footer">
              <div class="col-sm-12">
                <button type="submit" class="btn btn-info float-right"><i class="fas fa-save"></i> Simpan</button>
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
