<?php
include('../koneksi/koneksi.php');
session_start(); // WAJIB ADA
if (!isset($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit;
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
              <h3><i class="fas fa-hands-helping"></i> Bantuan</h3>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list-ul"></i> Data Permintaan Bantuan</h3>
          </div>

          <div class="card-body">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="15%">Nama</th>
                  <th width="15%">Email</th>
                  <th width="25%">Pesan</th>
                  <th width="15%">Jenis Bantuan</th>
                  <th width="10%">Status</th>
                  <th width="15%">
                    <center>Aksi</center>
                  </th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT b.id_bantuan, m.nama_mhs, u.username AS email, b.pesan, b.jenis_bantuan, b.respon_admin 
                        FROM bantuan b 
                        JOIN mahasiswa m ON b.id_mhs = m.id_mhs 
                        JOIN user u ON m.email_mhs = u.id_user 
                        ORDER BY b.id_bantuan DESC";
                $query = mysqli_query($koneksi, $sql);
                $no = 1;

                while ($data = mysqli_fetch_assoc($query)) {
                  $id_bantuan = $data['id_bantuan'];
                  $nama_mhs = $data['nama_mhs'];
                  $email = $data['email'];
                  $pesan = $data['pesan'];
                  $jenis_bantuan = $data['jenis_bantuan'];
                  $respon = $data['respon_admin'];
                  $status = empty($respon) ? "Belum Dibalas" : "Sudah Dibalas";
                ?>
                  <tr>
                    <td><?php echo $no; ?></td>
                    <td><?php echo $nama_mhs; ?></td>
                    <td><?php echo $email; ?></td>
                    <td><?php echo $pesan; ?></td>
                    <td><?php echo $jenis_bantuan; ?></td>
                    <td><?php echo $status; ?></td>
                    <td align="center">
                      <?php if (empty($respon)) { ?>
                        <a href="balasbantuan.php?data=<?php echo $id_bantuan; ?>" class="btn btn-xs btn-info" title="Balas">
                          <i class="fas fa-reply"></i> Balas
                        </a>
                      <?php } else { ?>
                        <a href="detailbantuan.php?data=<?php echo $id_bantuan; ?>" class="btn btn-xs btn-success" title="Lihat Balasan">
                          <i class="fas fa-eye"></i> Detail
                        </a>
                      <?php } ?>
                    </td>
                  </tr>
                <?php $no++;
                } ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>

    <?php include("includes/footer.php") ?>
  </div>

  <?php include("includes/script.php") ?>
</body>

</html>
