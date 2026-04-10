<?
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

    <div class="content-wrapper">
      <!-- Content Header -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h3><i class="fas fa-plus"></i> Tambah Beasiswa</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="beasiswa.php">Beasiswa</a></li>
                <li class="breadcrumb-item active">Tambah Beasiswa</li>
              </ol>
            </div>
          </div>
        </div>
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="card card-info">
          <div class="card-header">
            <h3 class="card-title"><i class="far fa-list-alt"></i> Form Tambah Beasiswa</h3>
            <div class="card-tools">
              <a href="beasiswa.php" class="btn btn-sm btn-warning float-right">
                <i class="fas fa-arrow-alt-circle-left"></i> Kembali
              </a>
            </div>
          </div>

          <!-- Notifikasi -->
          <div class="col-sm-10 mt-3">
            <?php if (!empty($_GET['notif']) && $_GET['notif'] == "tambahkosong") { ?>
              <div class="alert alert-danger" role="alert">
                Maaf, semua data wajib diisi.
              </div>
            <?php } ?>
          </div>

          <!-- Form Start -->
          <form class="form-horizontal" method="post" action="konfirmasibeasiswa.php">
            <div class="card-body">
              <div class="form-group row">
                <label for="kategori" class="col-sm-3 col-form-label">Kategori Beasiswa</label>
                <div class="col-sm-7">
                  <select name="kategori" id="kategori" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    include('../koneksi/koneksi.php');
                    $sql_kategori = "SELECT * FROM beasiswa_kategori ORDER BY nama_kategori ASC";
                    $query_kategori = mysqli_query($koneksi, $sql_kategori);
                    while ($kategori = mysqli_fetch_array($query_kategori)) {
                      echo "<option value='" . $kategori['id'] . "'>" . $kategori['nama_kategori'] . "</option>";
                    }
                    ?>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <label for="nama" class="col-sm-3 col-form-label">Nama Beasiswa</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Beasiswa">
                </div>
              </div>
            </div>

            <!-- Footer -->
            <div class="card-footer">
              <div class="col-sm-12 text-right">
                <button type="submit" class="btn btn-info">
                  <i class="fas fa-plus"></i> Tambah
                </button>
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
