<?php
include 'koneksi/koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Seleksi Masuk</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
  />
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
    <img
      src="assets/bg2.png"
      alt="Large university building with orange brick and many windows under blue sky with clouds"
      class="w-full h-[200px] sm:h-[300px] object-cover brightness-[0.20]"
    />
    <div class="absolute inset-0 flex items-center justify-center px-6 sm:px-16">
      <div class="text-center text-white max-w-xl slide-up">
        <h1 class="font-extrabold text-lg sm:text-5xl leading-tight">
          SELEKSI MASUK
        </h1>
        <h1 class="font-extrabold text-lg sm:text-5xl leading-tight">
          UNIVERSITAS ALTHERA
        </h1>
      </div>
    </div>
  </section>

  <section class="py-12 px-6 sm:px-16 bg-white">
  <div class="max-w-4xl mx-auto">
    <h2 class="text-2xl sm:text-3xl font-bold text-[#0c2f55] mb-6 slide-up">Seleksi Program Sarjana</h2>
    <ol class="space-y-8">
      <?php

        $sarjanaQuery = "SELECT * FROM seleksi_masuk WHERE kategori='Sarjana'";
        $sarjanaResult = $koneksi->query($sarjanaQuery);
        $no = 1;
        while ($row = $sarjanaResult->fetch_assoc()) {
      ?>
      <li class="flex items-start gap-4 slide-up">
        <span class="font-semibold text-lg text-[#0c2f55]"><?= $no++; ?>.</span>
        <div>
          <h3 class="font-semibold text-lg text-[#0c2f55] mb-1">
            <?= htmlspecialchars($row['judul']); ?>
          </h3>
          <p class="text-gray-700 leading-relaxed">
            <?= htmlspecialchars($row['deskripsi']); ?>
          </p>
        </div>
      </li>
      <?php } ?>
    </ol>

    <h2 class="text-2xl sm:text-3xl font-bold text-[#0c2f55] mb-6 mt-10 slide-up">Seleksi Program Diploma</h2>
    <ol class="space-y-8">
      <?php
        $diplomaQuery = "SELECT * FROM seleksi_masuk WHERE kategori='Diploma'";
        $diplomaResult = $koneksi->query($diplomaQuery);
        $no = 1;
        while ($row = $diplomaResult->fetch_assoc()) {
      ?>
      <li class="flex items-start gap-4 slide-up">
        <span class="font-semibold text-lg text-[#0c2f55]"><?= $no++; ?>.</span>
        <div>
          <h3 class="font-semibold text-lg text-[#0c2f55] mb-1">
            <?= htmlspecialchars($row['judul']); ?>
          </h3>
          <p class="text-gray-700 leading-relaxed">
            <?= htmlspecialchars($row['deskripsi']); ?>
          </p>
        </div>
      </li>
      <?php } ?>
    </ol>
  </div>
</section>


  <?php include 'footer.php'; ?>

  <script>
    const observerOptions = {
      threshold: 0.1,
    };

    const slideUpElements = document.querySelectorAll('.slide-up');

    const slideUpObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          slideUpObserver.unobserve(entry.target);
        }
      });
    }, observerOptions);

    slideUpElements.forEach((el) => {
      slideUpObserver.observe(el);
    });
  </script>
</body>
</html>
