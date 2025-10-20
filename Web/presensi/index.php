<?php 
session_start();

$halaman = 'presensi';
if ($_SESSION['peran'] != '1' ){ // pastikan role admin
    session_destroy();
    header("Location: ../auth"); // arahkan ke login jika bukan admin
    exit;
} else {
  date_default_timezone_set('Asia/Jakarta');

  // Jadwal absensi manual
  $mulai = strtotime("00:00");
  $selesai = strtotime("23:59");
  $sekarang = time();
  $absensi_aktif = ($sekarang >= $mulai && $sekarang <= $selesai);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Absensi Selfie | Admin</title>
  <?php include '../style.php'; ?>
  <style>
    video, canvas {
      width: 100%;
      max-width: 400px;
      border-radius: 12px;
      border: 2px solid #ddd;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <!-- Navbar -->
    <?php include '../navbar.php'; ?>
    <!-- /.navbar -->

    <!-- Sidebar -->
    <?php include '../sidebar.php'; ?>
    <!-- /.sidebar -->

    <!-- Content Wrapper -->
    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <h4 class="text-center mb-4">Absensi Selfie Siswa MTs</h4>
        </div>
      </div>

      <!-- Main Content -->
      <section class="content">
        <div class="container-fluid">
          <?php if (!$absensi_aktif): ?>
            <div class="alert alert-warning text-center">
              Absensi belum dibuka atau sudah ditutup. (Buka pukul 07:00 - 07:30)
            </div>
          <?php else: ?>
            <div class="card mx-auto shadow-sm p-3" style="max-width: 450px;">
              <video id="video" autoplay></video>
              <canvas id="canvas" style="display:none;"></canvas>

              <div class="mt-3 text-center">
                <button id="btnCapture" class="btn btn-primary">Ambil Foto</button>
                <button id="btnSubmit" class="btn btn-success" disabled>Kirim Absensi</button>
              </div>

              <p id="status" class="mt-3 text-center text-muted"></p>
            </div>
          <?php endif; ?>
        </div>
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Footer -->
    <?php include '../footer.php'; ?>
    <!-- /.footer -->
  </div>
  <!-- ./wrapper -->

  <?php include '../scritp.php'; ?>

  <script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const btnCapture = document.getElementById('btnCapture');
    const btnSubmit = document.getElementById('btnSubmit');
    const statusText = document.getElementById('status');

    // Aktifkan kamera
    if (navigator.mediaDevices.getUserMedia) {
      navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => video.srcObject = stream)
        .catch(() => alert("Kamera tidak bisa diakses."));
    }

    btnCapture.onclick = () => {
      const ctx = canvas.getContext('2d');
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
      btnSubmit.disabled = false;
      statusText.innerText = "Foto siap dikirim.";
    };

    btnSubmit.onclick = () => {
      const dataUrl = canvas.toDataURL('image/jpeg');
      fetch('proses_selfie.php', {
        method: 'POST',
        body: JSON.stringify({ image: dataUrl }),
        headers: { 'Content-Type': 'application/json' }
      })
      .then(res => res.text())
      .then(msg => statusText.innerText = msg);
    };
  </script>
</body>
</html>
<?php } ?>
