<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "../db/config.php";

$halaman = 'data_siswa_admin';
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
        <title>Admin | Data Siswa</title>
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
                                <h1 class="m-0">Data Siswa</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                    <li class="breadcrumb-item active">Data Siswa</li>
                                </ol>
                            </div>
                        </div>
                    </div><!-- /.container-fluid -->
                </div>
                <!-- /.content-header -->

                <!-- Main content -->
                <div class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">

                                <div class="card card-primary">
                                    <div class="card-header">
                                        <h3 class="card-title"><i class="fas fa-users"></i> Data Siswa</h3>
                                    </div>
                                    <div class="card-body">

                                        <!-- Tombol Tambah Start-->
                                        <button class="btn btn-info btn-md" data-toggle="modal" data-target="#modal-tambah">
                                            <i class="fas fa-plus"></i> Tambah Data
                                        </button>
                                        <!-- Tombol Tambah End-->

                                        <!-- Tombol Import Start-->
                                        <button class="btn btn-success ml-2" type="button" data-toggle="modal" data-target="#modal-import"><i class="fas fa-file-excel"></i> Import Data</button>
                                        <!-- Tombol Import End-->

                                        <!-- Tombol Reset Start-->
                                        <button type="button" class="btn btn-danger ml-2" data-toggle="modal" data-target="#modal-reset">
                                            <i class="fas fa-undo"> Reset</i>
                                        </button>
                                        <!-- Tombol Reset End-->

                                        <!-- tombol export srart -->
                                        <a href="pdf.php" class="btn btn-primary ml-2"><i class="fas fa-file-pdf"> Export PDF</i></a>
                                        <!-- tombol export end -->

                                        <!-- tombol Excel srart -->
                                        <a href="excel.php" class="btn btn-primary ml-2"><i class="fas fa-file-excel"> Export Exel</i></a>
                                        <!-- tombol Excel end -->

                                        <p></p>
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>NISN</th>
                                                    <th>Nama Siswa</th>
                                                    <th>No HP</th>
                                                    <th>Email</th>
                                                    <th>Kelas</th>
                                                    <th>Foto</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query_mahasiswa = mysqli_query($conn, "SELECT * FROM tb_mahasiswa") or die(mysqli_error($conn));
                                                $rv = mysqli_num_rows($query_mahasiswa);
                                                $no_urut = 1;

                                                if ($rv > 0) {
                                                    while ($row = mysqli_fetch_array($query_mahasiswa)) {
                                                ?>
                                                        <tr>
                                                            <td><?= $no_urut++; ?></td>
                                                            <td><?= $row['nim']; ?></td>
                                                            <td><?= $row['nama_mahasiswa']; ?></td>
                                                            <td><?= $row['no_hp']; ?></td>
                                                            <td><?= $row['email']; ?></td>
                                                            <td><?= $row['angkatan']; ?></td>
                                                            <td>foto</td>

                                                            <td>
                                                                <button type="button" class="btn btn-success open-modal-button"
                                                                    data-toggle="modal" data-target="#modal-edit"
                                                                    data-nim="<?= $row['nim']; ?>"
                                                                    data-nama="<?= $row['nama_mahasiswa']; ?>"
                                                                    data-no_hp="<?= $row['no_hp']; ?>"
                                                                    data-email="<?= $row['email']; ?>"
                                                                    data-angkatan="<?= $row['angkatan']; ?>">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </button>

                                                                <a href="hapus.php?nim=<?= $row['nim']; ?>" class="btn btn-danger"
                                                                    onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='7'>Tidak ditemukan</td></tr>";
                                                }
                                                ?>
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

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark"></aside>
            <!-- /.control-sidebar -->

            <!-- Main Footer -->
            <?php include '../footer.php' ?>

        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modal-tambah">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="tambah.php" method="POST">
                        <div class="modal-header bg-info">
                            <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Data Siswa</h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>NISN</label>
                                <input type="text" class="form-control" id="nim" name="nim" required>
                            </div>
                            <div class="form-group">
                                <label>Nama Siswa</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="form-group">
                                <label>No. HP</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" maxlength="12" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label>Kelas</label>
                                <select class="form-control" id="filterKelas">
                                    <option value="7A">7A</option>
                                    <option value="7B">7B</option>
                                    <option value="8A">8A</option>
                                    <option value="8B">8B</option>
                                    <option value="9A">9A</option>
                                    <option value="9B">9B</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>




        <!-- Modal Reset -->
        <div class="modal fade" id="modal-reset">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <form action="reset.php" method="POST">
                        <div class="modal-header bg-danger">
                            <h5 class="modal-title"><i class="fas fa-undo"></i> Reset Data Siswa</h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" maxlength="100" class="form-control" placeholder="Masukkan password">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="reset" class="btn btn-danger btn-sm btn-block">
                                <i class="fas fa-car"></i> RESET DATA
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- modal edit start -->
        <div class="modal fade" id="modal-edit">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="edit.php" method="POST">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Data Siswa</h5>
                        </div>
                        <div class="modal-body">
                            <div class="card-body">
                                <div class="form-group">
                                    <label>NISN</label>
                                    <input type="text" class="form-control" id="nim" name="nim" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Nama Siswa</label>
                                    <input type="text" class="form-control" id="nama" name="nama" required>
                                </div>
                                <div class="form-group">
                                    <label>No. HP</label>
                                    <input type="text" class="form-control" id="no_hp" name="no_hp" maxlength="12" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label>Kelas</label>
                                    <select class="form-control" id="filterKelas">
                                        <option value="7A">7A</option>
                                        <option value="7B">7B</option>
                                        <option value="8A">8A</option>
                                        <option value="8B">8B</option>
                                        <option value="9A">9A</option>
                                        <option value="9B">9B</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        </div>

        <!-- modal import start -->
        <div class="modal fade" id="modal-import">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <form action="import.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title"><i class="fas fa-file-import"></i> Import Data Siswa</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Ambil File Excel (.xlsx / .xls)</label>
                                <input type="file" name="file_import" class="form-control" accept=".xlsx, .xls" required>
                            </div>
                            <a href="download_file_import.php" class="btn btn-info mt-2">
                                <i class="fas fa-download"></i> Download Template
                            </a>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="import_mahasiswa" class="btn btn-primary btn-block">
                                <i class="fas fa-upload"></i> Import File
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- modal import end-->

        <!-- modal export start -->

        <!-- modal export end -->

        <?php include '../scritp.php'; ?>

        <script>
            $(document).on("click", ".open-modal-button", function() {
                var nim = $(this).data('nim');
                var nama = $(this).data('nama');
                var no_hp = $(this).data('no_hp');
                var email = $(this).data('email');
                var angkatan = $(this).data('angkatan');

                $('#nim').val(nim);
                $('#nama').val(nama);
                $('#no_hp').val(no_hp);
                $('#email').val(email);
                $('#angkatan').val(angkatan);
            });
        </script>


    </body>

    </html>
<?php } ?>