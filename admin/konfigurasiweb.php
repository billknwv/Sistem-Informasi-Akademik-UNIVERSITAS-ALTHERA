<?php
session_start(); // WAJIB ADA
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}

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
              <h3><i class="fa fa-cogs"></i> Konfigurasi Web</h3>
            </div>

          </div>
        </div>
      </section>

      <section class="content">
        <div class="card">
          <div class="card-header">
            <div class="card-tools">
              <a href="editkonfigurasiweb.php" class="btn btn-sm btn-info float-right"><i class="fas fa-edit"></i> Edit Konfigurasi Web</a>
            </div>
          </div>

          <div class="card-body">
            <div class="col-sm-12">
              <?php if (isset($_GET['notif']) && $_GET['notif'] == "editberhasil") { ?>
                <div class="alert alert-success" role="alert">Data Berhasil Diubah</div>
              <?php } ?>
            </div>

            <table class="table table-bordered">
              <tbody>
               
                <tr>
                  <td width="20%"><strong>Foto</strong></td>
                  <td width="80%">
                    <?php if (!empty($foto)) { ?>
                      <img src="image/<?php echo $foto; ?>" class="img-fluid" width="200px;">
                    <?php } else { ?>
                      <img src="image/althera.png" class="img-fluid" width="200px;">
                    <?php } ?>
                  </td>

                </tr>
                <tr>
                  <td width="20%"><strong>Nama Web</strong></td>
                  <td width="80%"><?php echo $nama_univ; ?></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="card-footer clearfix">&nbsp;</div>
        </div>
      </section>
    </div>

    <?php include("includes/footer.php") ?>
  </div>

  <?php include("includes/script.php") ?>
</body>

</html>