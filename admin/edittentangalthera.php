<?php
session_start();
include('../koneksi/koneksi.php');

// Ambil data berdasarkan ID
if (isset($_GET['data'])) {
  $id_berita = $_GET['data'];
  $sql = "SELECT `tanggal`, `judul`, `isi`, `tipe` FROM `berita_althera` WHERE `id_berita_althera` = '$id_berita'";
  $query = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_assoc($query);
  $tanggal = $data['tanggal'];
  $judul = $data['judul'];
  $isi = $data['isi'];
  $tipe = $data['tipe'];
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
              <h3><i class="fas fa-edit"></i> Edit Berita Althera</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card card-info">
          <div class="p-3 mb-2 bg-info text-white">
            <h3 class="card-title" style="margin-top:5px;">
              <i class="far fa-edit"></i> Form Edit Berita
            </h3>
            <div class="card-tools">
              <a href="beritaalthera.php" class="btn btn-sm btn-warning float-right">
                <i class="fas fa-arrow-alt-circle-left"></i> Kembali
              </a>
            </div>
          </div>

          <?php if ((isset($_GET['notif'])) && ($_GET['notif'] == "editkosong")) { ?>
            <div class="alert alert-danger" role="alert" style="margin:10px;">
              Maaf, semua field wajib diisi!
            </div>
          <?php } ?>

          <form class="form-horizontal" method="post" action="konfirmasiedittentangalthera.php">
            <div class="card-body">
              <input type="hidden" name="id_berita" value="<?php echo $id_berita; ?>">

              <div class="form-group row">
                <label for="tanggal" class="col-sm-3 col-form-label">Tanggal</label>
                <div class="col-sm-7">
                  <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo $tanggal; ?>">
                </div>
              </div>

              <div class="form-group row">
                <label for="judul" class="col-sm-3 col-form-label">Judul</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" id="judul" name="judul" value="<?php echo $judul; ?>">
                </div>
              </div>

              <div class="form-group row">
                <label for="isi" class="col-sm-3 col-form-label">Isi</label>
                <div class="col-sm-7">
                  <textarea class="form-control" id="isi" name="isi" rows="6"><?php echo $isi; ?></textarea>
                </div>
              </div>

              <div class="form-group row">
  <label for="tipe" class="col-sm-3 col-form-label">Tipe</label>
  <div class="col-sm-7">
    <select class="form-control" id="tipe" name="tipe">
      <option value="">-- Pilih Tipe --</option>
      <option value="utama" <?php if ($tipe == "utama") echo "selected"; ?>>Utama</option>
      <option value="bawah" <?php if ($tipe == "bawah") echo "selected"; ?>>Bawah</option>
    </select>
  </div>
</div>
            </div>

            <div class="card-footer">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-info float-right">
                  <i class="fas fa-save"></i> Simpan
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
