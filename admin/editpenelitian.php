<?php
session_start();
include('../koneksi/koneksi.php');
if (isset($_GET['data'])) {
  $id_penelitian = $_GET['data'];

  $sql = "SELECT `judul_penelitian`, `desk_penelitian`, `num_penelitian`, `img_penelitian`
          FROM `penelitian` WHERE `id_penelitian` = '$id_penelitian'";
  $query = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_assoc($query);

  $judul = $data['judul_penelitian'];
  $deskripsi = $data['desk_penelitian'];
  $nomor = $data['num_penelitian'];
  $gambar = $data['img_penelitian'];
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
          <h3><i class="fas fa-edit"></i> Edit Data Penelitian</h3>
        </div>
      </section>

      <section class="content">
        <div class="card">
          <div class="card-body">
            <form method="post" action="konfirmasieditpenelitian.php" enctype="multipart/form-data">
              <input type="hidden" name="id_penelitian" value="<?php echo $id_penelitian; ?>">

              <div class="form-group">
                <label>No. Penelitian</label>
                <input type="text" class="form-control" name="num_penelitian" value="<?php echo $nomor; ?>" required>
              </div>

              <div class="form-group">
                <label>Judul Penelitian</label>
                <input type="text" class="form-control" name="judul_penelitian" value="<?php echo $judul; ?>" required>
              </div>

              <div class="form-group">
                <label>Deskripsi</label>
                <textarea class="form-control" name="desk_penelitian" rows="5" required><?php echo $deskripsi; ?></textarea>
              </div>

              <div class="form-group">
                <label>Gambar Saat Ini</label><br>
                <?php if (!empty($gambar)) { ?>
                  <img src="image/<?php echo $gambar; ?>" width="150px"><br><br>
                <?php } else { ?>
                  <p><em>Tidak ada gambar</em></p>
                <?php } ?>
              </div>

              <div class="form-group">
                <label>Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" class="form-control-file">
              </div>

              <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              <a href="penelitian.php" class="btn btn-secondary">Batal</a>
            </form>
          </div>
        </div>
      </section>
    </div>

    <?php include("includes/footer.php") ?>
  </div>
  <?php include("includes/script.php") ?>
</body>

</html>
