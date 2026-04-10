<?php
include 'koneksi/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>Fakultas Universitas Althera</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap"
      rel="stylesheet"
    />
    <style>
      body {
        font-family: 'Inter', sans-serif;
      }

      .fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
      }

      .fade-in.visible {
        opacity: 1;
        transform: translateY(0);
      }

      .slide-in {
        opacity: 0;
        transform: translateX(-50px);
        transition: opacity 1s ease-out, transform 1s ease-out;
      }

      .slide-in.visible {
        opacity: 1;
        transform: translateX(0);
      }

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
  <body class="bg-white text-black">
    <?php include 'header.php';?>

    <!-- Hero Section -->
    <section class="relative">
      <img
        alt="University campus with flowers in front and historic buildings in background"
        class="w-full h-[250px] sm:h-[350px] md:h-[450px] object-cover brightness-[0.30]"
        src="assets/web3.png"
      />
      <div
        class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center px-4 "
      >
        <h1
          class="text-white font-extrabold text-center text-xl sm:text-3xl md:text-4xl leading-tight slide-up"
        >
          Fakultas <br />
          Universitas Althera
        </h1>
      </div>
    </section>

    <!-- Content Section -->
    <main class="max-w-screen-xl mx-auto px-6 py-12">
      <article class="max-w-6xl mx-auto mb-12 slide-in">
        <h2 class="font-bold text-xl md:text-2xl mb-4">
          Fakultas Universitas Althera
        </h2>
        <p class="text-base md:text-lg leading-relaxed text-justify">
          Berdiri pada 15 September 1960, Althera berkomitmen untuk terus menjadi pusat
          pengembangan ilmu nasional dan internasional. Didukung oleh dosen dengan latar
          belakang pendidikan dari kampus-kampus terkemuka dalam dan luar negeri, tenaga
          kependidikan yang cakap dan menjunjung tinggi prinsip pelayanan prima, serta
          berbagai fasilitas pendidikan untuk mengembangkan keterampilan akademik dan
          non-akademik, Universitas Althera adalah tempat terbaik untuk mengukir masa
          depan Anda!
        </p>
      </article>

      <section class="space-y-10 max-w-7xl mx-auto px-6">
        <?php
$query = "SELECT * FROM fakultas";
$result = $koneksi->query($query);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
?>
  <div class="fade-in flex flex-col sm:flex-row items-center sm:items-start space-y-6 sm:space-y-0 sm:space-x-8">
    <img 
  alt="Foto <?= htmlspecialchars($row['nama_fakultas']); ?>" 
  class="w-[200px] h-[192px] object-cover rounded-lg flex-shrink-0" 
  src="assets/<?= htmlspecialchars($row['gambar_fakultas']); ?>"
    />
    <div class="bg-[#0f2f5a] rounded-lg p-8 flex-1 text-center sm:text-left">
      <h3 class="text-[#e88a0a] font-bold text-xl mb-3 text-center">
        <?= htmlspecialchars($row['nama_fakultas']); ?>
      </h3>
      <p class="text-[#ED8B00] text-lg leading-relaxed">
        <?= htmlspecialchars($row['desk_fakultas']); ?>
      </p>
    </div>
  </div>
<?php
  }
} else {
  echo "<p class='text-center text-red-500'>Belum ada data fakultas yang tersedia.</p>";
}
?>

      </section>
    </main>

    <!-- Footer -->
    <?php include 'footer.php';?>

    <!-- JavaScript Animation -->
    <script>
      const fadeElements = document.querySelectorAll('.fade-in');
      const slideElement = document.querySelector('.slide-in');

      const observerOptions = {
        threshold: 0.1
      };

      const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            fadeObserver.unobserve(entry.target);
          }
        });
      }, observerOptions);

      fadeElements.forEach(el => fadeObserver.observe(el));

      const slideObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            slideObserver.unobserve(entry.target);
          }
        });
      }, observerOptions);

      slideObserver.observe(slideElement);

      const slideUpElement = document.querySelector('.slide-up');

const slideUpObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      slideUpObserver.unobserve(entry.target);
    }
  });
}, observerOptions);

slideUpObserver.observe(slideUpElement);

    </script>
  </body>
</html>