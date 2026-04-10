<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Cek apakah user sudah login
$username = isset($_SESSION['user']) ? $_SESSION['user'] : 'Tamu';
?>

<!-- Header Universitas Althera -->
<header>
  <!-- Bagian atas (navy) -->
  <div class="bg-[#0B2F56] h-12 w-full"></div>

  <!-- Bagian bawah (orange) -->
  <div class="bg-[#F59E0B] h-20 flex justify-between items-center px-6 md:px-10">
    <!-- Logo Universitas Althera -->
     <a href="bantuan.php">
      <div class="flex items-center space-x-3">
      <img src="assets/logo.png" alt="Logo Universitas Althera" class="h-8"/> 
      <span class="text-white font-extrabold text-lg">UNIVERSITAS<br/>ALTHERA</span>
    </div>
     </a>
    

    <!-- Informasi user Mahasiswa -->
    <div class="flex items-center text-white font-semibold space-x-2">
      <span><?= htmlspecialchars($username) ?></span>
      <i class="fas fa-user"></i>
    </div>
  </div>
</header>
