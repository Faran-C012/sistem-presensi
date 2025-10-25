<?php
session_start();
require_once "../db/config.php";

$halaman = 'absensi_guru';
if ($_SESSION['peran'] != '1') {
  session_destroy();
  header("location: ../auth");
  exit;
}

$teacher_id = $_SESSION['teacher_id'] ?? null;
$classes = [];
$selected_class = $_GET['class_id'] ?? null;
$students = [];

if ($teacher_id) {
  // Ambil kelas yang diajar
  $stmt = $conn->prepare("SELECT id, name FROM classes WHERE teacher_id = ?");
  $stmt->bind_param("i", $teacher_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $classes = $result->fetch_all(MYSQLI_ASSOC);

  // Jika kelas dipilih, ambil data siswa
  if ($selected_class) {
    $today = date('Y-m-d');
    $stmt = $conn->prepare("
            SELECT s.id, s.nisn, s.name, 
                   COALESCE(a.status, 'alpha') as attendance_status,
                   a.notes,
                   a.created_at
            FROM students s
            LEFT JOIN attendance_status a ON s.id = a.student_id AND a.date = ?
            WHERE s.class_id = ?
            ORDER BY s.name
        ");
    $stmt->bind_param("si", $today, $selected_class);
    $stmt->execute();
    $result = $stmt->get_result();
    $students = $result->fetch_all(MYSQLI_ASSOC);
  }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark mode">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Guru | Absensi</title>
  <?php include '../style.php'; ?>
  <style>
    #video {
      width: 100%;
      max-width: 500px;
      height: auto;
      /* Hapus border dari sini */
      border-radius: 8px;
    }

    .scan-area {
      position: relative;
      display: inline-block;
    }

    .scan-overlay {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 200px;
      height: 200px;
      border: 2px solid #28a745;
      border-radius: 8px;
      pointer-events: none;
      display: none;
      /* Sembunyikan secara default */
    }

    /* Class untuk menampilkan border ketika kamera aktif */
    .camera-active #video {
      border: 2px solid #007bff;
    }

    .camera-active .scan-overlay {
      display: block;
    }

    .attendance-badge {
      font-size: 0.8em;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <?php include '../navbar.php'; ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Absensi Siswa</h1>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          <!-- Pilih Kelas -->
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Pilih Kelas</h3>
                </div>
                <div class="card-body">
                  <form method="GET" action="" class="form-inline">
                    <div class="form-group mr-3">
                      <select class="form-control" name="class_id" required onchange="this.form.submit()">
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($classes as $class): ?>
                          <option value="<?= $class['id'] ?>" <?= $selected_class == $class['id'] ? 'selected' : '' ?>>
                            <?= $class['name'] ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <?php if ($selected_class): ?>
            <div class="row">
              <!-- Absensi dengan Kamera -->
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Absensi dengan Kamera</h3>
                  </div>
                  <div class="card-body">
                    <div class="form-group text-center">
                      <div class="scan-area">
                        <video id="video" autoplay playsinline></video>
                        <div class="scan-overlay"></div>
                      </div>
                      <canvas id="canvas" style="display: none;"></canvas>
                    </div>
                    <div class="form-group text-center">
                      <button type="button" class="btn btn-primary" id="startCamera">
                        <i class="fas fa-camera"></i> Mulai Kamera
                      </button>
                      <button type="button" class="btn btn-success" id="captureBtn" disabled>
                        <i class="fas fa-camera-retro"></i> Ambil Foto
                      </button>
                      <button type="button" class="btn btn-danger" id="stopCamera" disabled>
                        <i class="fas fa-stop"></i> Stop Kamera
                      </button>
                    </div>
                    <div id="attendanceResult" class="mt-3"></div>
                  </div>
                </div>
              </div>

              <!-- Tabel Siswa -->
              <div class="col-md-6">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Daftar Siswa -
                      <?= $classes[array_search($selected_class, array_column($classes, 'id'))]['name'] ?? '' ?>
                    </h3>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-bordered table-striped">
                        <thead>
                          <tr>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($students as $student):
                            $badge_color = [
                              'hadir' => 'success',
                              'sakit' => 'info',
                              'izin' => 'warning',
                              'alpha' => 'danger'
                            ][$student['attendance_status']];
                            ?>
                            <tr>
                              <td><?= $student['nisn'] ?></td>
                              <td><?= $student['name'] ?></td>
                              <td>
                                <span class="badge bg-<?= $badge_color ?> attendance-badge">
                                  <?= ucfirst($student['attendance_status']) ?>
                                </span>
                                <?php if ($student['created_at']): ?>
                                  <br><small><?= date('H:i', strtotime($student['created_at'])) ?></small>
                                <?php endif; ?>
                              </td>
                              <td>
                                <div class="btn-group btn-group-sm">
                                  <button type="button" class="btn btn-success btn-update-status"
                                    data-student-id="<?= $student['id'] ?>" data-status="hadir">
                                    Hadir
                                  </button>
                                  <button type="button" class="btn btn-info btn-update-status"
                                    data-student-id="<?= $student['id'] ?>" data-status="sakit">
                                    Sakit
                                  </button>
                                  <button type="button" class="btn btn-warning btn-update-status"
                                    data-student-id="<?= $student['id'] ?>" data-status="izin">
                                    Izin
                                  </button>
                                  <button type="button" class="btn btn-danger btn-update-status"
                                    data-student-id="<?= $student['id'] ?>" data-status="alpha">
                                    Alpha
                                  </button>
                                </div>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php include '../footer.php'; ?>
  </div>
  <?php include '../scritp.php'; ?>

  <script>
    let stream = null;
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const startCameraBtn = document.getElementById('startCamera');
    const captureBtn = document.getElementById('captureBtn');
    const stopCameraBtn = document.getElementById('stopCamera');
    const attendanceResult = document.getElementById('attendanceResult');
    const scanArea = document.querySelector('.scan-area');

    // Mulai kamera
    startCameraBtn.addEventListener('click', async () => {
      try {
        stream = await navigator.mediaDevices.getUserMedia({
          video: { facingMode: 'user' },
          audio: false
        });
        video.srcObject = stream;
        captureBtn.disabled = false;
        stopCameraBtn.disabled = false;
        startCameraBtn.disabled = true;

        // Tambahkan class active ke scan-area untuk menampilkan border
        scanArea.classList.add('camera-active');
      } catch (err) {
        console.error("Error accessing camera: ", err);
        showResult('error', 'Tidak dapat mengakses kamera. Pastikan Anda memberikan izin.');
      }
    });

    // Stop kamera
    stopCameraBtn.addEventListener('click', () => {
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
        video.srcObject = null;
        captureBtn.disabled = true;
        stopCameraBtn.disabled = true;
        startCameraBtn.disabled = false;

        // Hapus class active untuk menyembunyikan border
        scanArea.classList.remove('camera-active');
      }
    });

    // Ambil foto dan proses
    captureBtn.addEventListener('click', () => {
      if (!stream) {
        showResult('error', 'Kamera belum diaktifkan.');
        return;
      }

      const classId = <?= $selected_class ?: 'null' ?>;

      if (!classId) {
        showResult('error', 'Pilih kelas terlebih dahulu.');
        return;
      }

      // Ambil gambar dari video
      const context = canvas.getContext('2d');
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      context.drawImage(video, 0, 0, canvas.width, canvas.height);

      // Konversi ke base64
      const imageData = canvas.toDataURL('image/jpeg');
      processAttendance(imageData, classId);
    });

    // Proses absensi
    function processAttendance(imageData, classId) {
      showResult('loading', 'Memproses wajah...');

      const base64Image = imageData.replace(/^data:image\/jpeg;base64,/, '');

      fetch('http://localhost:5000/api/recognize_face', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          image: base64Image,
          class_id: parseInt(classId)
        })
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            showResult('success',
              `Absensi berhasil!<br>
             Siswa: ${data.student_name}<br>
             Status: Hadir<br>
             Waktu: ${new Date().toLocaleTimeString()}`
            );
            // Reload halaman setelah 2 detik
            setTimeout(() => {
              window.location.reload();
            }, 2000);
          } else {
            showResult('error', data.message || 'Wajah tidak dikenali.');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showResult('error', 'Terjadi kesalahan saat memproses absensi.');
        });
    }

    // Tampilkan hasil
    function showResult(type, message) {
      let alertClass = '';
      switch (type) {
        case 'success':
          alertClass = 'alert-success';
          break;
        case 'error':
          alertClass = 'alert-danger';
          break;
        case 'loading':
          alertClass = 'alert-info';
          break;
        default:
          alertClass = 'alert-secondary';
      }

      attendanceResult.innerHTML = `
        <div class="alert ${alertClass}">
          ${type === 'loading' ? '<i class="fas fa-spinner fa-spin"></i> ' : ''}
          ${message}
        </div>
      `;
    }

    // Update status manual
    document.querySelectorAll('.btn-update-status').forEach(button => {
      button.addEventListener('click', function () {
        const studentId = this.getAttribute('data-student-id');
        const status = this.getAttribute('data-status');

        if (confirm(`Yakin ingin mengubah status menjadi ${status.toUpperCase()}?`)) {
          updateAttendanceStatus(studentId, status);
        }
      });
    });

    function updateAttendanceStatus(studentId, status) {
      fetch('../api/update_attendance.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `student_id=${studentId}&status=${status}`
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Status berhasil diperbarui!');
            window.location.reload();
          } else {
            alert('Gagal memperbarui status: ' + data.message);
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Terjadi kesalahan saat memperbarui status.');
        });
    }
  </script>
</body>

</html>