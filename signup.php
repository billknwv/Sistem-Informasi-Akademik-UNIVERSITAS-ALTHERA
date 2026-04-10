<?php
include 'koneksi/koneksi.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Password dan konfirmasi tidak cocok.";
    } elseif (strlen($password) < 6) {
        $message = "Password minimal 6 karakter.";
    } else {
        // Cek apakah email sudah ada
        $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$email'");
        if (mysqli_num_rows($cek) > 0) {
            $message = "Email sudah terdaftar.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert ke database
            $insert = mysqli_query($koneksi, "INSERT INTO user (username, password) VALUES ('$email', '$hashed_password')");
            if ($insert) {
                $message = "Pendaftaran berhasil. Silakan login.";
            } else {
                $message = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Sign Up - Universitas Althera</title>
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
    <h1 class="text-3xl font-bold mb-6">Sign Up</h1>

    <?php if (!empty($message)) : ?>
      <div class="mb-4 p-4 border rounded text-white <?php echo strpos($message, 'berhasil') !== false ? 'bg-green-500' : 'bg-red-500'; ?>">
        <?= $message; ?>
      </div>
    <?php endif; ?>

    <form class="max-w-4xl space-y-6" method="POST" action="">
      <div>
        <label class="block mb-2 text-lg font-normal text-black" for="email">Email Address</label>
        <input autocomplete="email" class="w-full border border-[#0c2a4d] p-4 text-lg" id="email" name="email" type="email" required />
      </div>

      <div>
        <label class="block mb-1 text-lg font-normal text-black" for="password">Password</label>
        <input class="w-full border border-[#0c2a4d] p-4 text-lg" id="password" name="password" type="password" required minlength="6" />
      </div>

      <div>
        <label class="block mb-1 text-lg font-normal text-black" for="confirm_password">Confirm Password</label>
        <input class="w-full border border-[#0c2a4d] p-4 text-lg" id="confirm_password" name="confirm_password" type="password" required />
      </div>

      <button class="bg-[#0c2a4d] text-white font-bold text-lg px-10 py-5" type="submit">Sign Up</button>
    </form>

    <p class="mt-6 text-lg">
      Sudah Punya Akun?
      <a class="text-[#e98500]" href="signin.php">Masuk Akun</a>
    </p>
  </main>
</body>
</html>
