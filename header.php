<?php
// koneksi ke database
include('koneksi/koneksi.php');

// ambil data dari tabel konfigurasi_web (asumsi hanya ada 1 baris data)
$sql = "SELECT * FROM konfigurasi_web LIMIT 1";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);

// simpan hasil ke variabel
$foto_logo = $data['foto'];
$nama_univ = $data['nama_univ'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $nama_univ; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
  />
</head>
<body class="bg-[#0c2f55] text-white font-sans">

  <!-- Bagian Top Strip -->
  <div class="bg-[#0c2f55] h-10 w-full"></div>

  <!-- Navbar -->
  <nav class="bg-[#e98a00] flex flex-wrap justify-between items-center px-10 py-4">
    
    <!-- Logo dan Nama Universitas dari Database -->
    <div class="flex items-center space-x-3">
      <img
        src="assets/<?php echo $foto_logo; ?>"
        alt="Logo Universitas"
        class="w-12 h-12"
      />
      <a href="index.php">
        <div class="font-extrabold text-white text-m leading-none">
          <?php 
            // Pisahkan nama jadi dua baris seperti "UNIVERSITAS" dan "ALTHERA"
            $nama = explode(' ', strtoupper($nama_univ));
            foreach ($nama as $baris) {
              echo "<div>$baris</div>";
            }
          ?>
        </div>
      </a>
    </div>

    <!-- Menu Navigasi -->
    <ul class="hidden md:flex space-x-8 font-bold text-m text-white">
      <li class="relative group flex items-center cursor-pointer hover:text-[#0c2f55]">
        Informasi Akademik 
        <i class="fas fa-chevron-down ml-1 text-xs group-hover:text-[#0c2f55]"></i>
        <!-- Dropdown -->
        <ul class="absolute left-0 top-full mt-2 w-40 bg-[#0c2f55] text-white shadow-lg rounded-md opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10">
          <li>
            <a href="seleksimasuk.php" class="block px-4 py-2 hover:bg-[#0a2442] hover:text-white">Seleksi Masuk</a>
          </li>
          <li>
            <a href="beasiswa.php" class="block px-4 py-2 hover:bg-[#0a2442] hover:text-white">Beasiswa</a>
          </li>
        </ul>
      </li>
      <li class="cursor-pointer hover:text-[#0c2f55]"><a href="aboutalthera.php">Tentang Althera</a></li>
      <li class="cursor-pointer hover:text-[#0c2f55]"><a href="penelitian.php">Penelitian</a></li>
      <li class="cursor-pointer hover:text-[#0c2f55]"><a href="fakultas.php">Fakultas</a></li>
      <li class="cursor-pointer hover:text-[#0c2f55]"><a href="bantuan.php">Bantuan</a></li>
    </ul>
  </nav>

</body>
</html>
