<?php
include 'koneksi/koneksi.php';

$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];
    $jenis_bantuan = $_POST['jenis_bantuan'];

    // 1. Cari ID user berdasarkan email
    $queryUser = "SELECT id_user FROM user WHERE username = ?";
    $stmtUser = $koneksi->prepare($queryUser);
    $stmtUser->bind_param("s", $email);
    $stmtUser->execute();
    $resultUser = $stmtUser->get_result();

    if ($resultUser->num_rows > 0) {
        $userRow = $resultUser->fetch_assoc();
        $id_user = $userRow['id_user'];

        // 2. Cari mahasiswa berdasarkan id_user, nama dan no_telp
        $queryMhs = "SELECT id_mhs FROM mahasiswa WHERE nama_mhs = ? AND email_mhs = ? AND no_telp = ?";
        $stmtMhs = $koneksi->prepare($queryMhs);
        $stmtMhs->bind_param("sis", $fullname, $id_user, $phone); // s: nama, i: email_mhs (id_user), s: telp
        $stmtMhs->execute();
        $resultMhs = $stmtMhs->get_result();

        if ($resultMhs->num_rows > 0) {
            $mhsRow = $resultMhs->fetch_assoc();
            $id_mhs = $mhsRow['id_mhs'];

            // 3. Insert ke tabel bantuan
            $insert = "INSERT INTO bantuan (id_mhs, pesan, jenis_bantuan, respon_admin) VALUES (?, ?, ?, '')";
            $stmtInsert = $koneksi->prepare($insert);
            $stmtInsert->bind_param("iss", $id_mhs, $message, $jenis_bantuan);
            $stmtInsert->execute();

            $status = "Ticket berhasil dikirim.";
        } else {
            $status = "Data mahasiswa tidak cocok.";
        }
    } else {
        $status = "Email tidak terdaftar.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Open a new Ticket</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-white m-0 p-0">
  <!-- Orange Header -->
  <?php include 'headerpengguna.php'; ?>
  
  <!-- Main Content -->
  <main class="px-8 py-8 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-2">Open a new Ticket</h1>
    <p class="mb-6 text-base font-normal">Please fill in the form below to open a new ticket</p>

    <?php if ($status): ?>
      <div class="mb-4 p-4 rounded <?php echo ($status == 'Ticket berhasil dikirim.') ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
        <?= $status ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
      <section>
        <h2 class="text-xl font-semibold mb-3">Informasi Kontak</h2>

        <label class="block mb-1 text-base font-normal" for="email">Email aktif yang dapat digunakan</label>
        <textarea class="w-full border border-gray-300 mb-4 resize-none px-2 py-2" name="email" id="email" rows="1" required></textarea>

        <label class="block mb-1 text-base font-normal" for="fullname">Nama Lengkap</label>
        <textarea class="w-full border border-gray-300 mb-4 resize-none px-2 py-2" name="fullname" id="fullname" rows="1" required></textarea>

        <label class="block mb-1 text-base font-normal" for="phone">No Tlp</label>
        <textarea class="w-full border border-gray-300 mb-6 resize-none px-2 py-2" name="phone" id="phone" rows="1" required></textarea>

        <label class="block mb-1 text-base font-normal" for="message">Pesan</label>
        <textarea class="w-full border border-gray-300 mb-6 resize-none px-2 py-2" name="message" id="message" rows="3" placeholder="Tuliskan Pesanmu..." required></textarea>

        <hr class="border-gray-400"/>
      </section>

      <section>
        <h3 class="text-xl font-semibold mb-3">Jenis Bantuan</h3>
        <select name="jenis_bantuan" class="w-72 border border-gray-300 px-3 py-2 text-base font-normal" required>
          <option value="">--Jenis Bantuan--</option>
          <option value="Penurunan UKT">Penurunan UKT</option>
          <option value="Pengajuan Proposal">Pengajuan Proposal</option>
        </select>
      </section>

      <div class="flex gap-4">
        <button class="bg-[#07375e] text-[#e88300] font-semibold text-lg px-8 py-2" type="submit">
          Submit
        </button>
        <a href="bantuanpengguna.php" class="bg-gray-300 hover:bg-gray-400 text-black font-semibold text-lg px-8 py-2 text-center inline-block">
          Back
        </a>
      </div>
    </form>
  </main>

  <!-- Footer -->
  <footer class="bg-[#323a43] h-24 w-full mt-12"></footer>
</body>
</html>
