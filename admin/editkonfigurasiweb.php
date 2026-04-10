<?php
session_start();
include('../koneksi/koneksi.php');

// Ambil data konfigurasi web
$sql_konfig = "SELECT foto, nama_univ FROM konfigurasi_web LIMIT 1";
$query_konfig = mysqli_query($koneksi, $sql_konfig);
$data_konfig = mysqli_fetch_array($query_konfig);

$foto = $data_konfig['foto'];
$nama_univ = $data_konfig['nama_univ'];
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
              <h3><i class="fas fa-edit"></i> Edit Konfigurasi Web</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="konfigurasiweb.php">Konfigurasi Web</a></li>
                <li class="breadcrumb-item active">Edit Konfigurasi Web</li>
              </ol>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card card-info">
          <div class="p-3 mb-2 bg-secondary text-white">
            <h3 class="card-title" style="margin-top:5px;"><i class="far fa-list-alt"></i> Form Konfigurasi Web</h3>
            <div class="card-tools">
              <a href="Fakultas.php" class="btn btn-sm btn-warning float-right"><i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
            </div>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          <form class="form-horizontal" method="post" action="konfirmasieditkonfigurasiweb.php" enctype="multipart/form-data">
            <div class="card-body">
              <div class="form-group row">
                <label for="foto" class="col-sm-3 col-form-label">Foto</label>
                <div class="col-sm-7">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" name="foto" id="customFile">
                    <label class="custom-file-label" for="customFile"><?php echo $foto; ?></label>
                  </div>
                </div>
              </div>

              <div class="form-group row">
                <label for="nama_univ" class="col-sm-3 col-form-label">Nama Universitas</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" name="nama_univ" id="nama_univ" value="<?php echo $nama_univ; ?>">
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