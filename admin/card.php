<?php
include('../koneksi/koneksi.php');
session_start();
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
}

if ((isset($_GET['aksi'])) && (isset($_GET['data']))) {
  if ($_GET['aksi'] == 'hapus') {
    $id_card = $_GET['data'];
    $sql_dh = "DELETE FROM `card_beranda` WHERE `id_card` = '$id_card'";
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
              <h3><i class="fas fa-id-card-alt"></i> Card Beranda</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card">
          <div class="card-header">
            <div class="card-tools">
              <a href="tambahcard.php" class="btn btn-sm btn-info float-right">
                <i class="fas fa-plus"></i> Tambah Card
              </a>
            </div>
          </div>

          <div class="card-body">
            <div class="col-md-12">
              <form method="get" action="card_beranda.php">
                <div class="row">
                  <div class="col-md-4 bottom-10">
                    <input type="text" class="form-control" name="katakunci" placeholder="Cari judul/deskripsi">
                  </div>
                  <div class="col-md-5 bottom-10">
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-search"></i> Search
                    </button>
                  </div>
                </div>
              </form>
            </div><br>

            <div class="col-sm-12">
              <?php if (!empty($_GET['notif'])): ?>
                <?php if ($_GET['notif'] == "tambahberhasil"): ?>
                  <div class="alert alert-success">Data Berhasil Ditambahkan</div>
                <?php elseif ($_GET['notif'] == "editberhasil"): ?>
                  <div class="alert alert-success">Data Berhasil Diubah</div>
                <?php elseif ($_GET['notif'] == "hapusberhasil"): ?>
                  <div class="alert alert-success">Data Berhasil Dihapus</div>
                <?php endif; ?>
              <?php endif; ?>
            </div>

            <?php
            $batas = 2;
            $sql_jum = "SELECT `id_card`, `judul`, `deskripsi`, `gambar` FROM `card_beranda`";

            if (isset($_GET["katakunci"])) {
              $katakunci = $_GET["katakunci"];
              $sql_jum .= " WHERE `judul` LIKE '%$katakunci%' OR `deskripsi` LIKE '%$katakunci%'";
            }

            $sql_jum .= " ORDER BY `id_card`";
            $query_jum = mysqli_query($koneksi, $sql_jum);
            $jum_data = mysqli_num_rows($query_jum);
            $jum_halaman = ceil($jum_data / $batas);
            ?>

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="25%">Judul</th>
                  <th width="40%">Deskripsi</th>
                  <th width="15%">Gambar</th>
                  <th width="15%"><center>Aksi</center></th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (!isset($_GET['halaman'])) {
                  $posisi = 0;
                  $halaman = 1;
                } else {
                  $halaman = $_GET['halaman'];
                  $posisi = ($halaman - 1) * $batas;
                }

                $sql = "SELECT `id_card`, `judul`, `deskripsi`, `gambar` FROM `card_beranda`";

                if (isset($_GET["katakunci"])) {
                  $katakunci = $_GET["katakunci"];
                  $sql .= " WHERE `judul` LIKE '%$katakunci%' OR `deskripsi` LIKE '%$katakunci%'";
                }

                $sql .= " ORDER BY `id_card` DESC LIMIT $posisi, $batas";
                $query = mysqli_query($koneksi, $sql);
                $no = $posisi + 1;

                while ($data = mysqli_fetch_array($query)) {
                  $id = $data['id_card'];
                  $judul = $data['judul'];
                  $deskripsi = $data['deskripsi'];
                  $gambar = $data['gambar'];
                ?>
                <tr>
                  <td><?php echo $no++; ?></td>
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
                    <a href="editcard.php?data=<?php echo $id; ?>" class="btn btn-xs btn-info" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="javascript:if(confirm('Yakin ingin menghapus card <?php echo $judul; ?>?')) 
location.href = 'card.php?aksi=hapus&data=<?php echo $id; ?>&notif=hapusberhasil'" class="btn btn-xs btn-warning" title="Hapus">
                      <i class="fas fa-trash"></i>
                    </a>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>

            <div class="card-footer clearfix">
              <ul class="pagination pagination-sm m-0 float-right">
                <?php
                if ($jum_halaman > 1) {
                  $sebelum = $halaman - 1;
                  $setelah = $halaman + 1;
                  $param = isset($_GET['katakunci']) ? "&katakunci=" . $_GET['katakunci'] : "";

                  if ($halaman > 1) {
                    echo "<li class='page-item'><a class='page-link' href='card.php?halaman=1$param'>First</a></li>";
                    echo "<li class='page-item'><a class='page-link' href='card.php?halaman=$sebelum$param'>«</a></li>";
                  }

                  for ($i = 1; $i <= $jum_halaman; $i++) {
                    if ($i >= $halaman - 4 && $i <= $halaman + 4) {
                      $active = ($i == $halaman) ? " active" : "";
                      echo "<li class='page-item$active'><a class='page-link' href='card.php?halaman=$i$param'>$i</a></li>";
                    }
                  }

                  if ($halaman < $jum_halaman) {
                    echo "<li class='page-item'><a class='page-link' href='card.php?halaman=$setelah$param'>»</a></li>";
                    echo "<li class='page-item'><a class='page-link' href='card.php?halaman=$jum_halaman$param'>Last</a></li>";
                  }
                }
                ?>
              </ul>
            </div>

          </div>
        </div>
      </section>
    </div>

    <?php include("includes/footer.php") ?>
  </div>
  <?php include("includes/script.php") ?>
</body>
</html>
