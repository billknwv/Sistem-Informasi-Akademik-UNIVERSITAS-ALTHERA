<?php
include 'koneksi/koneksi.php';
?>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Universitas Althera</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
  />
  <style>
    .fade-in {
      animation: fadeIn 2s ease-in-out;
    }
  </style>
</head>
<body class="bg-[#0c2f55] text-white font-sans fade-in">
  <?php include 'header.php'; ?>

  <section class="relative">
    <img
      src="assets/univ.png"
      alt="Large university building with orange brick and many windows under blue sky with clouds"
      class="w-full h-[200px] sm:h-[300px] object-cover brightness-[0.20]"
    />
    <div class="absolute top-0 left-0 w-full h-full flex items-center px-6 sm:px-16">
      <div class="max-w-xl text-white">
        <h1 class="font-extrabold text-lg sm:text-5xl leading-tight opacity-0 -translate-x-10 transition-all duration-700 ease-out slide-in-left">
  UNIVERSITAS ALTHERA
</h1>

        <p class="mt-1 text-sm sm:text-base font-normal leading-snug max-w-md">
          Merupakan Universitas terbaik di eropa, yang memiliki lebih dari 30
          fakultas, berdiri sejak tahun 2021.
        </p>
      </div>
    </div>
  </section>
  <section class="py-12 px-6 sm:px-16 grid grid-cols-1 sm:grid-cols-4 gap-8 bg-[#0c2f55]">
    <?php
$cquery = "SELECT * FROM card_beranda";
$result = $koneksi->query($cquery);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
?>
  <article class="bg-black rounded-xl p-4 max-w-60 mx-auto opacity-0 translate-y-6 transition-all duration-700 ease-out fade-in-card hover:bg-[#e98a00] hover:scale-105 transform">
      <img
        src="assets/<?= htmlspecialchars ($row['gambar']); ?>"
        alt=""
        class="rounded-lg mb-5 px-1"
        height="140"
        width="300"
      />
      <h3 class="font-extrabold text-xs text-white leading-tight">
        <?= htmlspecialchars ($row['judul']); ?>
      </h3>
      <p class="text-[9px] text-white mt-2 leading-tight font-normal">
        <?= htmlspecialchars ($row['deskripsi']); ?>
      </p>
    </article>
<?php
  }
} else {
  echo "<p class='text-center text-red-500'>Belum ada data fakultas yang tersedia.</p>";
}
?>
</section>

  <section class="bg-[#e98a00] py-8 px-4 sm:px-24 flex flex-col sm:flex-row justify-between text-white text-xs sm:text-sm font-bold">
    <div class="flex items-center space-x-3 mb-6 sm:mb-0 max-w-xs">
      <i class="fas fa-trophy text-2xl"></i>
      <div>
        <div class="text-3xl font-extrabold leading-none count-up" data-target="24" data-suffix="#">#0</div>
        <div class="font-normal text-[20px] leading-tight max-w-[200px]">
          menjadi universitas terkemuka di dunia dengan rank 24.
        </div>
      </div>
    </div>
    <div class="flex items-center space-x-3 mb-6 sm:mb-0 max-w-xs">
      <i class="fas fa-trophy text-2xl"></i>
      <div>
        <div class="text-3xl font-extrabold leading-none count-up" data-target="50" data-suffix="#">#0</div>
        <div class="font-normal text-[20px] leading-tight max-w-[200px]">
          Universitas dengan murid terbanyak di dunia.
        </div>
      </div>
    </div>
    <div class="flex items-center space-x-3 mb-6 sm:mb-0 max-w-xs">
      <i class="fas fa-trophy text-2xl"></i>
      <div>
        <div class="text-3xl font-extrabold leading-none count-up" data-target="304" data-suffix="#">#0</div>
        <div class="font-normal text-[20px] leading-tight max-w-[200px]">
          Universitas dengan dedikasi masyarakatt ttertinggi di dunia.
        </div>
      </div>
    </div>
    <div class="flex items-center space-x-3 max-w-xs">
      <i class="fas fa-trophy text-2xl"></i>
      <div>
        <div class="text-3xl font-extrabold leading-none count-up" data-target="217" data-suffix="#">#0</div>
        <div class="font-normal text-[20px] leading-tight max-w-[200px]">
          universitas dengan penghargaan paling banyak di seluruh dunia.
        </div>
      </div>
    </div>
  </section>

