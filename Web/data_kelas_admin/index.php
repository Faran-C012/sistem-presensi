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
                                <button class="btn btn-info btn-md" data-toggle="modal" data-target="#modal-tambah">
                                    <i class="fas fa-plus"></i> Tambah Data
                                </button>

                                <!-- tombol pdf -->
                                <a href="pdf.php" class="btn btn-primary ml-2"><i class="fas fa-file-pdf"></i> PDF</a>
                                <p></p>

                                <!-- Tabel Data -->
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kelas</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = mysqli_query($conn, "SELECT * FROM tb_angkatan") or die(mysqli_error($conn));
                                        $rv = mysqli_num_rows($query);
                                        $no_urut = 1;

                                        if ($rv > 0) {
                                            while ($row = mysqli_fetch_assoc($query)) {
                                        ?>
                                                <tr>
                                                    <td><?= $no_urut++; ?></td>
                                                    <td><?= htmlspecialchars($row['tahun']); ?></td>
                                                    <td>
                                                        <a href="?hapus=<?= $row['id']; ?>"
                                                           class="btn btn-danger btn-sm"
                                                           onclick="return confirm('Yakin ingin menghapus angkatan <?= $row['tahun']; ?>?')">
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
                            <input type="text" class="form-control" id="tahun" name="tahun" maxlength="4" placeholder="Contoh: 2024" required>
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
                    $stmt = $conn->prepare("INSERT INTO tb_angkatan (tahun) VALUES (?)");
                    $stmt->bind_param("s", $tahun);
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
                    $stmt = $conn->prepare("DELETE FROM tb_angkatan WHERE id = ?");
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
<!-- /.modal -->

<?php include '../scritp.php'; ?> <!-- typo fixed: script.php? -->
</body>
</html>

<?php } // end else ?>
