<?php
// koneksi database, sesuaikan confignya
include 'koneksi/koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Tentang Althera</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet"/>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }

    .fade-in-card {
      opacity: 0;
      transform: translateY(1.5rem);
      transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }

    .fade-in-card.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body class="bg-white text-white">

  <?php include 'header.php'; ?>

  <!-- Hero Image -->
  <section class="relative">
    <img
      src="assets/bg4.png"
      alt="Large university building with orange brick and many windows under blue sky with clouds"
      class="w-full h-[200px] sm:h-[300px] object-cover brightness-[0.20]"
    />
    <div class="absolute inset-0 flex items-center justify-center px-6 sm:px-16">
      <!-- Bisa isi overlay teks jika mau -->
    </div>
  </section>

  <!-- Title Bar -->
  <div class="bg-[#0D355D] text-white text-center font-extrabold text-xl py-3">
    Tentang Althera
  </div>

  <!-- News Cards Row 1 (tipe = 'utama') -->
  <section class="max-w-6xl mx-auto px-8 py-10 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 text-sm font-semibold text-white">
    <?php
    $bquery = "SELECT * FROM berita_althera WHERE tipe = 'utama'";
    $bresult = $koneksi->query($bquery);
    if ($bresult && $bresult->num_rows > 0) {
        while ($row = $bresult->fetch_assoc()) {
            $tgl = date('d', strtotime($row['tanggal']));
            $bln = date('F, Y', strtotime($row['tanggal']));
            ?>
            <article class="bg-[#0D355D] p-8 opacity-0 translate-y-6 transition-all duration-700 ease-out fade-in-card">
              <div class="text-[#E98300] font-extrabold text-4xl leading-none"><?= $tgl ?></div>
              <div class="text-[12px] font-normal mb-4"><?= $bln ?></div>
              <div class="font-extrabold leading-tight text-xl mb-3"><?= htmlspecialchars($row['judul']) ?></div>
              <?php if (!empty($row['isi'])) { ?>
                <p class="text-[12px] font-normal leading-tight text-white"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
              <?php } ?>
            </article>
    <?php
        }
    }
    ?>
  </section>

  <!-- Call to Action Text -->
  <section class="max-w-4xl mx-auto px-4 text-center mb-8">
    <h2 class="text-black font-extrabold text-3xl leading-tight mb-3">
      Jadikan
      <span class="text-[#0D355D]"> Althera</span><br/>
      dan raih masa depan cemerlang!
    </h2>
    <p class="text-lg text-[#0D355D] font-light leading-tight">
      Dengan reputasi yang unggul, lingkungan akademik yang berkualitas tinggi, sarana dan prasarana yang lengkap, suasana yang inklusif, serta dukungan dari tenaga pengajar profesional, Universitas Padjadjaran berkomitmen untuk memberikan pengalaman belajar yang optimal guna mengembangkan potensi mahasiswa menjadi prestasi yang nyata, serta didukung oleh jaringan karier yang luas di berbagai sektor industri.
    </p>
  </section>

  <!-- Dark Blue Separator -->
  <div class="bg-[#0D355D] h-8 w-full"></div>

  <!-- News Cards Row 2 (tipe = 'bawah') -->
  <section class="max-w-6xl mx-auto px-6 py-12 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-14 text-sm font-semibold text-white">
    <?php
    $bquery_bawah = "SELECT * FROM berita_althera WHERE tipe = 'bawah'";
    $bresult_bawah = $koneksi->query($bquery_bawah);
    if ($bresult_bawah && $bresult_bawah->num_rows > 0) {
        while ($row = $bresult_bawah->fetch_assoc()) {
            $tglFull = date('d-m-Y', strtotime($row['tanggal']));
            ?>
            <article class="bg-[#0D355D] p-6 rounded-md shadow-md opacity-0 translate-y-6 transition-all duration-700 ease-out fade-in-card">
              <div class="font-extrabold leading-tight mb-3 text-lg"><?= htmlspecialchars($row['judul']) ?></div>
              <p class="text-[10px] font-normal leading-tight text-white"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
              <div class="text-[9px] font-normal mt-4 text-white"><?= $tglFull ?></div>
            </article>
    <?php
        }
    }
    ?>
  </section>

  <!-- Dark Blue Separator -->
  <div class="bg-[#0D355D] h-8 w-full"></div>

  <?php include 'footer.php'; ?>

  <script>
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
        }
      });
    }, {
      threshold: 0.1
    });

    document.querySelectorAll('.fade-in-card').forEach((el) => observer.observe(el));
  </script>

</body>
</html>

<?php
$koneksi->close();
?>