<section class="bg-[#0c2f55] py-10 px-6 sm:px-16">
  <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center sm:items-start justify-between gap-6">
    <!-- Kolom Teks -->
    <div class="text-white text-center sm:text-left flex-1">
      <h2 class="font-extrabold text-lg sm:text-4xl leading-tight opacity-0 translate-y-10 transition-all duration-700 ease-out slide-in-up">
        ALTHERA DALAM ANGKA
      </h2>
      <p class="text-white text-base font-normal mb-8">Data Per 15 Juni 2025</p>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-y-8 text-white">
        <div>
          <div class="text-4xl font-extrabold leading-none count-up" data-target="20">200</div>
          <div class="text-base font-normal mt-1">Fakultas</div>
        </div>
        <div>
          <div class="text-4xl font-extrabold leading-none count-up" data-target="80"></div>
          <div class="text-base font-normal mt-1">Program Studi</div>
        </div>
        <div>
          <div class="text-4xl font-extrabold leading-none count-up" data-target="15">0</div>
          <div class="text-base font-normal mt-1">Doktor</div>
        </div>
        <div>
          <div class="text-4xl font-extrabold leading-none count-up" data-target="110">0</div>
          <div class="text-base font-normal mt-1">Guru Besar</div>
        </div>
        <div>
          <div class="text-4xl font-extrabold leading-none count-up" data-target="90">0</div>
          <div class="text-base font-normal mt-1">Mahasiswa Baru</div>
        </div>
        <div>
          <div class="text-4xl font-extrabold leading-none count-up" data-target="10" data-suffix=" X">0 X</div>
          <div class="text-base font-normal mt-1">Juara Internasional</div>
        </div>
      </div>
    </div>

    <!-- Kolom Gambar Maskot -->
    <div class="flex justify-center sm:justify-end">
      <img
      id="maskot"
        src="assets/maskot.png"
        alt="Cartoon character with graduation cap and sunglasses holding a sun, smiling with clouds in background"
        class="w-[300] h-[300]"
        width="240"
        height="240"
      />
    </div>
  </div>
</section>


<?php include 'footer.php'; ?>

<script>
  // === COUNT UP ===
  const counters = document.querySelectorAll('.count-up');

  const animateCount = (el, target, suffix = '', duration = 2000) => {
    let start = Math.floor(Math.random() * 11) + 5; // angka awal random 5–15
    const increment = (target - start) / (duration / 16);

    const update = () => {
      start += increment;
      if (start < target) {
        el.textContent = Math.floor(start) + suffix;
        requestAnimationFrame(update);
      } else {
        el.textContent = target + suffix;
      }
    };

    requestAnimationFrame(update);
  };

  // 🟡 GANTI nama observer jadi 'countObserver'
  const countObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const target = parseInt(el.getAttribute('data-target'));
        const suffix = el.getAttribute('data-suffix') || '';

        if (!el.classList.contains('is-counting')) {
          el.classList.add('is-counting');
          animateCount(el, target, suffix);

          setTimeout(() => {
            el.classList.remove('is-counting');
            el.textContent = Math.floor(Math.random() * 11) + 5 + suffix;
          }, 3000);
        }
      }
    });
  }, { threshold: 0.6 });

  counters.forEach(counter => countObserver.observe(counter));
</script>

<script>
  // === MOUSE REPEL EFFECT (MASKOT) ===
  const maskot = document.getElementById('maskot');

  maskot.addEventListener('mousemove', (e) => {
    const rect = maskot.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;

    const deltaX = e.clientX - centerX;
    const deltaY = e.clientY - centerY;

    const repelX = -deltaX * 0.1;
    const repelY = -deltaY * 0.1;

    maskot.style.transform = `translate(${repelX}px, ${repelY}px)`;
  });

  maskot.addEventListener('mouseleave', () => {
    maskot.style.transform = 'translate(0, 0)';
  });
</script>


<script>
  const cards = document.querySelectorAll('.fade-in-card');

  const fadeObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('opacity-100', 'translate-y-0');
        entry.target.classList.remove('opacity-0', 'translate-y-6');
      }
    });
  }, {
    threshold: 0.3
  });

  cards.forEach(card => fadeObserver.observe(card));
</script>

<script>
  // === SLIDE IN ANIMATION ===
  const slideElements = document.querySelectorAll('.slide-in-left, .slide-in-up');

  const slideObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.remove('opacity-0');

        if (entry.target.classList.contains('slide-in-left')) {
          entry.target.classList.remove('-translate-x-10');
          entry.target.classList.add('translate-x-0');
        }

        if (entry.target.classList.contains('slide-in-up')) {
          entry.target.classList.remove('translate-y-10');
          entry.target.classList.add('translate-y-0');
        }
      }
    });
  }, { threshold: 0.5 });

  slideElements.forEach(el => slideObserver.observe(el));
</script>





</body>
</html>