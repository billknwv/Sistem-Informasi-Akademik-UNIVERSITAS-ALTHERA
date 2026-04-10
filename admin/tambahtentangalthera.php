
<?session_start();?>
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
      <!-- Header Page -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3><i class="fas fa-plus"></i> Tambah Berita Althera</h3>
            </div>
          </div>
        </div>
      </section>

      <!-- Form Content -->
      <section class="content">
        <div class="card card-info">
          <div class="p-3 mb-2 bg-info text-white">
            <h3 class="card-title" style="margin-top:5px;">
              <i class="far fa-list-alt"></i> Form Tambah Berita
            </h3>
            <div class="card-tools">
              <a href="tentangalthera.php" class="btn btn-sm btn-warning float-right">
                <i class="fas fa-arrow-alt-circle-left"></i> Kembali
              </a>
            </div>
          </div>

          <!-- Notifikasi jika ada yang kosong -->
          <?php if ((isset($_GET['notif'])) && ($_GET['notif'] == "tambahkosong")) { ?>
            <div class="alert alert-danger" role="alert" style="margin:10px;">
              Maaf, semua field wajib diisi!
            </div>
          <?php } ?>

          <form class="form-horizontal" method="post" action="konfirmasitentangalthera.php">
            <div class="card-body">
              <div class="form-group row">
                <label for="tanggal" class="col-sm-3 col-form-label">Tanggal</label>
                <div class="col-sm-7">
                  <input type="date" class="form-control" id="tanggal" name="tanggal">
                </div>
              </div>

              <div class="form-group row">
                <label for="judul" class="col-sm-3 col-form-label">Judul</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" id="judul" name="judul" placeholder="Judul berita">
                </div>
              </div>

              <div class="form-group row">
                <label for="isi" class="col-sm-3 col-form-label">Isi</label>
                <div class="col-sm-7">
                  <textarea class="form-control" id="isi" name="isi" rows="6" placeholder="Isi lengkap berita..."></textarea>
                </div>
              </div>

              <div class="form-group row">
                <label for="tipe" class="col-sm-3 col-form-label">Tipe</label>
                <div class="col-sm-7">
                  <select class="form-control" id="tipe" name="tipe">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="utama">Utama</option>
                    <option value="bawah">Bawah</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="card-footer">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-info float-right">
                  <i class="fas fa-plus"></i> Tambah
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
