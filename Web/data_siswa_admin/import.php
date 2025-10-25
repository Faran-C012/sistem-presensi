<?php
session_start();
require_once "../db/config.php";

if ($_SESSION['peran'] != '0') {
  session_destroy();
  header("location: ../auth");
  exit;
}

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
  $file = $_FILES['file'];

  // Validasi file
  if ($file['error'] !== UPLOAD_ERR_OK) {
    $message = 'Error uploading file. Error code: ' . $file['error'];
    $message_type = 'error';
  } else {
    // Validasi ekstensi file
    $allowed_extensions = ['xlsx', 'xls', 'csv'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($file_extension, $allowed_extensions)) {
      $message = 'Format file tidak didukung. Gunakan file Excel (.xlsx, .xls) atau CSV (.csv)';
      $message_type = 'error';
    } else {
      // Process file
      $result = processImportFile($file['tmp_name'], $file_extension, $conn);
      $message = $result['message'];
      $message_type = $result['success'] ? 'success' : 'error';
    }
  }
}

function processImportFile($file_path, $extension, $conn)
{
  require_once '../vendor/autoload.php'; // Untuk PhpSpreadsheet

  $success_count = 0;
  $error_count = 0;
  $errors = [];

  try {
    if ($extension == 'csv') {
      $data = readCSVFile($file_path);
    } else {
      $data = readExcelFile($file_path);
    }

    if (empty($data)) {
      return ['success' => false, 'message' => 'File kosong atau format tidak sesuai'];
    }

    // Validate headers
    $expected_headers = ['nisn', 'nama', 'kelas', 'email', 'telepon'];
    $headers = array_keys($data[0]);

    foreach ($expected_headers as $expected) {
      if (!in_array(strtolower($expected), array_map('strtolower', $headers))) {
        return ['success' => false, 'message' => "Header tidak lengkap. Pastikan ada kolom: " . implode(', ', $expected_headers)];
      }
    }

    // Process each row
    foreach ($data as $row_number => $row) {
      $row_number_display = $row_number + 2; // +2 karena header dan index mulai dari 0

      // Skip empty rows
      if (empty(trim($row['nisn'] ?? ''))) {
        continue;
      }

      // Validate required fields
      if (empty(trim($row['nisn']))) {
        $errors[] = "Baris $row_number_display: NISN tidak boleh kosong";
        $error_count++;
        continue;
      }

      if (empty(trim($row['nama']))) {
        $errors[] = "Baris $row_number_display: Nama tidak boleh kosong";
        $error_count++;
        continue;
      }

      if (empty(trim($row['kelas']))) {
        $errors[] = "Baris $row_number_display: Kelas tidak boleh kosong";
        $error_count++;
        continue;
      }

      // Get class_id from class name
      $class_name = trim($row['kelas']);
      $class_id = getClassId($class_name, $conn);

      if (!$class_id) {
        $errors[] = "Baris $row_number_display: Kelas '$class_name' tidak ditemukan dalam database";
        $error_count++;
        continue;
      }

      // Prepare data
      $nisn = trim($row['nisn']);
      $nama = trim($row['nama']);
      $email = !empty(trim($row['email'] ?? '')) ? trim($row['email']) : null;
      $telepon = !empty(trim($row['telepon'] ?? '')) ? trim($row['telepon']) : null;

      // Check if NISN already exists
      $existing_student = checkExistingStudent($nisn, $conn);

      if ($existing_student) {
        // Update existing student
        if (updateStudent($existing_student['id'], $nama, $class_id, $email, $telepon, $conn)) {
          $success_count++;
        } else {
          $errors[] = "Baris $row_number_display: Gagal update data siswa NISN: $nisn";
          $error_count++;
        }
      } else {
        // Insert new student
        if (insertStudent($nisn, $nama, $class_id, $email, $telepon, $conn)) {
          $success_count++;
        } else {
          $errors[] = "Baris $row_number_display: Gagal insert data siswa NISN: $nisn";
          $error_count++;
        }
      }
    }

    $message = "Import selesai. Berhasil: $success_count, Gagal: $error_count";
    if (!empty($errors)) {
      $message .= "<br><br>Detail Error:<br>" . implode("<br>", array_slice($errors, 0, 10));
      if (count($errors) > 10) {
        $message .= "<br>... dan " . (count($errors) - 10) . " error lainnya";
      }
    }

    return ['success' => $error_count == 0, 'message' => $message];

  } catch (Exception $e) {
    return ['success' => false, 'message' => 'Error processing file: ' . $e->getMessage()];
  }
}

