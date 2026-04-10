<?php
include('../koneksi/koneksi.php');
session_start();
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}
if ((isset($_GET['aksi'])) && (isset($_GET['data']))) {
  if ($_GET['aksi'] == 'hapus') {
    $id_seleksi_masuk = $_GET['data'];
    // Hapus seleksi masuk
    $sql_dh = "DELETE FROM `seleksi_masuk` WHERE `id_seleksi_masuk` = '$id_seleksi_masuk'";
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
              <h3><i class="fas fa-jenjang"></i> <i class="nav-icon fas fa-info-circle"></i> Seleksi Masuk</h3>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="card">
          <div class="card-header">
            <div class="card-tools">
              <a href="tambahseleksimasuk.php" class="btn btn-sm btn-info float-right">
                <i class="fas fa-plus"></i> Tambah seleksi masuk</a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <div class="col-md-12">
              <form method="get" action="seleksimasuk.php">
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
            $batas = 2;
            // Hitung jumlah semua data
            $sql_jum = "SELECT `id_seleksi_masuk`, `kategori`, `judul`, `deskripsi` FROM `seleksi_masuk`";
            if (isset($_GET["katakunci"])) {
              $katakunci_seleksi_masuk = $_GET["katakunci"];
              $sql_jum .= " WHERE `id_seleksi_masuk` LIKE '%$katakunci_seleksi_masuk%' OR `kategori` LIKE '%$katakunci_seleksi_masuk%'";
            }
            $sql_jum .= " ORDER BY `id_seleksi_masuk`";  // Pastikan ada spasi setelah nama tabel
            $query_jum = mysqli_query($koneksi, $sql_jum);
            $jum_data = mysqli_num_rows($query_jum);
            $jum_halaman = ceil($jum_data / $batas);
            ?>

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="20%">Jenis Seleksi</th>
                  <th width="25%">Judul</th>
                  <th width="35%">Deskripsi</th>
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

                $sql = "SELECT `id_seleksi_masuk`, `kategori`, `judul`, `deskripsi` FROM `seleksi_masuk`";

                if (isset($_GET["katakunci"])) {
                  $katakunci = $_GET["katakunci"];
                  $sql .= " WHERE `kategori` LIKE '%$katakunci%' OR `judul` LIKE '%$katakunci%' OR `deskripsi` LIKE '%$katakunci%'";
                }

                $sql .= " ORDER BY `id_seleksi_masuk` DESC LIMIT $posisi, $batas";
                $query = mysqli_query($koneksi, $sql);
                $no = $posisi + 1;

                while ($data = mysqli_fetch_array($query)) {
                  $id = $data['id_seleksi_masuk'];
                  $kategori = $data['kategori'];
                  $judul = $data['judul'];
                  $deskripsi = $data['deskripsi'];
                ?>
                  <tr>
                    <td><?php echo $no; ?></td>
                    <td><?php echo $kategori; ?></td>
                    <td><?php echo $judul; ?></td>
                    <td><?php echo $deskripsi; ?></td>
                    <td align="center">
                      <a href="editseleksimasuk.php?data=<?php echo $id; ?>" class="btn btn-xs btn-info" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="javascript:if(confirm('Yakin ingin menghapus data <?php echo $judul; ?>?')) 
            window.location.href = 'seleksimasuk.php?aksi=hapus&data=<?php echo $id; ?>&notif=hapusberhasil'"
                        class="btn btn-xs btn-warning" title="Hapus">
                        <i class="fas fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                <?php $no++;
                } ?>
              </tbody>
         
            </table>
          </div>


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
                      <a class='page-link' href='seleksimasuk.php?katakunci=$katakunci&halaman=1'>First</a></li>";
                    echo "<li class='page-item'>
                       <a class='page-link' href='seleksimasuk.php?katakunci=$katakunci&halaman=$sebelum'>«</a></li>";
                        }

                  for ($i = 1; $i <= $jum_halaman; $i++) {
                    if ($i > $halaman - 5 and $i < $halaman + 5) {
                      if ($i != $halaman) {
                        echo "<li class='page-item'><a class='page-link' href='seleksimasuk.php?katakunci=$katakunci&halaman=$i'>$i</a></li>";
                      } else {
                        echo "<li class='page-item'><a class='page-link'>$i</a></li>";
                      }
                    }
                  }

                  if ($halaman != $jum_halaman) {
                    echo "<li class='page-item'>
            <a class='page-link' href='seleksimasuk.php?katakunci=$katakunci&halaman=$setelah'>»</a></li>";
                    echo "<li class='page-item'>
            <a class='page-link' href='seleksimasuk.php?katakunci=$katakunci&halaman=$jum_halaman'>Last</a></li>";
                  }
                } else {
                  if ($halaman != 1) {
                    echo "<li class='page-item'>
            <a class='page-link' href='seleksimasuk.php?halaman=1'>First</a></li>";
                    echo "<li class='page-item'><a class='page-link' href='seleksimasuk.php?halaman=$sebelum'>«</a></li>";
                  }

                  for ($i = 1; $i <= $jum_halaman; $i++) {
                    if ($i > $halaman - 5 and $i < $halaman + 5) {
                      if ($i != $halaman) {
                        echo "<li class='page-item'><a class='page-link' href='seleksimasuk.php?halaman=$i'>$i</a></li>";
                      } else {
                        echo "<li class='page-item'><a class='page-link'>$i</a></li>";
                      }
                    }
                  }

                  if ($halaman != $jum_halaman) {
                    echo "<li class='page-item'><a class='page-link' href='seleksimasuk.php?halaman=$setelah'>»</a></li>";
                    echo "<li class='page-item'><a class='page-link' href='seleksimasuk.php?halaman=$jum_halaman'>Last</a></li>";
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