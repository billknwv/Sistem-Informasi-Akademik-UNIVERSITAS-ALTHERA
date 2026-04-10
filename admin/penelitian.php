<?php
include('../koneksi/koneksi.php');
session_start();
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}
if ((isset($_GET['aksi'])) && (isset($_GET['data']))) {
  if ($_GET['aksi'] == 'hapus') {
    $id_penelitian = $_GET['data'];

    // Hapus Penelitian
    $sql_dh = "DELETE FROM `penelitian` WHERE `id_penelitian` = '$id_penelitian'";
    mysqli_query($koneksi, $sql_dh);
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
              <h3><i class="fas fa-jenjang"></i> <i class="nav-icon fas fa-graduation-cap"></i> Penelitian</h3>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="card">
          <div class="card-header">

            <div class="card-tools">
              <a href="tambahpenelitian.php" class="btn btn-sm btn-info float-right"><i class="fas fa-plus"></i> Tambah Penelitian</a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <div class="col-md-12">
              <form method="get" action="penelitian.php">
                <div class="row">
                  <div class="col-md-4 bottom-10">
                    <input type="text" class="form-control" id="kata_kunci" name="katakunci">
                  </div>
                  <div class="col-md-5 bottom-10">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i>&nbsp; Search</button>
                  </div>
                </div><!-- .row -->
              </form>
            </div><br>

            <div class="col-sm-12">
              <?php if (!empty($_GET['notif'])) { ?>
                <?php if ($_GET['notif'] == "tambahberhasil") { ?>
                  <div class="alert alert-success" role="alert">
                    Data Berhasil Ditambahkan</div>
                <?php } else if ($_GET['notif'] == "editberhasil") { ?>
                  <div class="alert alert-success" role="alert">
                    Data Berhasil Diubah</div>
                <?php } else if ($_GET['notif'] == "hapusberhasil") { ?>
                  <div class="alert alert-success" role="alert">
                    Data Berhasil Dihapus</div>
                <?php } ?>
              <?php } ?>

            </div>

            <?php
            $batas = 2; // Atur batas data per halaman
            $sql_jum = "SELECT `id_penelitian`, `judul_penelitian`, `desk_penelitian`, `num_penelitian`, `img_penelitian` FROM `penelitian`";

            if (isset($_GET["katakunci"])) {
              $katakunci = $_GET["katakunci"];
              $sql_jum .= " WHERE `judul_penelitian` LIKE '%$katakunci%' OR `desk_penelitian` LIKE '%$katakunci%' OR `num_penelitian` LIKE '%$katakunci%'";
            }

            $sql_jum .= " ORDER BY `id_penelitian`";
            $query_jum = mysqli_query($koneksi, $sql_jum);
            $jum_data = mysqli_num_rows($query_jum);
            $jum_halaman = ceil($jum_data / $batas);
            ?>

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="15%">No. Penelitian</th>
                  <th width="25%">Judul Penelitian</th>
                  <th width="30%">Deskripsi</th>
                  <th width="10%">Gambar</th>
                  <th width="15%">
                    <center>Aksi</center>
                  </th>
                </tr>
              </thead>
              <tbody>
                <?php
                $batas = 2;
                if (!isset($_GET['halaman'])) {
                  $posisi = 0;
                  $halaman = 1;
                } else {
                  $halaman = $_GET['halaman'];
                  $posisi = ($halaman - 1) * $batas;
                }

                $sql = "SELECT `id_penelitian`, `judul_penelitian`, `desk_penelitian`, `num_penelitian`, `img_penelitian` FROM `penelitian`";

                if (isset($_GET["katakunci"])) {
                  $katakunci = $_GET["katakunci"];
                  $sql .= " WHERE `judul_penelitian` LIKE '%$katakunci%' OR `desk_penelitian` LIKE '%$katakunci%' OR `num_penelitian` LIKE '%$katakunci%'";
                }

                $sql .= " ORDER BY `id_penelitian` DESC LIMIT $posisi, $batas";
                $query = mysqli_query($koneksi, $sql);
                $no = $posisi + 1;

                while ($data = mysqli_fetch_array($query)) {
                  $id = $data['id_penelitian'];
                  $judul = $data['judul_penelitian'];
                  $deskripsi = $data['desk_penelitian'];
                  $nomor = $data['num_penelitian'];
                  $gambar = $data['img_penelitian'];
                ?>
                  <tr>
                    <td><?php echo $no; ?></td>
                    <td><?php echo $nomor; ?></td>
                    <td><?php echo $judul; ?></td>
                    <td><?php echo $deskripsi; ?></td>
                    <td>
                      <?php if (!empty($gambar)) { ?>
                        <img src="image/<?php echo $gambar; ?>" class="img-fluid" width="100px">
                      <?php } else { ?>
                        <span>Tidak ada gambar</span>
                      <?php } ?>
                    </td>
                    <td align="center">
                      <a href="editpenelitian.php?data=<?php echo $id; ?>" class="btn btn-xs btn-info" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="javascript:if(confirm('Yakin ingin menghapus penelitian <?php echo $judul; ?>?')) 
window.location.href = 'penelitian.php?aksi=hapus&data=<?php echo $id; ?>&notif=hapusberhasil'"
                        class="btn btn-xs btn-warning" title="Hapus">
                        <i class="fas fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                <?php $no++;
                } ?>
              </tbody>
            </table>



            <!-- /.card-body -->
            <div class="card-footer clearfix">
              <ul class="pagination pagination-sm m-0 float-right">
                <?php
                if ($jum_halaman == 0) {
                  // Tidak ada halaman
                } else if ($jum_halaman == 1) {
                  echo "<li class='page-item'><a class='page-link'>1</a></li>";
                } else {
                  $sebelum = $halaman - 1;
                  $setelah = $halaman + 1;

                  if (isset($_GET["katakunci"])) {
                    $katakunci = $_GET["katakunci"];

                    if ($halaman != 1) {
                      echo "<li class='page-item'>
            <a class='page-link' href='penelitian.php?katakunci=$katakunci&halaman=1'>First</a></li>";
                      echo "<li class='page-item'>
            <a class='page-link' href='penelitian.php?katakunci=$katakunci&halaman=$sebelum'>«</a></li>";
                    }

                    for ($i = 1; $i <= $jum_halaman; $i++) {
                      if ($i > $halaman - 5 and $i < $halaman + 5) {
                        if ($i != $halaman) {
                          echo "<li class='page-item'><a class='page-link' href='penelitian.php?katakunci=$katakunci&halaman=$i'>$i</a></li>";
                        } else {
                          echo "<li class='page-item active'><a class='page-link'>$i</a></li>";
                        }
                      }
                    }

                    if ($halaman != $jum_halaman) {
                      echo "<li class='page-item'>
            <a class='page-link' href='penelitian.php?katakunci=$katakunci&halaman=$setelah'>»</a></li>";
                      echo "<li class='page-item'>
            <a class='page-link' href='penelitian.php?katakunci=$katakunci&halaman=$jum_halaman'>Last</a></li>";
                    }
                  } else {
                    if ($halaman != 1) {
                      echo "<li class='page-item'>
            <a class='page-link' href='penelitian.php?halaman=1'>First</a></li>";
                      echo "<li class='page-item'>
            <a class='page-link' href='penelitian.php?halaman=$sebelum'>«</a></li>";
                    }

                    for ($i = 1; $i <= $jum_halaman; $i++) {
                      if ($i > $halaman - 5 and $i < $halaman + 5) {
                        if ($i != $halaman) {
                          echo "<li class='page-item'><a class='page-link' href='penelitian.php?halaman=$i'>$i</a></li>";
                        } else {
                          echo "<li class='page-item active'><a class='page-link'>$i</a></li>";
                        }
                      }
                    }

                    if ($halaman != $jum_halaman) {
                      echo "<li class='page-item'>
            <a class='page-link' href='penelitian.php?halaman=$setelah'>»</a></li>";
                      echo "<li class='page-item'>
            <a class='page-link' href='penelitian.php?halaman=$jum_halaman'>Last</a></li>";
                    }
                  }
                }
                ?>
              </ul>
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