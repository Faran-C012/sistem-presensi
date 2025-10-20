<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../db/config.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - MTs Muhammadiyah</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen w-full flex">

  <!-- Kolom kiri: Form Login -->
  <div class="w-full md:w-1/3 flex items-center justify-center bg-blue-600 backdrop-blur-xl p-10 relative z-10">
    <div class="w-full max-w-sm">
      <!-- Logo / Judul -->
      <div class="text-center mb-8">
        <img src="../src/img/logo.png" alt="Logo MTs Muhammadiyah" class="mx-auto w-20 h-20 mb-4 drop-shadow-lg">
        <h1 class="text-2xl font-bold text-white tracking-wide">MTs Muhammadiyah Pekuncen</h1>
        <p class="text-blue-200 text-sm italic mt-1">"Berilmu, Berakhlak, Berprestasi"</p>
      </div>

      <?php if (!empty($error)) : ?>
        <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm font-medium text-center">
          <?= $error ?>
        </div>
      <?php endif; ?>

      <form action="" method="post" class="space-y-5">
        <div>
          <label class="block text-sm font-semibold text-white">Username</label>
          <input type="text" name="username" required placeholder="Masukkan Username"
            class="w-full mt-1 px-4 py-2 border border-blue-400 rounded-lg bg-white/10 text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-400 focus:outline-none">
        </div>

        <div>
          <label class="block text-sm font-semibold text-white">Password</label>
          <input type="password" name="pass" required placeholder="Masukkan Password"
            class="w-full mt-1 px-4 py-2 border border-blue-400 rounded-lg bg-white/10 text-white placeholder-blue-200 focus:ring-2 focus:ring-blue-400 focus:outline-none">
        </div>

        <button type="submit" name="login"
          class="w-full py-3 bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold rounded-lg shadow-lg shadow-blue-900/40 transition duration-300 flex items-center justify-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
          </svg>
          Login
        </button>
      </form>

      <p class="mt-6 text-xs text-blue-200 text-center">
        © 2025 MTs Muhammadiyah. All rights reserved.
      </p>
    </div>
  </div>

  <!-- Kolom kanan: Foto Sekolahan -->
  <div class="hidden md:block relative w-2/3">
    <img src="../src/img/MTs.png" alt="Foto Sekolah" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-blue-900/40"></div>
  </div>

  <?php
  if (isset($_POST['login'])) {

    $input_username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $input_password = sha1(trim(mysqli_real_escape_string($conn, $_POST['pass'])));

    $query_cek = mysqli_query($conn, "SELECT * FROM tb_pengguna WHERE username='$input_username' AND password='$input_password'") or die(mysqli_error($conn));
    $return_value = mysqli_num_rows($query_cek);

    if ($return_value > 0) {
      $array = mysqli_fetch_assoc($query_cek);
      $peran = $array['peran'];
      $id_pengguna = $array['id_pengguna'];
      $nama = $array['nama'];

      $_SESSION['username'] = $input_username;
      $_SESSION['peran'] = $peran;
      $_SESSION['id_pengguna'] = $id_pengguna;
      $_SESSION['nama'] = $nama;

      if ($peran == "0") {
        echo "<script>window.location = '../dashboard_admin'</script>";
      } elseif ($peran == "1") {
        echo "<script>window.location = '../dashboard_dosen'</script>";
      } elseif ($peran == "2") {
        echo "<script>window.location = '../dashboard_mahasiswa'</script>";
      }
    } else {
      echo "<script>alert('Username atau password salah!')</script>";
      echo "<script>window.location='../auth'</script>";
    }
  }
  ?>
</body>
</html>
