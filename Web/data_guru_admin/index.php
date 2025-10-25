<?php
include "../db/config.php";
$halaman = 'data_guru_admin';
session_start();
if ($_SESSION['peran'] != '0') {
  session_destroy();
  header("location:../auth");
}
$query_dosen = mysqli_query($conn, "SELECT * FROM teachers ORDER BY id ASC");

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Data Guru</title>
  <?php
  include "../style.php";
  ?>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <!-- Navbar -->
    <?php include '../navbar.php' ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Data Guru</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                <li class="breadcrumb-item active">Data Guru</li>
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
                  <h3 class="card-title"><i class="fas fa-chalkboard-teacher"></i> Data Guru</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                  <?php if (isset($_GET['error']) && $_GET['error'] == 'nip_nik_sudah_ada') { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      <strong>Gagal!</strong> nip-NIK sudah terdaftar, silakan gunakan nip-NIK lain.
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                  <?php } ?>

                  <!-- buton tambah dosen start -->
                  <button class="btn btn-primary btn-md" data-toggle="modal" data-target="#addModal">
                    <i class="fas fa-plus"></i> Tambah Data
                  </button>
                  <!-- buton tambah dosen end -->
                  <p></p>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Gelar</th>
                        <th>No. Handphone</th>
                        <th>Email</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      while ($row = mysqli_fetch_assoc($query_dosen)) { ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td><?= $row['nip']; ?></td>
                          <td><?= $row['name']; ?></td>
                          <td><?= $row['gelar']; ?></td>
                          <td><?= $row['no_hp']; ?></td>
                          <td><?= $row['email']; ?></td>
                          <td>
                            <button class="btn btn-sm btn-warning btn-edit-dosen" data-toggle="modal"
                              data-target="#editModal" data-id="<?= $row['id']; ?>" data-nip="<?= $row['nip']; ?>"
                              data-name="<?= $row['name']; ?>" data-gelar="<?= $row['gelar']; ?>"
                              data-nohp="<?= $row['no_hp']; ?>" data-email="<?= $row['email']; ?>">
                              <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger btn-delete-dosen" data-toggle="modal"
                              data-target="#deleteModal" data-id="<?= $row['id']; ?>" data-name="<?= $row['name']; ?>">
                              <i class="fas fa-trash"></i> Hapus
                            </button>
                          </td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
                <!-- /.card-body -->
              </div>
            </div>
          </div>
        </div>
        <!-- /.container-fluid -->
      </div>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Main Footer -->
    <?php include '../footer.php' ?>
  </div>

  <!-- Modal Tambah -->
  <div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <form action="proses_dosen.php" method="post">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Data Guru</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="aksi" value="tambah">
            <input type="hidden" name="id">
            <div class="form-group">
              <label for="nip_nik">NIP</label>
              <input class="form-control mb-2" name="nip" placeholder="NIP" required>
            </div>
            <div class="form-group">
              <label for="name">Nama Guru</label>
              <input class="form-control mb-2" name="name" placeholder="Nama Guru" required>
            </div>
            <div class="form-group">
              <label for="gelar">Gelar</label>
              <input class="form-control mb-2" name="gelar" placeholder="Gelar" required>
            </div>
            <div class="form-group">
              <label for="no_hp">Nomor Handphone</label>
              <input class="form-control mb-2" name="no_hp" maxlength="12" placeholder="Nomor handphone" required>
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input class="form-control mb-2" name="email" placeholder="Email" required>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
              Batal
            </button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
          </div>
        </form>
      </div>
    </div>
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
            <input type="hidden" name="nip" id="edit-nip">
            <div class="form-group">
              <label for="edit-nip-display">nip</label>
              <input class="form-control mb-2" id="edit-nip-display" disabled>
            </div>
            <div class="form-group">
              <label for="edit-name">Nama Guru</label>
              <input class="form-control mb-2" name="name" id="edit-name">
            </div>
            <div class="form-group">
              <label for="edit-gelar">Gelar</label>
              <input class="form-control mb-2" name="gelar" id="edit-gelar" maxlength="12">
            </div>
            <div class="form-group">
              <label for="edit-nohp">No. Handphone</label>
              <input class="form-control mb-2" name="no_hp" id="edit-nohp" maxlength="15">
            </div>
            <div class="form-group">
              <label for="edit-email">Email</label>
              <input class="form-control mb-2" name="email" id="edit-email">
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
              Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Hapus -->
  <div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="proses_dosen.php" method="post">
          <div class="modal-header">
            <h5 class="modal-title"><i class="fas fa-trash"></i> Hapus Data Guru</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id" id="delete-id">
            <p>Apakah yakin ingin menghapus <b id="delete-name"></b>?</p>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
              Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php include "../scritp.php"; ?>
  <script>
    $(document).ready(function () {
      // Handler untuk modal edit dosen
      $(document).on("click", ".btn-edit-dosen", function () {
        var id = $(this).data("id");
        var nip = $(this).data("nip");
        var name = $(this).data("name");
        var gelar = $(this).data("gelar");
        var nohp = $(this).data("nohp");
        var email = $(this).data("email");

        $("#edit-id").val(id);
        $("#edit-nip").val(nip);
        $("#edit-nip-display").val(nip);
        $("#edit-name").val(name);
        $("#edit-gelar").val(gelar);
        $("#edit-nohp").val(nohp);
        $("#edit-email").val(email);
      });

      // Handler untuk modal delete dosen
      $(document).on("click", ".btn-delete-dosen", function () {
        var id = $(this).data("id");
        var name = $(this).data("name");

        $("#delete-id").val(id);
        $("#delete-name").text(name);
      });
    });
  </script>
</body>

</html>