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
                                        <button class="btn btn-primary btn-md" data-toggle="modal"
                                            data-target="#modal-tambah">
                                            <i class="fas fa-plus"></i> Tambah Data
                                        </button>
                                        <!-- Tombol Tambah End-->

                                        <!-- Tombol Import Start-->
                                        <a href="import.php" class="btn btn-success ml-2"><i class="fas fa-file-excel">
                                                Import Excel</i></a>
                                        <!-- Tombol Import End-->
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
                                                $query_mahasiswa = mysqli_query($conn, "SELECT 
                                                                                                            s.id, 
                                                                                                            s.nisn, 
                                                                                                            s.name, 
                                                                                                            c.name AS class_name, 
                                                                                                            s.email,
                                                                                                            s.class_id, 
                                                                                                            s.phone,
                                                                                                            f.encoding AS face_encoding
                                                                                                        FROM students s
                                                                                                        LEFT JOIN classes c ON s.class_id = c.id
                                                                                                        LEFT JOIN face_encodings f ON s.id = f.student_id
                                                                                                    ") or die(mysqli_error($conn));
                                                $rv = mysqli_num_rows($query_mahasiswa);
                                                $no_urut = 1;

                                                if ($rv > 0) {
                                                    while ($row = mysqli_fetch_array($query_mahasiswa)) {
                                                        ?>
                                                        <tr>
                                                            <td><?= $no_urut++; ?></td>
                                                            <td><?= $row['nisn']; ?></td>
                                                            <td><?= $row['name']; ?></td>
                                                            <td><?= $row['phone']; ?></td>
                                                            <td><?= $row['email']; ?></td>
                                                            <td><?= $row['class_name']; ?></td>
                                                            <td class="text-center">
                                                                <?= $row['face_encoding']
                                                                    ? '<i class="fas fa-check-circle text-success" style="font-size: 1.5em;"></i>'
                                                                    : '<i class="fas fa-times-circle text-danger" style="font-size: 1.5em;"></i>'; ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <button type="button" class="btn btn-primary btn-detail"
                                                                    data-id="<?= $row['id']; ?>" data-nisn="<?= $row['nisn']; ?>"
                                                                    data-nama="<?= $row['name']; ?>"
                                                                    data-phone="<?= $row['phone']; ?>"
                                                                    data-email="<?= $row['email']; ?>"
                                                                    data-class_id="<?= $row['class_id']; ?>">
                                                                    <i class="fa fa-eye"></i>
                                                                </button>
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
        <div class="modal fade" id="modal-tambah" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="proses.php" method="POST">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-plus"></i> Tambah Data Siswa
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" name="aksi" value="tambah">
                            <div class="form-group">
                                <label>NISN</label>
                                <input type="text" class="form-control" id="tambah-nisn" name="nisn" required>
                            </div>

                            <div class="form-group">
                                <label>Nama Siswa</label>
                                <input type="text" class="form-control" id="tambah-name" name="name" required>
                            </div>

                            <div class="form-group">
                                <label>No. HP</label>
                                <input type="text" class="form-control" id="tambah-phone" name="phone" maxlength="12"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" id="tambah-email" name="email" required>
                            </div>

                            <div class="form-group">
                                <label>Kelas</label>
                                <select class="form-control" id="tambah-class" name="class_id" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php
                                    $kelas_query = mysqli_query($conn, "SELECT id, name FROM classes") or die(mysqli_error($conn));
                                    while ($kelas = mysqli_fetch_array($kelas_query)) {
                                        echo "<option value='" . $kelas['id'] . "'>" . $kelas['name'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fas fa-times"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- modal edit -->
        <div class="modal fade" id="modal-edit" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="proses.php" method="POST">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-edit"></i> Edit Data Siswa
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="aksi" value="edit">
                            <input type="hidden" id="edit-id" name="id">
                            <div class="form-group">
                                <label>NISN</label>
                                <input type="text" class="form-control" id="edit-nisn" name="nisn" required>
                            </div>
                            <div class="form-group">
                                <label>Nama Siswa</label>
                                <input type="text" class="form-control" id="edit-name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label>No. HP</label>
                                <input type="text" class="form-control" id="edit-phone" name="phone" maxlength="12"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" id="edit-email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label>Kelas</label>
                                <select class="form-control" id="edit-class" name="class_id" required>
                                    <?php
                                    $kelas_query = mysqli_query($conn, "SELECT id, name FROM classes") or die(mysqli_error($conn));
                                    while ($kelas = mysqli_fetch_array($kelas_query)) {
                                        echo "<option value='" . $kelas['id'] . "'>" . $kelas['name'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fas fa-times"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php include '../scritp.php'; ?>

        <script>
            $(document).on('click', '.open-modal-button', function () {
                const id = $(this).data('id');
                const nisn = $(this).data('nisn');
                const nama = $(this).data('nama');
                const phone = $(this).data('phone');
                const email = $(this).data('email');
                const kelas = $(this).data('class_id');

                // Isi field modal edit
                $('#edit-id').val(id);
                $('#edit-nisn').val(nisn);
                $('#edit-name').val(nama);
                $('#edit-phone').val(phone);
                $('#edit-email').val(email);
                $('#edit-class').val(kelas);
            });
        </script>
        <script>
            $(document).ready(function () {
                let activeCell = null; // untuk melacak kolom yang sedang dibuka

                // Saat tombol "Detail" diklik
                $(document).on('click', '.btn-detail', function (e) {
                    e.stopPropagation(); // cegah event klik dari bubble ke document

                    const btn = $(this);
                    const td = btn.closest('td');
                    const id = btn.data('id');
                    const nisn = btn.data('nisn');
                    const nama = btn.data('nama');
                    const phone = btn.data('phone');
                    const email = btn.data('email');
                    const class_id = btn.data('class_id');

                    // Simpan referensi kolom yang aktif
                    activeCell = td;

                    // Ganti tombol "Detail" jadi tiga tombol aksi
                    td.html(`
            <a href="face_register.php?id=${id}" class="btn btn-success">
                <i class="fas fa-camera"></i> Register Foto
            </a>
            <button type="button" class="btn btn-warning open-modal-button"
                data-toggle="modal" data-target="#modal-edit"
                data-id="${id}" data-nisn="${nisn}" data-nama="${nama}"
                data-phone="${phone}" data-email="${email}"
                data-class_id="${class_id}">
                <i class="fas fa-edit"></i> Edit
            </button>
            <a href="proses.php?aksi=hapus&id=${id}" class="btn btn-danger"
                onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                <i class="fas fa-trash"></i> Hapus
            </a>
        `);
                });

                // Saat klik di luar kolom aksi, kembalikan ke tombol Detail
                $(document).on('click', function (e) {
                    if (activeCell && !$(e.target).closest('.aksi-cell').length) {
                        const td = activeCell;
                        const id = td.find('[data-id]').data('id');
                        const nisn = td.find('[data-nisn]').data('nisn');
                        const nama = td.find('[data-nama]').data('nama');
                        const phone = td.find('[data-phone]').data('phone');
                        const email = td.find('[data-email]').data('email');
                        const class_id = td.find('[data-class_id]').data('class_id');

                        // Balik ke tombol Detail
                        td.html(`
                <button type="button"
                    class="btn btn-primary btn-detail"
                    data-id="${id || ''}"
                    data-nisn="${nisn || ''}"
                    data-nama="${nama || ''}"
                    data-phone="${phone || ''}"
                    data-email="${email || ''}"
                    data-class_id="${class_id || ''}">
                    <i class="fa fa-eye"></i>
                </button>
            `);

                        activeCell = null;
                    }
                });
            });
        </script>
    </body>

    </html>
<?php } ?>