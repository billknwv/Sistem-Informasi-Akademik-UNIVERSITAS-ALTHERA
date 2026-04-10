<?php
include('../koneksi/koneksi.php');
session_start();
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}
if ((isset($_GET['aksi'])) && (isset($_GET['data']))) {
  if ($_GET['aksi'] == 'hapus') {
    $id_kontak = $_GET['data'];
    //hapus data
    $sql_dp = "DELETE from `kontak`
where `id_kontak` = '$id_kontak'";
    mysqli_query($koneksi, $sql_dp);
  }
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

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3> <i class="fas fa-database"></i>Berita</h3>
            </div>
          </div>

        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="card">

          <!-- /.card-header -->
          <div class="card-body">
            <div class="col-md-12">

            </div><br>
            <div class="col-sm-12">
              <?php if (!empty($_GET['notif'])) { ?>
                <?php if ($_GET['notif'] == "tambahberhasil") { ?>
                  < <?php } else if ($_GET['notif'] == "editberhasil") { ?>
                    <div class="alert alert-success" role="alert">
                    Data Berhasil Diubah
            </div>
          <?php } ?>
        <?php } ?>
          </div>


          <!--tabel berita-->
          <table class="table table-bordered">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th width="15%">Foto</th>
                <th width="15%">Judul</th>
                <th width="35%">Deskripsi</th>

                <th width="10%">
                  <center>Aksi</center>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1.</td>
                <td>png</td>
                <td>haloo</td>
                <td>haloo</td>
                <td align="center">
                  <a href="editjenjang.php" class="btn btn-xs btn-info"><i class="fas fa-edit"></i> Edit</a>
                  </td>
              </tr>
              <tr>
                <td>2.</td>
                <td>png</td>
                <td>haloo</td>
                <td>haloo</td>
                <td align="center">
                  <a href="editjenjang.php" class="btn btn-xs btn-info"><i class="fas fa-edit"></i> Edit</a>
                </td>
              </tr>
              <tr>
                <td>3.</td>
                <td>png</td>
                <td>haloo</td>
                <td>haloo</td>
                <td align="center">
                  <a href="editjenjang.php" class="btn btn-xs btn-info"><i class="fas fa-edit"></i> Edit</a>
                </td>
              </tr>
              <tr>
                <td>4.</td>
                <td>png</td>
                <td>haloo</td>
                <td>haloo</td>
                <td align="center">
                  <a href="editjenjang.php" class="btn btn-xs btn-info"><i class="fas fa-edit"></i> Edit</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>


        <!-- /.card-body -->
        <div class="card-footer clearfix">
          <ul class="pagination pagination-sm m-0 float-right">
            <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
          </ul>
        </div>
    </div>
    <!-- /.card-body -->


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