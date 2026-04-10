<?php
include('../koneksi/koneksi.php');
session_start();
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}

// Cek apakah parameter 'aksi' dan 'data' ada
if ((isset($_GET['aksi'])) && (isset($_GET['data']))) {
  if ($_GET['aksi'] == 'hapus') {
    $id = $_GET['data']; // id dari tabel berita_althera

    // Query hapus data dari tabel berita_althera
    $sql_dh = "DELETE FROM `berita_althera` WHERE `id_berita_althera` = '$id'";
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

    <div class="content-wrapper">
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3><i class="fas fa-newspaper"></i> Tentang Althera</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card">
          <div class="card-header">
            <div class="card-tools">
              <a href="tambahtentangalthera.php" class="btn btn-sm btn-info float-right"><i class="fas fa-plus"></i> Tambah Tentang Althera</a>
            </div>
          </div>

          <div class="card-body">
            <div class="col-md-12">
              <form method="get" action="tentangalthera.php">
                <div class="row">
                  <div class="col-md-4 bottom-10">
                    <input type="text" class="form-control" id="kata_kunci" name="katakunci">
                  </div>
                  <div class="col-md-5 bottom-10">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i>&nbsp; Search</button>
                  </div>
                </div>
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
            $sql_jum = "SELECT `id_berita_althera`, `tanggal`, `judul`, `isi`, `tipe` FROM `berita_althera`";

            if (isset($_GET["katakunci"])) {
              $katakunci = $_GET["katakunci"];
              $sql_jum .= " WHERE `judul` LIKE '%$katakunci%' OR `isi` LIKE '%$katakunci%' OR `tipe` LIKE '%$katakunci%'";
            }

            $sql_jum .= " ORDER BY `tanggal`";
            $query_jum = mysqli_query($koneksi, $sql_jum);
            $jum_data = mysqli_num_rows($query_jum);
            $jum_halaman = ceil($jum_data / $batas);
            ?>

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="15%">Tanggal</th>
                  <th width="20%">Judul</th>
                  <th width="40%">Isi</th>
                  <th width="10%">Tipe</th>
                  <th width="10%">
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

                $sql = "SELECT `id_berita_althera`, `tanggal`, `judul`, `isi`, `tipe` FROM `berita_althera`";

                if (isset($_GET["katakunci"])) {
                  $katakunci = $_GET["katakunci"];
                  $sql .= " WHERE `judul` LIKE '%$katakunci%' OR `isi` LIKE '%$katakunci%' OR `tipe` LIKE '%$katakunci%'";
                }

                $sql .= " ORDER BY `tanggal` DESC LIMIT $posisi, $batas";
                $query = mysqli_query($koneksi, $sql);
                $no = $posisi + 1;

                while ($data = mysqli_fetch_array($query)) {
                  $id = $data['id_berita_althera'];
                  $tanggal = $data['tanggal'];
                  $judul = $data['judul'];
                  $isi = $data['isi'];
                  $tipe = $data['tipe'];
                ?>
                  <tr>
                    <td><?php echo $no; ?></td>
                    <td><?php echo $tanggal; ?></td>
                    <td><?php echo $judul; ?></td>
                    <td><?php echo substr(strip_tags($isi), 0, 100) . "..."; ?></td>
                    <td><?php echo $tipe; ?></td>
                    <td align="center">
                      <a href="edittentangalthera.php?data=<?php echo $id; ?>" class="btn btn-xs btn-info" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="javascript:if(confirm('Yakin ingin menghapus data <?php echo $judul; ?>?')) 
                         window.location.href = 'tentangalthera.php?aksi=hapus&data=<?php echo $id; ?>&notif=hapusberhasil'"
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

          <div class="card-footer clearfix">
            <ul class="pagination pagination-sm m-0 float-right">
              <?php
              if ($jum_halaman > 1) {
                $sebelum = $halaman - 1;
                $setelah = $halaman + 1;

                $param = isset($_GET["katakunci"]) ? "&katakunci=" . $_GET["katakunci"] : "";

                if ($halaman != 1) {
                  echo "<li class='page-item'><a class='page-link' href='tentangalthera.php?halaman=1$param'>First</a></li>";
                  echo "<li class='page-item'><a class='page-link' href='tentangalthera.php?halaman=$sebelum$param'>«</a></li>";
                }

                for ($i = 1; $i <= $jum_halaman; $i++) {
                  if ($i == $halaman) {
                    echo "<li class='page-item active'><a class='page-link'>$i</a></li>";
                  } else {
                    echo "<li class='page-item'><a class='page-link' href='tentangalthera.php?halaman=$i$param'>$i</a></li>";
                  }
                }

                if ($halaman != $jum_halaman) {
                  echo "<li class='page-item'><a class='page-link' href='tentangalthera.php?halaman=$setelah$param'>»</a></li>";
                  echo "<li class='page-item'><a class='page-link' href='tentangalthera.php?halaman=$jum_halaman$param'>Last</a></li>";
                }
              }
              ?>
            </ul>
          </div>

      </section>
    </div>
    <?php include("includes/footer.php") ?>
  </div>

  <?php include("includes/script.php") ?>
</body>

</html>