function readCSVFile($file_path)
{
  $data = [];
  if (($handle = fopen($file_path, "r")) !== FALSE) {
    $headers = fgetcsv($handle, 1000, ",");

    // Normalize headers (remove BOM and trim)
    $headers = array_map(function ($header) {
      $header = trim($header);
      // Remove BOM if exists
      if (substr($header, 0, 3) == pack('CCC', 0xef, 0xbb, 0xbf)) {
        $header = substr($header, 3);
      }
      return strtolower($header);
    }, $headers);

    while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
      if (count($row) == count($headers)) {
        $data[] = array_combine($headers, $row);
      }
    }
    fclose($handle);
  }
  return $data;
}

function readExcelFile($file_path)
{
  $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_path);
  $worksheet = $spreadsheet->getActiveSheet();
  $data = [];

  $headers = [];
  foreach ($worksheet->getRowIterator() as $row_index => $row) {
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(FALSE);

    $row_data = [];
    foreach ($cellIterator as $cell_index => $cell) {
      $value = $cell->getCalculatedValue();

      if ($row_index == 1) {
        // Header row
        $headers[] = strtolower(trim($value));
      } else {
        // Data row
        $header_index = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($cell_index) - 1;
        if (isset($headers[$header_index])) {
          $row_data[$headers[$header_index]] = $value;
        }
      }
    }

    if ($row_index > 1 && !empty(array_filter($row_data))) {
      $data[] = $row_data;
    }
  }

  return $data;
}

function getClassId($class_name, $conn)
{
  $stmt = $conn->prepare("SELECT id FROM classes WHERE name = ?");
  $stmt->bind_param("s", $class_name);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    return $row['id'];
  }
  return null;
}

function checkExistingStudent($nisn, $conn)
{
  $stmt = $conn->prepare("SELECT id FROM students WHERE nisn = ?");
  $stmt->bind_param("s", $nisn);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    return $row;
  }
  return null;
}

