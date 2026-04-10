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
    $id = $_GET['data']; // id dari tabel beasiswa

    // Query hapus data dari tabel beasiswa
    $sql_dh = "DELETE FROM `beasiswa` WHERE `id` = '$id'";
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
              <h3><i class="fas fa-graduation-cap"></i> Beasiswa</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card">
          <div class="card-header">
            <div class="card-tools">
              <a href="tambahbeasiswa.php" class="btn btn-sm btn-info float-right">
                <i class="fas fa-plus"></i> Tambah Beasiswa
              </a>
            </div>
          </div>

          <div class="card-body">
            <div class="col-md-12">
              <form method="get" action="beasiswa.php">
                <div class="row">
                  <div class="col-md-4 mb-2">
                    <input type="text" class="form-control" id="kata_kunci" name="katakunci" placeholder="Cari beasiswa...">
                  </div>
                  <div class="col-md-5 mb-2">
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-search"></i> Search
                    </button>
                  </div>
                </div>
              </form>
            </div><br>

            <div class="col-sm-12">
              <?php if (!empty($_GET['notif'])) { ?>
                <?php if ($_GET['notif'] == "tambahberhasil") { ?>
                  <div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>
                <?php } else if ($_GET['notif'] == "editberhasil") { ?>
                  <div class="alert alert-success" role="alert">Data Berhasil Diubah</div>
                <?php } else if ($_GET['notif'] == "hapusberhasil") { ?>
                  <div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>
                <?php } ?>
              <?php } ?>
            </div>

            <?php
            $batas = 4;
            $sql_jum = "SELECT b.id, bk.nama_kategori, b.nama_beasiswa FROM beasiswa b JOIN beasiswa_kategori bk ON b.id_kategori = bk.id";

            if (isset($_GET["katakunci"])) {
              $katakunci = mysqli_real_escape_string($koneksi, $_GET["katakunci"]);
              $sql_jum .= " WHERE b.nama_beasiswa LIKE '%$katakunci%' OR bk.nama_kategori LIKE '%$katakunci%'";
            }

            $sql_jum .= " ORDER BY b.id DESC";
            $query_jum = mysqli_query($koneksi, $sql_jum);
            $jum_data = mysqli_num_rows($query_jum);
            $jum_halaman = ceil($jum_data / $batas);
            ?>

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="20%">Jenis Beasiswa</th>
                  <th width="30%">Nama Beasiswa</th>
                  <th width="15%">
                    <center>Aksi</center>
                  </th>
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

                $sql = "SELECT b.id, bk.nama_kategori, b.nama_beasiswa FROM beasiswa b JOIN beasiswa_kategori bk ON b.id_kategori = bk.id";

                if (isset($_GET["katakunci"])) {
                  $katakunci = mysqli_real_escape_string($koneksi, $_GET["katakunci"]);
                  $sql .= " WHERE b.nama_beasiswa LIKE '%$katakunci%' OR bk.nama_kategori LIKE '%$katakunci%'";
                }

                $sql .= " ORDER BY b.id DESC LIMIT $posisi, $batas";
                $query = mysqli_query($koneksi, $sql);
                $no = $posisi + 1;

                while ($data = mysqli_fetch_array($query)) {
                  $id = $data['id'];
                  $nama_kategori = $data['nama_kategori'];
                  $nama_beasiswa = $data['nama_beasiswa'];
                ?>
                  <tr>
                    <td><?php echo $no; ?></td>
                    <td><?php echo $nama_kategori; ?></td>
                    <td><?php echo $nama_beasiswa; ?></td>
                    <td align="center">
                      <a href="editbeasiswa.php?data=<?php echo $id; ?>" class="btn btn-xs btn-info">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <a href="beasiswa.php?aksi=hapus&data=<?php echo $id; ?>&notif=hapusberhasil"
                        onclick="return confirm('Yakin ingin menghapus data <?php echo $nama_beasiswa; ?>?')"
                        class="btn btn-xs btn-warning">
                        <i class="fas fa-trash"></i> Hapus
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
                  echo "<li class='page-item'><a class='page-link' href='beasiswa.php?halaman=1$param'>First</a></li>";
                  echo "<li class='page-item'><a class='page-link' href='beasiswa.php?halaman=$sebelum$param'>&laquo;</a></li>";
                }

                for ($i = 1; $i <= $jum_halaman; $i++) {
                  if ($i == $halaman) {
                    echo "<li class='page-item active'><a class='page-link'>$i</a></li>";
                  } else {
                    echo "<li class='page-item'><a class='page-link' href='beasiswa.php?halaman=$i$param'>$i</a></li>";
                  }
                }

                if ($halaman != $jum_halaman) {
                  echo "<li class='page-item'><a class='page-link' href='beasiswa.php?halaman=$setelah$param'>&raquo;</a></li>";
                  echo "<li class='page-item'><a class='page-link' href='beasiswa.php?halaman=$jum_halaman$param'>Last</a></li>";
                }
              }
              ?>
            </ul>
          </div>
        </div>
      </section>
    </div>

    <?php include("includes/footer.php") ?>
  </div>

  <?php include("includes/script.php") ?>
</body>

</html>
