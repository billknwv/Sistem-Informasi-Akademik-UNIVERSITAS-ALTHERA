<?php
session_start();
include 'koneksi/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit();
}

$username = $_SESSION['user'];

// Ambil id_user dari tabel user
$stmt = $koneksi->prepare("SELECT id_user FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result_user = $stmt->get_result();
$user = $result_user->fetch_assoc();

if (!$user) {
    die("User tidak ditemukan.");
}

$id_user = $user['id_user'];

// Ambil data mahasiswa
$stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE email_mhs = ?");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result_mhs = $stmt->get_result();
$mahasiswa = $result_mhs->fetch_assoc();

if (!$mahasiswa) {
    die("Data mahasiswa tidak ditemukan.");
}

$id_mhs = $mahasiswa['id_mhs'];

// Ambil data bantuan terbaru mahasiswa ini
$stmt = $koneksi->prepare("SELECT * FROM bantuan WHERE id_mhs = ? ORDER BY id_bantuan DESC LIMIT 1");
$stmt->bind_param("i", $id_mhs);
$stmt->execute();
$result_bantuan = $stmt->get_result();
$bantuan = $result_bantuan->fetch_assoc();

$pesan = $bantuan['pesan'] ?? 'Belum ada pengajuan.';
$respon_admin = !empty($bantuan['respon_admin']) ? $bantuan['respon_admin'] : 'Admin Belum Merespon';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Pengajuan Proposal</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
    body {
      font-family: Arial, sans-serif;
    }
  </style>
</head>
<body class="bg-white min-h-screen flex flex-col justify-between">
  <!-- Header -->
  <?php include 'headerpengguna.php'; ?>

  <!-- Main content -->
  <main class="px-6 py-6 max-w-4xl w-full mx-auto flex-grow">
    <h1 class="font-extrabold text-xl mb-1">Pengajuan Proposal</h1>
    <p class="mb-4 text-sm">Informasi Tiket Terbaru</p>

    <!-- Tabel Mahasiswa -->
    <table class="w-full border border-gray-400 border-collapse mb-8">
      <tbody>
        <tr>
          <td class="text-red-600 px-3 py-2 border border-gray-400 font-bold">Users Information</td>
        </tr>
        <tr>
          <td class="px-3 py-2 border border-gray-400">Nama : <?= htmlspecialchars($mahasiswa['nama_mhs']) ?></td>
        </tr>
        <tr>
          <td class="px-3 py-2 border border-gray-400">E-mail : <?= htmlspecialchars($username) ?></td>
        </tr>
        <tr>
          <td class="px-3 py-2 border border-gray-400">Phone : <?= htmlspecialchars($mahasiswa['no_telp']) ?></td>
        </tr>
      </tbody>
    </table>

    <!-- Pesan Mahasiswa -->
    <section class="mb-6">
      <h2 class="bg-[#003057] text-white font-semibold px-3 py-2">Mahasiswa</h2>
      <div class="border border-gray-400 px-3 py-4 min-h-[100px]" id="inputuser">
        <?= htmlspecialchars($pesan) ?>
      </div>
    </section>

    <!-- Respon Admin -->
    <section class="mb-6">
      <h2 class="bg-[#e98500] text-white font-semibold px-3 py-2">Admin</h2>
      <div class="border border-gray-400 px-3 py-4 min-h-[100px]" id="responadmin">
        <?= htmlspecialchars($respon_admin) ?>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-[#2f3642] h-24">
  </footer>
</body>
</html>
