<?php
include "../db/config.php";
$halaman = 'data_guru_admin';
session_start();
if ($_SESSION['peran'] != '0') {
  session_destroy();
  header("location:../auth");
}
$query_dosen = mysqli_query($conn, "SELECT * FROM tb_dosen ORDER BY nidn DESC");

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
                  <?php if (isset($_GET['error']) && $_GET['error'] == 'nidn_nik_sudah_ada') { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      <strong>Gagal!</strong> NIDN-NIK sudah terdaftar, silakan gunakan NIDN-NIK lain.
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                  <?php } ?>

                  <!-- buton tambah dosen start -->
                  <button class="btn btn-info btn-md" data-toggle="modal" data-target="#addModal">
                    <i class="fas fa-plus"></i> Tambah Data
                  </button>
                  <!-- buton tambah dosen end -->

                  <!-- button pdf start -->
                  <a href="pdf.php" class="btn btn-primary ml-2"><i class="fas fa-file-pdf"></i> PDF</a>
                  <!-- button pdf end -->

                  <!-- tombol Excel srart -->
                  <a href="excel.php" class="btn btn-success ml-2"><i class="fas fa-file-excel"></i> Export Excel</a>
                  <!-- tombol Excel end -->

                  <p></p>
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>NIDN</th>
                        <th>Nama Guru</th>
                        <th>Gelar</th>
                        <th>No Handphone</th>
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
                          <td><?= $row['nidn']; ?></td>
                          <td><?= $row['nama_dosen']; ?></td>
                          <td><?= $row['gelar']; ?></td>
                          <td><?= $row['no_hp']; ?></td>
                          <td><?= $row['email']; ?></td>
                          <td>
                            <button class="btn btn-sm btn-warning btn-edit-dosen" data-toggle="modal" data-target="#editModal"
                              data-nidn="<?= $row['nidn']; ?>" data-nama="<?= $row['nama_dosen']; ?>"
                              data-gelar="<?= $row['gelar']; ?>" data-nohp="<?= $row['no_hp']; ?>"
                              data-email="<?= $row['email']; ?>">
                              <i class="fas fa-edit"></i> Edit
                            </button>

                            <button class="btn btn-sm btn-danger btn-delete-dosen" data-toggle="modal"
                              data-target="#deleteModal" data-nidn="<?= $row['nidn']; ?>"
                              data-nama="<?= $row['nama_dosen']; ?>">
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
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form action="proses_dosen.php" method="post">
          <div class="modal-header">
            <h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Data Guru</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="aksi" value="tambah">
            <div class="form-group">
              <label for="nidn_nik">NIDN</label>
              <input class="form-control mb-2" name="nidn" placeholder="NIDN" required>
            </div>
            <div class="form-group">
              <label for="nama_dosen">Nama Guru</label>
              <input class="form-control mb-2" name="nama_dosen" placeholder="Nama Guru" required>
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
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i> Batal</button>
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
            <input type="hidden" name="nidn_nik" id="edit-nidn">
            <div class="form-group">
              <label for="edit-nidn-display">NIDN</label>
              <input class="form-control mb-2" id="edit-nidn-display" disabled>
            </div>
            <div class="form-group">
              <label for="edit-nama">Nama Guru</label>
              <input class="form-control mb-2" name="nama_dosen" id="edit-nama">
            </div>
            <div class="form-group">
              <label for="edit-gelar">Gelar</label>
              <input class="form-control mb-2" name="gelar" id="edit-gelar">
            </div>
            <div class="form-group">
              <label for="edit-nohp">No. Handphone</label>
              <input class="form-control mb-2" name="no_hp" id="edit-nohp">
            </div>
            <div class="form-group">
              <label for="edit-email">Email</label>
              <input class="form-control mb-2" name="email" id="edit-email">
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i> Batal</button>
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
            <input type="hidden" name="nidn" id="delete-nidn">
            <p>Apakah yakin ingin menghapus <b id="delete-nama"></b>?</p>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i> Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php include "../scritp.php"; ?>
  <script>
    $(document).ready(function() {
      // Handler untuk modal edit dosen
      $(document).on("click", ".btn-edit-dosen", function() {
        var nidn = $(this).data("nidn");
        var nama = $(this).data("nama");
        var gelar = $(this).data("gelar");
        var nohp = $(this).data("nohp");
        var email = $(this).data("email");

        $("#edit-nidn").val(nidn);
        $("#edit-nidn-display").val(nidn);
        $("#edit-nama").val(nama);
        $("#edit-gelar").val(gelar);
        $("#edit-nohp").val(nohp);
        $("#edit-email").val(email);
      });

      // Handler untuk modal delete dosen
      $(document).on("click", ".btn-delete-dosen", function() {
        var nidn = $(this).data("nidn");
        var nama = $(this).data("nama");

        $("#delete-nidn").val(nidn);
        $("#delete-nama").text(nama);
      });
    });
  </script>
</body>

</html>