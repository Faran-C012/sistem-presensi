<?php
session_start();
require_once "../db/config.php";

$halaman = 'laporan_absensi';
if ($_SESSION['peran'] != '0') {
    session_destroy();
    header("location: ../auth");
    exit;
} else {
?>
<!DOCTYPE html>
<html lang="en" class="dark mode">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Absensi | MTs Muhammadiyah Pekuncen</title>
    <?php include '../style.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- Navbar -->
        <?php include '../navbar.php'; ?>
        <!-- /.navbar -->

        <!-- Content Wrapper -->
        <div class="content-wrapper">

            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Laporan Absensi Siswa</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item active">Laporan Absensi</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <!-- Card Laporan -->
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title"><i class="fas fa-chart-bar"></i> Laporan Data Absensi</h3>
                                </div>
                                <div class="card-body">

                                    <!-- Filter Laporan -->
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Status Absensi</label>
                                                <select class="form-control" id="filterStatus">
                                                    <option value="">Semua Status</option>
                                                    <option value="hadir">Hadir</option>
                                                    <option value="izin">Izin</option>
                                                    <option value="sakit">Sakit</option>
                                                    <option value="alpha">Alpha</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Kelas</label>
                                                <select class="form-control" id="filterKelas">
                                                    <option value="">Semua Kelas</option>
                                                    <option value="7A">7A</option>
                                                    <option value="7B">7B</option>
                                                    <option value="8A">8A</option>
                                                    <option value="8B">8B</option>
                                                    <option value="9A">9A</option>
                                                    <option value="9B">9B</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Semester</label>
                                                <select type="" class="form-control" id="filterTglMulai">
                                                    <option value="">Semua Semester</option>
                                                    <option value="Semester 1">Semester 1</option>
                                                    <option value="Semester 2">Semester 2</option>
                                                    <option value="Semester 3">Semester 3</option>
                                                    <option value="Semester 4">Semester 4</option>
                                                    <option value="Semester 5">Semester 5</option>
                                                    <option value="Semester 6">Semester 6</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tombol Aksi -->
                                    <div class="row mb-3">
                                        <div class="col-12">
                                            <button class="btn btn-info" onclick="filterLaporan()">
                                                <i class="fas fa-filter"></i> Filter Laporan
                                            </button>
                                            <button class="btn btn-success ml-2" onclick="exportToExcel()">
                                                <i class="fas fa-file-excel"></i> Export Excel
                                            </button>
                                            <button class="btn btn-danger ml-2" onclick="cetakLaporan()">
                                                <i class="fas fa-print"></i> Cetak Laporan
                                            </button>
                                            <button class="btn btn-secondary ml-2" onclick="resetFilter()">
                                                <i class="fas fa-refresh"></i> Reset Filter
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Tabel Laporan -->
                                    <table id="tabelLaporan" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIS</th>
                                                <th>Nama Siswa</th>
                                                <th>Kelas</th>
                                                <th>Status</th>
                                                <th>Keterangan</th>
                                                <th>Tanggal</th>
                                                <th>Jam</th>
                                                <th>Petugas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <!-- Main Footer -->
        <?php include '../footer.php' ?>

    </div>

    <?php include '../scritp.php'; ?>

    <script>
        // Inisialisasi DataTables
        $(document).ready(function() {
            $('#tabelLaporan').DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
                "ordering": true,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#tabelLaporan_wrapper .col-md-6:eq(0)');
        });

        // Fungsi filter laporan
        function filterLaporan() {
            var status = $('#filterStatus').val();
            var kelas = $('#filterKelas').val();
            var tglMulai = $('#filterTglMulai').val();
            var tglSelesai = $('#filterTglSelesai').val();

            alert('Fitur filter akan diimplementasikan dengan AJAX');
        }

        // Fungsi export ke Excel
        function exportToExcel() {
            alert('Fitur export Excel akan diimplementasikan');
        }

        // Fungsi cetak laporan
        function cetakLaporan() {
            window.print();
        }

        // Fungsi reset filter
        function resetFilter() {
            $('#filterStatus').val('');
            $('#filterKelas').val('');
            $('#filterTglMulai').val('');
            $('#filterTglSelesai').val('');
            $('#tabelLaporan').DataTable().search('').draw();
        }
    </script>

</body>

</html>
<?php } ?>