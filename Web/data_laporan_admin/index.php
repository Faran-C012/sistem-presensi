<?php
session_start();
require_once "../db/config.php";
$halaman = 'data_laporan_admin';

if ($_SESSION['peran'] != '0') {
    session_destroy();
    header("location: ../auth");
    exit;
}

// Ambil parameter filter
$selected_class = $_GET['class_id'] ?? '';
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$export = $_GET['export'] ?? '';

// Ambil semua kelas untuk filter
$classes = [];
$result = $conn->query("SELECT id, name FROM classes ORDER BY name");
if ($result) {
    $classes = $result->fetch_all(MYSQLI_ASSOC);
}

// Ambil data laporan
$report_data = [];
$summary = [
    'total_students' => 0,
    'total_hadir' => 0,
    'total_sakit' => 0,
    'total_izin' => 0,
    'total_alpha' => 0
];

if ($selected_class || $start_date || $end_date) {
    $query = "
        SELECT 
            c.name as class_name,
            s.nisn,
            s.name as student_name,
            COUNT(CASE WHEN a.status = 'hadir' THEN 1 END) as hadir,
            COUNT(CASE WHEN a.status = 'sakit' THEN 1 END) as sakit,
            COUNT(CASE WHEN a.status = 'izin' THEN 1 END) as izin,
            COUNT(CASE WHEN a.status = 'alpha' THEN 1 END) as alpha
        FROM students s
        JOIN classes c ON s.class_id = c.id
        LEFT JOIN attendance_status a ON s.id = a.student_id AND a.date BETWEEN ? AND ?
        WHERE 1=1
    ";

    $params = [];
    $types = "ss";

    if ($selected_class) {
        $query .= " AND s.class_id = ?";
        $params[] = $selected_class;
        $types .= "i";
    }

    $query .= " GROUP BY s.id, s.nisn, s.name, c.name ORDER BY c.name, s.name";

    $stmt = $conn->prepare($query);
    if ($stmt) {
        if ($params) {
            $stmt->bind_param($types, $start_date, $end_date, ...$params);
        } else {
            $stmt->bind_param($types, $start_date, $end_date);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $report_data = $result->fetch_all(MYSQLI_ASSOC);

        // Hitung summary
        $summary['total_students'] = count($report_data);
        foreach ($report_data as $student) {
            $summary['total_hadir'] += $student['hadir'];
            $summary['total_sakit'] += $student['sakit'];
            $summary['total_izin'] += $student['izin'];
            $summary['total_alpha'] += $student['alpha'];
        }
    }
}

// Export to Excel
if ($export === 'excel' && !empty($report_data)) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="laporan_absensi_admin_' . date('Y-m-d') . '.xls"');

    echo "<table border='1'>";
    echo "<tr><th colspan='8' style='background-color: #007bff; color: white;'>LAPORAN ABSENSI ADMIN</th></tr>";
    echo "<tr><th colspan='8'>Periode: " . date('d/m/Y', strtotime($start_date)) . " - " . date('d/m/Y', strtotime($end_date)) . "</th></tr>";
    echo "<tr>
        <th>Kelas</th>
        <th>NISN</th>
        <th>Nama Siswa</th>
        <th>Hadir</th>
        <th>Sakit</th>
        <th>Izin</th>
        <th>Alpha</th>
        <th>Persentase</th>
    </tr>";

    foreach ($report_data as $student) {
        $total = $student['hadir'] + $student['sakit'] + $student['izin'] + $student['alpha'];
        $percentage = $total > 0 ? round(($student['hadir'] / $total) * 100, 1) : 0;

        echo "<tr>
            <td>{$student['class_name']}</td>
            <td>{$student['nisn']}</td>
            <td>{$student['student_name']}</td>
            <td>{$student['hadir']}</td>
            <td>{$student['sakit']}</td>
            <td>{$student['izin']}</td>
            <td>{$student['alpha']}</td>
            <td>{$percentage}%</td>
        </tr>";
    }

    echo "</table>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Laporan Absensi</title>
    <?php include '../style.php'; ?>
    <style>
        .summary-card {
            border-left: 4px solid;
        }

        .summary-hadir {
            border-color: #28a745;
        }

        .summary-sakit {
            border-color: #17a2b8;
        }

        .summary-izin {
            border-color: #ffc107;
        }

        .summary-alpha {
            border-color: #dc3545;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php
        include '../navbar.php';
        ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Laporan Absensi</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                <li class="breadcrumb-item active">Laporan Absensi</li>
                            </ol>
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
                                        <div class="form-group mr-3 mb-2">
                                            <select class="form-control" name="class_id">
                                                <option value="">-- Semua Kelas --</option>
                                                <?php foreach ($classes as $class): ?>
                                                    <option value="<?= $class['id'] ?>" <?= $selected_class == $class['id'] ? 'selected' : '' ?>>
                                                        <?= $class['name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group mr-3 mb-2">
                                            <input type="date" class="form-control" name="start_date"
                                                value="<?= $start_date ?>" required>
                                        </div>
                                        <div class="form-group mr-3 mb-2">
                                            <input type="date" class="form-control" name="end_date"
                                                value="<?= $end_date ?>" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary mb-2">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                        <?php if (!empty($report_data)): ?>
                                            <a href="?<?= http_build_query(array_merge($_GET, ['export' => 'excel'])) ?>"
                                                class="btn btn-success ml-2 mb-2">
                                                <i class="fas fa-file-excel"></i> Export Excel
                                            </a>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Cards -->
                    <?php if (!empty($report_data)): ?>
                        <div class="row">
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-success summary-card summary-hadir">
                                    <div class="inner">
                                        <h3><?= $summary['total_hadir'] ?></h3>
                                        <p>Total Hadir</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-info summary-card summary-sakit">
                                    <div class="inner">
                                        <h3><?= $summary['total_sakit'] ?></h3>
                                        <p>Total Sakit</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-procedures"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-warning summary-card summary-izin">
                                    <div class="inner">
                                        <h3><?= $summary['total_izin'] ?></h3>
                                        <p>Total Izin</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-danger summary-card summary-alpha">
                                    <div class="inner">
                                        <h3><?= $summary['total_alpha'] ?></h3>
                                        <p>Total Alpha</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-user-times"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($report_data)): ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            Data Laporan Absensi
                                            <br><small>Periode: <?= date('d/m/Y', strtotime($start_date)) ?> -
                                                <?= date('d/m/Y', strtotime($end_date)) ?></small>
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Kelas</th>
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
                                                    <?php
                                                    $current_class = '';
                                                    foreach ($report_data as $student):
                                                        $total = $student['hadir'] + $student['sakit'] + $student['izin'] + $student['alpha'];
                                                        $percentage = $total > 0 ? round(($student['hadir'] / $total) * 100, 1) : 0;

                                                        // Tampilkan row kelas jika berubah
                                                        if ($current_class != $student['class_name']) {
                                                            $current_class = $student['class_name'];
                                                            echo "<tr class='table-active'><td colspan='9'><strong>Kelas: $current_class</strong></td></tr>";
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?= $student['class_name'] ?></td>
                                                            <td><?= $student['nisn'] ?></td>
                                                            <td><?= $student['student_name'] ?></td>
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
                    <?php elseif ($selected_class || $start_date || $end_date): ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Tidak ada data absensi untuk periode yang
                                    dipilih.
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
</body>

</html>