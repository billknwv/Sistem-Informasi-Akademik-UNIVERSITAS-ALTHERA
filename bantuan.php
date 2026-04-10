
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>
   Universitas Althera Bantuan
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
   /* Use Google Fonts for the header text */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@700&display=swap');
  </style>
 </head>
 <body class="bg-white font-sans">
  <!-- Top navy bar -->
  <div class="bg-[#0B2F56] h-12">
  </div>
  <!-- Navigation bar -->
  <?php include 'header.php';?>
  <!-- Main content -->
  <main class="max-w-6xl mx-auto px-6 py-10 flex flex-col md:flex-row md:items-start md:space-x-20">
    <img 
  alt="Group of people in office discussing with digital interface overlay" 
  class="w-[735px] h-[275px] object-cover mb-8 md:mb-0" 
  src="https://storage.googleapis.com/a1aa/image/fec22b06-bc0a-4c1d-3a3e-2f301df4d496.jpg" 
  width="735" 
  height="275"
/>

   <div class="w-full md:w-72 flex justify-center md:justify-start">
        <button class="bg-[#0B2F56] text-white font-bold py-3 px-10 w-full max-w-xs" type="button">
            <a href="signin.php">Sign In</a>
    </button>
   </div>
  </main>
  <section class="max-w-6xl mx-auto px-6 pb-10">
   <h2 class="text-2xl font-semibold mb-6">
    Selamat Datang di Layanan Bantuan Althera
   </h2>
   <h3 class="text-xl font-semibold mb-4">
    Harap Di Perhatikan
   </h3>
   <ol class="list-decimal list-inside space-y-2 text-base max-w-4xl">
    <li>
     Untuk memeriksa jawaban atau membalas tiket Anda dapat dilakukan dengan cara klik "Check Ticket Status" di laman Layanan Helpdesk kemudian mengisikan email dan nomor tiket Anda dan klik "View"
    </li>
    <li>
     Anda juga dapat memeriksa jawaban atau membalas tiket melalui email yang masuk ke alamat email yang Anda daftarkan saat mengisi tiket, kemudian klik tulisan “LINK” atau “LAMAN INI” pada email tersebut
    </li>
    <li>
     Apabila Anda masih memiliki pertanyaan atau kendala lanjutan maka pada kolom Post a Reply dapat diisikan pertanyaan atau kendala tersebut kemudian klik "Post Reply"
    </li>
    <li>
     Mohon untuk tidak mengirimkan tiket dengan subyek permasalahan yang sama lebih dari satu kali agar tim kami dapat menangani permohonan atau kendala yang Anda sampaikan dengan lebih tepat.
    </li>
    <li>
     Tim kami akan memproses tiket Anda selama hari dan jam kerja (08.00 s/d 16.00 hari Senin - Jumat)
    </li>
   </ol>
  </section>
  <!-- Footer -->
  <?php
  include 'footer.php';
  ?>
 </body>
</html>
