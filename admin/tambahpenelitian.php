<?php
include('../koneksi/koneksi.php');
session_start();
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
              <h3><i class="fas fa-plus"></i> Penelitian</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="penelitian.php">Penelitian</a></li>
                <li class="breadcrumb-item active">Tambah Penelitian</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">

        <div class="card card-info">
          <div class="p-3 mb-2 bg-secondary text-white">
            <h3 class="card-title" style="margin-top:5px;"><i class="far fa-list-alt"></i> Form Penelitian</h3>
            <div class="card-tools">
              <a href="penelitian.php" class="btn btn-sm btn-warning float-right"><i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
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


          <form class="form-horizontal" method="post" action="konfirmasipenelitian.php" enctype="multipart/form-data">

            <div class="card-body">
              <div class="form-group row">
                <label for="num_penelitian" class="col-sm-3 col-form-label">Nomor Penelitian</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" id="num_penelitian" name="num_penelitian" value="">
                </div>
              </div>

              <div class="form-group row">
                <label for="judul_penelitian" class="col-sm-3 col-form-label">Judul Penelitian</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" id="judul_penelitian" name="judul_penelitian" value="">
                </div>
              </div>

              <div class="form-group row">
                <label for="desk_penelitian" class="col-sm-3 col-form-label">Deskripsi</label>
                <div class="col-sm-7">
                  <textarea name="desk_penelitian" class="form-control" id="desk_penelitian" rows="5"></textarea>
                </div>
              </div>

              <div class="form-group row">
                <label for="img_penelitian" class="col-sm-3 col-form-label">Foto</label>
                <div class="col-sm-7">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" name="img_penelitian" id="img_penelitian">
                    <label class="custom-file-label" for="img_penelitian">Pilih gambar</label>
                  </div>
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