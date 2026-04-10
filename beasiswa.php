<?php
include 'koneksi/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Beasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <style>
    .slide-up {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }
    .slide-up.visible {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>

  <section class="relative">
    <img src="assets/bg3.png" alt="Banner" class="w-full h-[200px] sm:h-[300px] object-cover brightness-[0.20]" />
    <div class="absolute inset-0 flex items-center justify-center px-6 sm:px-16">
      <div class="text-center text-white max-w-xl slide-up">
        <h1 class="font-extrabold text-lg sm:text-5xl leading-tight">BEASISWA</h1>
        <h1 class="font-extrabold text-lg sm:text-5xl leading-tight">UNIVERSITAS ALTHERA</h1>
      </div>
    </div>
  </section>

  <section class="py-12 px-6 sm:px-16 bg-white">
    <div class="max-w-4xl mx-auto text-gray-700">

      <p class="leading-relaxed slide-up mb-6">
        Universitas Althera menyediakan berbagai jenis beasiswa bagi mahasiswa berprestasi maupun mahasiswa kurang mampu yang bersumber dari instansi pemerintah maupun institusi non-pemerintah. Pengelolaan, pendaftaran, dan seleksi beasiswa Althera diselenggarakan secara online maupun offline oleh Bagian Kemahasiswaan Althera.
      </p>

      <?php
        // Ambil semua kategori beasiswa
        $bquery = "SELECT * FROM beasiswa_kategori ORDER BY id ASC";
        $bresult = $koneksi->query($bquery);

        if ($bresult->num_rows > 0) {
          while ($bkategori = $bresult->fetch_assoc()) {
            echo '<div class="mb-6">';
            echo '<h2 class="text-xl font-bold mb-3 slide-up">'.htmlspecialchars($bkategori['nama_kategori']).'</h2>';
            echo '<ol class="list-decimal list-inside text-gray-700">';

            // Ambil beasiswa berdasarkan kategori
            $bquery = "SELECT * FROM beasiswa WHERE id_kategori = {$bkategori['id']} ORDER BY nama_beasiswa ASC";
            $bsubresult = $koneksi->query($bquery);

            if ($bsubresult->num_rows > 0) {
              while ($bdata = $bsubresult->fetch_assoc()) {
                echo '<li class="py-2 slide-up">'.htmlspecialchars($bdata['nama_beasiswa']).'</li>';
              }
            } else {
              echo '<li class="text-gray-500 slide-up italic">Belum ada beasiswa dalam kategori ini.</li>';
            }

            echo '</ol>';
            echo '</div>';
          }
        } else {
          echo "<p class='text-red-500'>Data kategori beasiswa tidak ditemukan.</p>";
        }
      ?>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script>
    const observerOptions = {
      threshold: 0.1,
    };

    const slideUpElements = document.querySelectorAll('.slide-up');

    const slideUpObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    slideUpElements.forEach(el => {
      slideUpObserver.observe(el);
    });
  </script>
</body>
</html>
