<?php
session_start();
require_once "../db/config.php";

$halaman = 'laporan_guru';
if ($_SESSION['peran'] != '1') {
  session_destroy();
  header("location: ../auth");
  exit;
}

$teacher_id = $_SESSION['teacher_id'] ?? null;
$classes = [];
$selected_class = $_GET['class_id'] ?? null;
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$report_data = [];

if ($teacher_id) {
  // Ambil kelas yang diajar
  $stmt = $conn->prepare("SELECT id, name FROM classes WHERE teacher_id = ?");
  $stmt->bind_param("i", $teacher_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $classes = $result->fetch_all(MYSQLI_ASSOC);

  // Jika kelas dipilih, ambil data laporan
  if ($selected_class) {
    $stmt = $conn->prepare("
            SELECT s.id, s.nisn, s.name,
                   COUNT(CASE WHEN a.status = 'hadir' THEN 1 END) as hadir,
                   COUNT(CASE WHEN a.status = 'sakit' THEN 1 END) as sakit,
                   COUNT(CASE WHEN a.status = 'izin' THEN 1 END) as izin,
                   COUNT(CASE WHEN a.status = 'alpha' THEN 1 END) as alpha
            FROM students s
            LEFT JOIN attendance_status a ON s.id = a.student_id AND a.date BETWEEN ? AND ?
            WHERE s.class_id = ?
            GROUP BY s.id, s.nisn, s.name
            ORDER BY s.name
        ");
    $stmt->bind_param("ssi", $start_date, $end_date, $selected_class);
    $stmt->execute();
    $result = $stmt->get_result();
    $report_data = $result->fetch_all(MYSQLI_ASSOC);
  }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark mode">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Guru | Laporan</title>
  <?php include '../style.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <?php include '../navbar.php'; ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Laporan Absensi</h1>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          <!-- Filter -->
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Filter Laporan</h3>
                </div>
                <div class="card-body">
                  <form method="GET" action="" class="form-inline">
                    <div class="form-group mr-3">
                      <select class="form-control" name="class_id" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($classes as $class): ?>
                          <option value="<?= $class['id'] ?>" <?= $selected_class == $class['id'] ? 'selected' : '' ?>>
                            <?= $class['name'] ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="form-group mr-3">
                      <input type="date" class="form-control" name="start_date" value="<?= $start_date ?>" required>
                    </div>
                    <div class="form-group mr-3">
                      <input type="date" class="form-control" name="end_date" value="<?= $end_date ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-filter"></i> Filter
                    </button>
                    <?php if ($selected_class): ?>
                      <button type="button" class="btn btn-success ml-2" onclick="exportToExcel()">
                        <i class="fas fa-file-excel"></i> Export Excel
                      </button>
                    <?php endif; ?>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <?php if ($selected_class && !empty($report_data)): ?>
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">
                      Laporan Absensi -
                      <?= $classes[array_search($selected_class, array_column($classes, 'id'))]['name'] ?? '' ?>
                      <br><small>Periode: <?= date('d/m/Y', strtotime($start_date)) ?> -
                        <?= date('d/m/Y', strtotime($end_date)) ?></small>
                    </h3>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-bordered table-striped" id="reportTable">
                        <thead>
                          <tr>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th class="bg-success text-white">Hadir</th>
                            <th class="bg-info text-white">Sakit</th>
                            <th class="bg-warning text-white">Izin</th>
                            <th class="bg-danger text-white">Alpha</th>
                            <th class="bg-primary text-white">Total</th>
                            <th class="bg-secondary text-white">Persentase</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($report_data as $student):
                            $total = $student['hadir'] + $student['sakit'] + $student['izin'] + $student['alpha'];
                            $percentage = $total > 0 ? round(($student['hadir'] / $total) * 100, 1) : 0;
                            ?>
                            <tr>
                              <td><?= $student['nisn'] ?></td>
                              <td><?= $student['name'] ?></td>
                              <td class="text-center"><?= $student['hadir'] ?></td>
                              <td class="text-center"><?= $student['sakit'] ?></td>
                              <td class="text-center"><?= $student['izin'] ?></td>
                              <td class="text-center"><?= $student['alpha'] ?></td>
                              <td class="text-center"><strong><?= $total ?></strong></td>
                              <td class="text-center">
                                <span
                                  class="badge <?= $percentage >= 80 ? 'bg-success' : ($percentage >= 60 ? 'bg-warning' : 'bg-danger') ?>">
                                  <?= $percentage ?>%
                                </span>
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
          <?php elseif ($selected_class): ?>
            <div class="row">
              <div class="col-12">
                <div class="alert alert-warning">
                  <i class="fas fa-exclamation-triangle"></i> Tidak ada data absensi untuk periode yang dipilih.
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
    function exportToExcel() {
      const table = document.getElementById('reportTable');
      const html = table.outerHTML;
      const url = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(html);
      const link = document.createElement('a');
      link.href = url;
      link.download = 'laporan_absensi_<?= date('Y-m-d') ?>.xls';
      link.click();
    }
  </script>
</body>

</html>