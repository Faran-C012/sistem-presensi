<?php
session_start();
require_once "../db/config.php";

$halaman = 'data_kelas_admin';

// cek role
if ($_SESSION['peran'] != '0') {
    session_destroy();
    header("location: ../auth");
    exit;
} else {
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin | Data Kelas</title>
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
                                <h1 class="m-0">Data Kelas</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                    <li class="breadcrumb-item active">Data Kelas</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /.container-fluid -->
                </div>
                <!-- /.content-header -->

                <!-- Main content -->
                <div class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="card card-primary">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-users"></i> Data Kelas
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <!-- Tombol Tambah -->
                                        <button class="btn btn-primary btn-md" data-toggle="modal"
                                            data-target="#modal-tambah">
                                            <i class="fas fa-plus"></i> Tambah Data
                                        </button>
                                        <p></p>

                                        <!-- Tabel Data -->
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kelas</th>
                                                    <th>Wali Kelas</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = mysqli_query($conn, "SELECT classes.*, teachers.name AS teacher_name FROM classes JOIN teachers ON classes.teacher_id = teachers.id") or die(mysqli_error($conn));
                                                $rv = mysqli_num_rows($query);
                                                $no_urut = 1;

                                                if ($rv > 0) {
                                                    while ($row = mysqli_fetch_assoc($query)) {
                                                        ?>
                                                        <tr>
                                                            <td><?= $no_urut++; ?></td>
                                                            <td><?= htmlspecialchars($row['name']); ?></td>
                                                            <td><?= $row['teacher_name']; ?></td>
                                                            <td>
                                                                <button class="btn btn-sm btn-warning btn-edit-dosen"
                                                                    data-toggle="modal" data-target="#editModal"
                                                                    data-id="<?= $row['id']; ?>" data-name="<?= $row['name']; ?>"
                                                                    data-teacher_name="<?= $row['teacher_name']; ?>">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </button>
                                                                <a href="?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                                                                    onclick="return confirm('Yakin ingin menghapus angkatan <?= $row['name']; ?>?')">
                                                                    <i class="fas fa-trash"></i> Hapus
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3'>Data tidak ditemukan</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        <!-- /.table -->
                                    </div>
                                    <!-- /.card-body -->

                                </div>
                                <!-- /.card -->
                            </div>
                            <!-- /.col-12 -->

                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.container-fluid -->
                </div>
                <!-- /.content -->

            </div>
            <!-- /.content-wrapper -->

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark"></aside>

            <!-- Footer -->
            <?php include '../footer.php' ?>
        </div>
        <!-- /.wrapper -->

        <!-- Modal Tambah -->
        <div class="modal fade" id="modal-tambah">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h4 class="modal-title"><i class="fas fa-plus"></i> Tambah Data Kelas</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <form action="" method="post">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="tahun">Kelas</label>
                                    <input type="text" class="form-control" id="tahun" name="tahun" maxlength="4" required>
                                </div>
                                <div class="form-group">
                                    <label for="teacher_id">Wali Kelas</label>
                                    <select name="teacher_id" id="teacher_id" class="form-control" required>
                                        <option value="">Pilih Wali Kelas</option>
                                        <?php
                                        $query_guru = mysqli_query($conn, "SELECT * FROM teachers") or die(mysqli_error($conn));
                                        while ($row_guru = mysqli_fetch_array($query_guru)) {
                                            echo '<option value="' . $row_guru['id'] . '">' . $row_guru['name'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer justify-content-between">
                                <button type="submit" name="simpan" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </form>

                        <?php
                        // Tambah data
                        if (isset($_POST['simpan'])) {
                            $tahun = $_POST['tahun'];
                            $teacher_id = $_POST['teacher_id'];
                            $stmt = $conn->prepare("INSERT INTO classes (name, teacher_id) VALUES (?, ?)");
                            $stmt->bind_param("si", $tahun, $teacher_id);
                            if ($stmt->execute()) {
                                echo '<script>alert("Data angkatan berhasil dibuat"); window.location = "index.php";</script>';
                            } else {
                                echo '<script>alert("Gagal menambahkan data");</script>';
                            }
                            $stmt->close();
                        }

                        // Hapus data
                        if (isset($_GET['hapus'])) {
                            $id = intval($_GET['hapus']);
                            $stmt = $conn->prepare("DELETE FROM classes WHERE id = ?");
                            $stmt->bind_param("i", $id);
                            if ($stmt->execute()) {
                                echo "<script>alert('Data berhasil dihapus');window.location='index.php';</script>";
                            } else {
                                echo "<script>alert('Gagal menghapus data');</script>";
                            }
                            $stmt->close();
                        }
                        ?>
                    </div>
                    <!-- /.modal-body -->

                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- Modal Edit -->
        <div class="modal fade" id="editModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="proses_dosen.php" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Data Guru</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="aksi" value="edit">
                            <input type="hidden" name="id" id="edit-id">
                            <div class="form-group">
                                <label for="edit-name">Kelas</label>
                                <input class="form-control mb-2" id="edit-name" name="name" disabled>
                            </div>
                            <div class="form-group">
                                <select name="teacher_id" id="teacher_id" class="form-control" required>
                                    <option value="">Pilih Wali Kelas</option>
                                    <?php
                                    $query_guru = mysqli_query($conn, "SELECT * FROM teachers") or die(mysqli_error($conn));
                                    while ($row_guru = mysqli_fetch_array($query_guru)) {
                                        echo '<option value="' . $row_guru['id'] . '">' . $row_guru['name'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i
                                    class="fas fa-times"></i>
                                Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php include '../scritp.php'; ?> <!-- typo fixed: script.php? -->
        <script>
            $(document).ready(function () {
                // Handler untuk modal edit dosen
                $(document).on("click", ".btn-edit-dosen", function () {
                    var id = $(this).data("id");
                    var name = $(this).data("name");

                    $("#edit-id").val(id);
                    $("#edit-name").val(name);
                });
            });
        </script>
    </body>

    </html>

<?php } // end else ?>