function insertStudent($nisn, $nama, $class_id, $email, $telepon, $conn)
{
  $stmt = $conn->prepare("INSERT INTO students (nisn, name, class_id, email, phone) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("ssiss", $nisn, $nama, $class_id, $email, $telepon);
  return $stmt->execute();
}

function updateStudent($student_id, $nama, $class_id, $email, $telepon, $conn)
{
  $stmt = $conn->prepare("UPDATE students SET name = ?, class_id = ?, email = ?, phone = ? WHERE id = ?");
  $stmt->bind_param("sissi", $nama, $class_id, $email, $telepon, $student_id);
  return $stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Import Data Siswa</title>
  <?php include '../style.php'; ?>
  <style>
    .upload-area {
      border: 2px dashed #007bff;
      border-radius: 10px;
      padding: 40px;
      text-align: center;
      background-color: #f8f9fa;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .upload-area:hover {
      border-color: #0056b3;
      background-color: #e9ecef;
    }

    .upload-area.dragover {
      border-color: #28a745;
      background-color: #d4edda;
    }

    .file-info {
      margin-top: 15px;
      padding: 10px;
      background-color: #e9ecef;
      border-radius: 5px;
    }

    .template-download {
      display: inline-block;
      margin: 10px 0;
      padding: 8px 15px;
      background-color: #28a745;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      transition: background-color 0.3s;
    }

    .template-download:hover {
      background-color: #218838;
      color: white;
      text-decoration: none;
    }

    .instructions {
      background-color: #e7f3ff;
      border-left: 4px solid #007bff;
      padding: 15px;
      margin-bottom: 20px;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <?php
    $halaman = 'data_siswa_admin';
    include '../navbar.php';
    ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Import Data Siswa</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="../dashboard_admin/">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="../data_siswa_admin/">Data Siswa</a></li>
                <li class="breadcrumb-item active">Import Siswa</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-8">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Import Data dari File</h3>
                </div>
                <div class="card-body">
                  <?php if ($message): ?>
                    <div class="alert alert-<?= $message_type == 'success' ? 'success' : 'danger' ?>">
                      <?= $message ?>
                    </div>
                  <?php endif; ?>

                  <div class="instructions">
                    <h5><i class="fas fa-info-circle"></i> Petunjuk Import:</h5>
                    <ul class="mb-0">
                      <li>File harus dalam format <strong>Excel (.xlsx, .xls)</strong> atau <strong>CSV (.csv)</strong>
                      </li>
                      <li>Pastikan file memiliki header kolom: <code>nisn, nama, kelas, email, telepon</code></li>
                      <li>Data dengan NISN yang sudah ada akan diupdate</li>
                      <li>Kolom <strong>nisn, nama, kelas</strong> wajib diisi</li>
                      <li>Kolom <strong>email dan telepon</strong> opsional</li>
                    </ul>
                  </div>

                  <form action="" method="post" enctype="multipart/form-data" id="importForm">
                    <div class="form-group">
                      <label for="file">Pilih File</label>
                      <div class="upload-area" id="uploadArea">
                        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                        <h5>Klik untuk memilih file atau drag file ke sini</h5>
                        <p class="text-muted">Format yang didukung: .xlsx, .xls, .csv</p>
                        <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv" required
                          style="display: none;">
                        <div class="file-info" id="fileInfo" style="display: none;">
                          <i class="fas fa-file"></i>
                          <span id="fileName"></span>
                          <button type="button" class="btn btn-sm btn-outline-danger ml-2" onclick="clearFile()">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                        <i class="fas fa-upload"></i> Import Data
                      </button>
                      <a href="master_data.php?tab=siswa" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                      </a>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Template File</h3>
                </div>
                <div class="card-body text-center">
                  <i class="fas fa-file-excel fa-4x text-success mb-3"></i>
                  <p>Download template file Excel untuk memudahkan input data</p>

                  <a href="download_template.php" class="template-download">
                    <i class="fas fa-download"></i> Download Template Excel
                  </a>

                  <div class="mt-4">
                    <h6>Contoh Format Data:</h6>
                    <div class="table-responsive">
                      <table class="table table-bordered table-sm">
                        <thead class="bg-light">
                          <tr>
                            <th>nisn</th>
                            <th>nama</th>
                            <th>kelas</th>
                            <th>email</th>
                            <th>telepon</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1234567890</td>
                            <td>Andi Wijaya</td>
                            <td>Kelas 10A</td>
                            <td>andi@email.com</td>
                            <td>081234567890</td>
                          </tr>
                          <tr>
                            <td>1234567891</td>
                            <td>Budi Santoso</td>
                            <td>Kelas 10B</td>
                            <td>budi@email.com</td>
                            <td>081234567891</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card mt-3">
                <div class="card-header">
                  <h3 class="card-title">Daftar Kelas Tersedia</h3>
                </div>
                <div class="card-body">
                  <ul class="list-group">
                    <?php
                    $result = $conn->query("SELECT name FROM classes ORDER BY name");
                    while ($row = $result->fetch_assoc()):
                      ?>
                      <li class="list-group-item"><?= $row['name'] ?></li>
                    <?php endwhile; ?>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include '../footer.php'; ?>
  </div>
  <?php include '../scritp.php'; ?>

  <script>
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('file');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const submitBtn = document.getElementById('submitBtn');

    // Click on upload area to trigger file input
    uploadArea.addEventListener('click', () => {
      fileInput.click();
    });

    // Handle file selection
    fileInput.addEventListener('change', (e) => {
      if (e.target.files.length > 0) {
        const file = e.target.files[0];
        displayFileInfo(file);
      }
    });

    // Drag and drop functionality
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
      uploadArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
      e.preventDefault();
      e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
      uploadArea.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
      uploadArea.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
      uploadArea.classList.add('dragover');
    }

    function unhighlight() {
      uploadArea.classList.remove('dragover');
    }

    uploadArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
      const dt = e.dataTransfer;
      const files = dt.files;

      if (files.length > 0) {
        fileInput.files = files;
        displayFileInfo(files[0]);
      }
    }

    function displayFileInfo(file) {
      fileName.textContent = file.name;
      fileInfo.style.display = 'block';
      submitBtn.disabled = false;

      // Validate file type
      const allowedTypes = ['.xlsx', '.xls', '.csv'];
      const fileExtension = '.' + file.name.split('.').pop().toLowerCase();

      if (!allowedTypes.includes(fileExtension)) {
        alert('Format file tidak didukung. Gunakan file Excel (.xlsx, .xls) atau CSV (.csv)');
        clearFile();
      }
    }

    function clearFile() {
      fileInput.value = '';
      fileInfo.style.display = 'none';
      submitBtn.disabled = true;
    }

    // Form submission with confirmation
    document.getElementById('importForm').addEventListener('submit', (e) => {
      if (!fileInput.files.length) {
        e.preventDefault();
        alert('Pilih file terlebih dahulu');
        return;
      }

      if (!confirm('Apakah Anda yakin ingin mengimport data ini? Data dengan NISN yang sama akan diupdate.')) {
        e.preventDefault();
      }
    });
  </script>
</body>

</html>