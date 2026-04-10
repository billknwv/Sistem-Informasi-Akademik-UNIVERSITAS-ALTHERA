<?php
session_start(); // WAJIB ADA
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}
include('../koneksi/koneksi.php');

if (isset($_GET['data'])) {
  $id = $_GET['data'];
  $sql = "SELECT * FROM beasiswa WHERE id='$id'";
  $query = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_assoc($query);

  $id_kategori = $data['id_kategori'];
  $nama_beasiswa = $data['nama_beasiswa'];
} else {
  header("Location: beasiswa.php?notif=idkosong");
  exit;
}

// Ambil semua kategori
$kategori_query = mysqli_query($koneksi, "SELECT * FROM beasiswa_kategori");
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
        <h3><i class="fas fa-edit"></i> Edit Beasiswa</h3>
      </div>
    </section>

    <section class="content">
      <div class="card card-info">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-edit"></i> Form Edit Beasiswa</h3>
          <div class="card-tools">
            <a href="beasiswa.php" class="btn btn-sm btn-warning float-right">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
          </div>
        </div>
        <form class="form-horizontal" method="post" action="konfirmasieditbeasiswa.php">
          <input type="hidden" name="id" value="<?= $id; ?>">
          <div class="card-body">
            <?php if (!empty($_GET['notif']) && $_GET['notif'] == "editkosong") { ?>
              <div class="alert alert-danger">Semua data wajib diisi</div>
            <?php } ?>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Kategori</label>
              <div class="col-sm-7">
                <select name="kategori" class="form-control">
                  <option value="">-- Pilih Kategori --</option>
                  <?php while ($kat = mysqli_fetch_array($kategori_query)) { ?>
                    <option value="<?= $kat['id']; ?>" <?= $kat['id'] == $id_kategori ? 'selected' : ''; ?>>
                      <?= $kat['nama_kategori']; ?>
                    </option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Nama Beasiswa</label>
              <div class="col-sm-7">
                <input type="text" name="nama" class="form-control" value="<?= $nama_beasiswa; ?>">
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-info float-right">
              <i class="fas fa-save"></i> Simpan Perubahan
            </button>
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
