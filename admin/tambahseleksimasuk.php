<?php
include('../koneksi/koneksi.php');
session_start();
// Ambil data enum dari kolom 'kategori'
$sql_enum = "SHOW COLUMNS FROM seleksi_masuk LIKE 'kategori'";
$query_enum = mysqli_query($koneksi, $sql_enum);
$data_enum = mysqli_fetch_assoc($query_enum);

$type = $data_enum['Type'];
$enum_values = str_replace(["enum(", ")", "'"], "", $type); // Hapus karakter enum()
$options = explode(",", $enum_values); // Jadikan array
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

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3><i class="fas fa-plus"></i> Seleksi Masuk</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="seleksimasuk.php">Seleksi masuk</a></li>
                <li class="breadcrumb-item active">Tambah Seleksi Masuk</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">

        <div class="card card-info">
          <div class="p-3 mb-2 bg-secondary text-white">
            <h3 class="card-title" style="margin-top:5px;"><i class="far fa-list-alt"></i> Form Seleksi Masuk</h3>
            <div class="card-tools">
              <a href="seleksimasuk.php" class="btn btn-sm btn-warning float-right">
                <i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
            </div>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          </br>
          <div class="col-sm-10">
            <?php if (!empty($_GET['notif'])) { ?>
              <?php if ($_GET['notif'] == "tambahkosong") { ?>
                <div class="alert alert-danger" role="alert">
                  Maaf semua data wajib di isi</div>
              <?php } ?>
            <?php } ?>
          </div>

          <form class="form-horizontal" method="post"
            action="konfirmasiseleksimasuk.php">

            <div class="card-body">
              <div class="form-group row">
                <label for="kategori" class=" col-sm-3 col-form-label">Jenis Seleksi</label>
                <div class="col-sm-7">
                  <select name="kategori" id="kategori" class="form-control">
                    <option value="">-- Pilih Jenis Seleksi --</option>
                    <?php foreach ($options as $option) { ?>
                      <option value="<?= $option; ?>"><?= $option; ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <label for="judul" class="col-sm-3 col-form-label">Judul</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" id="judul" name="judul" value="">
                </div>
              </div>


              <div class="form-group row">
                <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
                <div class="col-sm-7">
                  <textarea name="deskripsi" class="form-control" id="deskripsi" rows="5"></textarea>
                </div>
              </div>
            </div>

            <!-- /.card-body -->
            <div class="card-footer">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-info float-right"><i class="fas fa-plus"></i> Tambah</button>
              </div>
            </div>
            <!-- /.card-footer -->
          </form>
        </div>
        <!-- /.card -->

      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php include("includes/footer.php") ?>

  </div>
  <!-- ./wrapper -->

  <?php include("includes/script.php") ?>
</body>

</html>