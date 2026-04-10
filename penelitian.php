<?php
include 'koneksi/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Universitas Althera Penelitian</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }

    /* Animasi Fade In & Slide Up */
    .fade-in-up {
      opacity: 0;
      transform: translateY(40px);
      transition: all 1s ease-out;
    }

    .fade-in-up.show {
      opacity: 1;
      transform: translateY(0);
    }

    /* Tambahan untuk animasi masuk pertama kali */
    .fade-in {
      animation: fadeIn 2s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
  </style>
</head>
<body class="bg-white text-gray-900 fade-in">

<?php include 'header.php';?>

<!-- Header Banner -->
<div class="w-full">
  <img src="assets/web 2.png" alt="Scientist in lab" class="w-full object-cover max-h-[300px] brightness-[0.30] transition-all duration-1000 transform hover:scale-105"/>
</div>

<!-- Judul Tengah -->
<div class="bg-[#12375a] text-white font-bold text-lg text-center py-3">
  Penelitian
</div>

<!-- Stat Section -->
<section class="bg-[#f39200] w-full px-4 py-10">
  <div class="grid grid-cols-2 sm:grid-cols-5 gap-x-6 gap-y-8 text-center text-white font-semibold">
    <div>
      <div class="text-4xl font-bold leading-tight count-up" data-target="22378">0</div>
      <button class="mt-3 bg-[#12375a] text-sm px-4 py-2 rounded-md font-medium">Publikasi Scopus</button>
    </div>
    <div>
      <div class="text-4xl font-bold leading-tight count-up" data-target="49">0</div>
      <button class="mt-3 bg-[#12375a] text-sm px-4 py-2 rounded-md font-medium">Penghargaan</button>
    </div>
    <div>
      <div class="text-4xl font-bold leading-tight count-up" data-target="198">0</div>
      <button class="mt-3 bg-[#12375a] text-sm px-4 py-2 rounded-md font-medium">Research Group</button>
    </div>
    <div>
      <div class="text-4xl font-bold leading-tight count-up" data-target="9">0</div>
      <button class="mt-3 bg-[#12375a] text-sm px-4 py-2 rounded-md font-medium">Teaching Industry</button>
    </div>
    <div>
      <div class="text-4xl font-bold leading-tight count-up" data-target="112114">0</div>
      <button class="mt-3 bg-[#12375a] text-sm px-4 py-2 rounded-md font-medium">Sitasi</button>
    </div>
  </div>
</section>

<!-- Konten Grid -->
<main class="grid grid-cols-1 md:grid-cols-2 gap-12 px-4 py-10 my-12">
  <?php
    $pquery = "SELECT * FROM penelitian";
    $result = $koneksi->query($pquery);
    if ($result->num_rows > 0){
      while ($row = $result->fetch_assoc() ){
    ?>
    <section class="max-w-xl mx-auto fade-in-up">
    <h2 class="bg-[#f39200] text-white font-bold text-xl rounded-md px-6 py-3 mb-6 text-center">
      <?= htmlspecialchars ($row['judul_penelitian']); ?>
    </h2>
    <div class="flex gap-6">
      <img src="assets/<?= htmlspecialchars ($row['img_penelitian']);?>" alt=" Foto <?= htmlspecialchars ($row['judul_penelitian']);?>" class="w-[336px] h-[283px] object-cover rounded-lg flex-shrink-0"/>
      <div class="text-base text-[#12375a] leading-relaxed">
        <div class="font-bold text-4xl mb-2"><?= htmlspecialchars ($row['num_penelitian']); ?></div>
        <p><?= htmlspecialchars ($row['desk_penelitian']); ?></p>
      </div>
    </div>
  </section>
    <?php
      }
    } else {
      echo "<p class='text-center text-red-500'>Belum ada data penelitian yang tersedia.</p>";
    }
    ?>
  <!-- Semua section akan diberi class fade-in-up
  

  <section class="max-w-xl mx-auto fade-in-up">
    <h2 class="bg-[#f39200] text-white font-bold text-xl rounded-md px-6 py-3 mb-6 text-center">
      Kerjasama Mitra
    </h2>
    <div class="flex gap-6">
      <img src="assets/image 8.png" alt="Woman in factory" class="w-[336px] h-[283px] object-cover rounded-lg flex-shrink-0"/>
      <div class="text-base text-[#12375a] leading-relaxed">
        <div class="font-bold text-3xl mb-2">78</div>
        <p>Dengan adanya karya ilmiah baru cha ewo dapat memudahkan mahasiswa dan dosen ketika sidang skripsi, dan ia mendapat penghargaan mahasiswa paling tampan.</p>
      </div>
    </div>
  </section>

  <section class="max-w-xl mx-auto fade-in-up">
    <h2 class="bg-[#f39200] text-white font-bold text-xl rounded-md px-6 py-3 mb-6 text-center">
      Keanggotaan Lab
    </h2>
    <div class="flex gap-6">
      <img src="assets/image 9.png" alt="VR User" class="w-[336px] h-[283px] object-cover rounded-lg flex-shrink-0"/>
      <div class="text-base text-[#12375a] leading-relaxed">
        <div class="font-bold text-3xl mb-2">64</div>
        <p>Dengan adanya karya ilmiah baru cha ewo dapat memudahkan mahasiswa dan dosen ketika sidang skripsi, dan ia mendapat penghargaan mahasiswa paling tampan.</p>
      </div>
    </div>
  </section>

  <section class="max-w-xl mx-auto fade-in-up">
    <h2 class="bg-[#f39200] text-white font-bold text-xl rounded-md px-6 py-3 mb-6 text-center">
      Peneliti Terbaik
    </h2>
    <div class="flex gap-6">
      <img src="assets/image 10.png" alt="Conference Woman" class="w-[336px] h-[283px] object-cover rounded-lg flex-shrink-0"/>
      <div class="text-base text-[#12375a] leading-relaxed">
        <div class="font-bold text-3xl mb-2">69</div>
        <p>Dengan adanya karya ilmiah baru dan etno dapat memudahkan mahasiswa dan dosen ketika sidang skripsi, dan ia mendapat penghargaan mahasiswa paling tampan.</p>
      </div>
    </div>
  </section> -->
</main>

<?php include 'footer.php';?>

<script>
  // Counter animation
  const counters = document.querySelectorAll('.count-up');

  const animateCount = (el, target, duration = 2000) => {
    let start = 0;
    const increment = target / (duration / 16);

    const update = () => {
      start += increment;
      if (start < target) {
        el.textContent = Math.floor(start).toLocaleString();
        requestAnimationFrame(update);
      } else {
        el.textContent = target.toLocaleString();
      }
    };

    requestAnimationFrame(update);
  };

  const countObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const targetRaw = el.getAttribute('data-target') || '0';
        const target = parseInt(targetRaw.replace(/,/g, ''));

        if (!el.classList.contains('is-counting')) {
          el.classList.add('is-counting');
          animateCount(el, target);
        }
      }
    });
  }, { threshold: 0.6 });

  counters.forEach(counter => countObserver.observe(counter));

  // Fade in on scroll
  const fadeUps = document.querySelectorAll('.fade-in-up');

  const fadeObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
      }
    });
  }, { threshold: 0.3 });

  fadeUps.forEach(el => fadeObserver.observe(el));
</script>

</body>
</html>
