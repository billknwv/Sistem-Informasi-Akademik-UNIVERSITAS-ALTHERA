<?php
session_start();
include 'koneksi/koneksi.php'; // file koneksi ke database

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Cek apakah email ada di database
    $result = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$email'");
    
    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            // Password cocok, login berhasil
            $_SESSION['user'] = $user['username']; // simpan session
            header("Location: bantuanpengguna.php"); // redirect ke dashboard
            exit();
        } else {
            $message = "Password salah.";
        }
    } else {
        $message = "Email tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Sign In - Universitas Althera</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap');
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="bg-white">
  <?php include 'header.php'; ?>

  <main class="px-20 py-12 max-w-6xl">
    <h1 class="text-3xl font-bold mb-6">Sign In</h1>

    <?php if (!empty($message)) : ?>
      <div class="mb-4 p-4 rounded text-white bg-red-500">
        <?= $message; ?>
      </div>
    <?php endif; ?>

    <form class="max-w-4xl space-y-6" method="POST" action="">
      <div>
        <label class="block mb-2 text-lg font-normal text-black" for="email">Email Address</label>
        <input autocomplete="email" name="email" class="w-full border border-[#0c2a4d] p-4 text-lg" id="email" required type="email"/>
      </div>
      <div>
        <label class="block mb-2 text-lg font-normal text-black" for="password">Password</label>
        <input name="password" class="w-full border border-[#0c2a4d] p-4 text-lg" id="password" required type="password"/>
      </div>
      <button class="bg-[#0c2a4d] text-white font-bold text-lg px-10 py-5" type="submit">
        Sign In
      </button>
    </form>

    <p class="mt-6 text-lg">
      Tidak Punya Akun?
      <a class="text-[#e98500]" href="signup.php">Membuat Akun</a>
    </p>
  </main>
</body>
</html>
