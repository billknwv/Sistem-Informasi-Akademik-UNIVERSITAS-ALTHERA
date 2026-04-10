<?php
session_start();
include('../koneksi/koneksi.php');

if (isset($_GET['data'])) {
  $id_seleksi_masuk = $_GET['data'];
  $sql = "SELECT * FROM seleksi_masuk WHERE id_seleksi_masuk = '$id_seleksi_masuk'";
  $query = mysqli_query($koneksi, $sql);
  
  if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    $kategori = $data['kategori'];
    $judul = $data['judul'];
    $deskripsi = $data['deskripsi'];
  } else {
    header("Location: seleksimasuk.php?notif=datanotfound");
    exit;
  }
} else {
  header("Location: seleksimasuk.php?notif=idkosong");
  exit;
}
?>

<?php
// Ambil data enum untuk dropdown kategori
$sql_enum = "SHOW COLUMNS FROM seleksi_masuk LIKE 'kategori'";
$query_enum = mysqli_query($koneksi, $sql_enum);
$data_enum = mysqli_fetch_assoc($query_enum);
$type = $data_enum['Type'];
$enum_values = str_replace(["enum(", ")", "'"], "", $type);
$options = explode(",", $enum_values);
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
              <h3><i class="fas fa-edit"></i> Edit Seleksi Masuk</h3>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="seleksimasuk.php">Seleksi Masuk</a></li>
                <li class="breadcrumb-item active">Edit Seleksi Masuk</li>
              </ol>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card card-info">
          <div class="p-3 mb-2 bg-secondary text-white">
            <h3 class="card-title" style="margin-top:5px;"><i class="fas fa-edit"></i> Form Edit Seleksi Masuk</h3>
            <div class="card-tools">
              <a href="seleksimasuk.php" class="btn btn-sm btn-warning float-right">
                <i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
            </div>
          </div>
          <br>
          <div class="col-sm-10">
            <?php if (!empty($_GET['notif']) && $_GET['notif'] == "editkosong") { ?>
              <div class="alert alert-danger" role="alert">
                Maaf semua data wajib di isi
              </div>
            <?php } ?>
          </div>

          <form class="form-horizontal" method="post" action="konfirmasieditseleksimasuk.php">
            <input type="hidden" name="id" value="<?= $id_seleksi_masuk; ?>">
            <div class="card-body">
              <div class="form-group row">
                <label for="kategori" class="col-sm-3 col-form-label">Jenis Seleksi</label>
                <div class="col-sm-7">
                  <select name="kategori" id="kategori" class="form-control">
                    <option value="">-- Pilih Jenis Seleksi --</option>
                    <?php foreach ($options as $option) { ?>
                      <option value="<?= $option; ?>" <?= $option == $data['kategori'] ? 'selected' : '' ?>>
                        <?= $option; ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>

              <div class="form-group row">
                <label for="judul" class="col-sm-3 col-form-label">Judul</label>
                <div class="col-sm-7">
                  <input type="text" class="form-control" id="judul" name="judul" value="<?= $data['judul']; ?>">
                </div>
              </div>

              <div class="form-group row">
                <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
                <div class="col-sm-7">
                  <textarea name="deskripsi" class="form-control" id="deskripsi" rows="5"><?= $data['deskripsi']; ?></textarea>
                </div>
              </div>
            </div>

            <div class="card-footer">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-info float-right">
                  <i class="fas fa-edit"></i> Edit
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
