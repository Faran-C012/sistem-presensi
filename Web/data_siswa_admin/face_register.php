<?php
session_start();
require_once "../db/config.php";

$halaman = 'data_siswa_admin';
if ($_SESSION['peran'] != '0') {
    session_destroy();
    header("location: ../auth");
    exit;
}

// Ambil data siswa berdasarkan ID
$id = $_GET['id'] ?? 0;
$query_siswa = mysqli_query($conn, "SELECT * FROM students WHERE id = '$id'");
$siswa = mysqli_fetch_assoc($query_siswa);

if (!$siswa) {
    die("Siswa tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="en" class="dark mode">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Face Registration</title>
    <?php include '../style.php'; ?>
    <style>
        .preview-container {
            width: 400px;
            height: 400px;
            margin: 0 auto;
            border: 2px solid #28a745;
            border-radius: 8px;
            overflow: hidden;
            display: none;
        }

        #preview,
        #upload-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            /* Tambahkan ini untuk fokus ke atas tengah */
        }

        /* Untuk memastikan preview upload juga memiliki style yang sama */
        .preview-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
        }

        .camera-container {
            position: relative;
            width: 400px;
            height: 400px;
            margin: 0 auto;
            border: 2px solid #007bff;
            border-radius: 8px;
            overflow: hidden;
        }

        #video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-container {
            width: 400px;
            height: 400px;
            margin: 0 auto;
            border: 2px solid #28a745;
            border-radius: 8px;
            overflow: hidden;
            display: none;
        }

        #preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .upload-area {
            border: 2px dashed #007bff;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px auto;
            max-width: 400px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .upload-area:hover {
            background-color: #f8f9fa;
            border-color: #0056b3;
        }

        .upload-area i {
            font-size: 3em;
            color: #007bff;
            margin-bottom: 10px;
        }

        #file-input {
            display: none;
        }

        .tab-content {
            margin-top: 20px;
        }

        .nav-tabs {
            justify-content: center;
        }
    </style>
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
                            <h1 class="m-0">Registrasi Wajah Siswa</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Admin</a></li>
                                <li class="breadcrumb-item"><a href="index.php">Data Siswa</a></li>
                                <li class="breadcrumb-item active">Registrasi Wajah</li>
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
                        <div class="col-md-8 mx-auto">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-camera"></i> Registrasi Wajah - <?= $siswa['name'] ?>
                                    </h3>
                                </div>
                                <div class="card-body text-center">

                                    <!-- Informasi Siswa -->
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <p><strong>NISN:</strong> <?= $siswa['nisn'] ?></p>
                                            <p><strong>Nama:</strong> <?= $siswa['name'] ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Email:</strong> <?= $siswa['email'] ?></p>
                                            <p><strong>No HP:</strong> <?= $siswa['phone'] ?></p>
                                        </div>
                                    </div>

                                    <!-- Tabs untuk pilihan metode -->
                                    <ul class="nav nav-tabs" id="methodTabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="camera-tab" data-toggle="tab" href="#camera"
                                                role="tab">
                                                <i class="fas fa-camera"></i> Gunakan Kamera
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="upload-tab" data-toggle="tab" href="#upload"
                                                role="tab">
                                                <i class="fas fa-upload"></i> Upload Foto
                                            </a>
                                        </li>
                                    </ul>

                                    <div class="tab-content" id="methodTabsContent">
                                        <!-- Tab Kamera -->
                                        <div class="tab-pane fade show active" id="camera" role="tabpanel">
                                            <!-- Kamera Preview -->
                                            <div class="camera-container">
                                                <video id="video" autoplay playsinline></video>
                                            </div>

                                            <!-- Tombol Capture -->
                                            <button id="capture-btn" class="btn btn-primary btn-lg mt-3">
                                                <i class="fas fa-camera"></i> Ambil Foto
                                            </button>

                                            <!-- Canvas untuk Capture -->
                                            <canvas id="canvas" style="display: none;"></canvas>
                                        </div>

                                        <!-- Tab Upload -->
                                        <div class="tab-pane fade" id="upload" role="tabpanel">
                                            <div class="upload-area" id="upload-area">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <h5>Klik untuk memilih foto</h5>
                                                <p class="text-muted">Format: JPG, PNG (Maks. 5MB)</p>
                                                <input type="file" id="file-input" accept="image/*">
                                            </div>

                                            <!-- Preview Upload -->
                                            <div class="preview-container" id="upload-preview-container">
                                                <img id="upload-preview" class="preview-img" src=""
                                                    alt="Preview Upload">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Preview dan Result (untuk kedua metode) -->
                                    <div id="result" class="mt-3" style="display: none;">
                                        <h5>Preview Foto:</h5>
                                        <div class="preview-container">
                                            <img id="preview" class="preview-img" src="" alt="Preview">
                                        </div>
                                        <div class="mt-3">
                                            <button id="register-btn" class="btn btn-success">
                                                <i class="fas fa-save"></i> Simpan ke Database
                                            </button>
                                            <button id="retake-btn" class="btn btn-warning">
                                                <i class="fas fa-redo"></i> Ambil Ulang
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Status Message -->
                                    <div id="message" class="mt-3"></div>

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
        $(document).ready(function () {
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const context = canvas.getContext('2d');
            const captureBtn = document.getElementById('capture-btn');
            const registerBtn = document.getElementById('register-btn');
            const retakeBtn = document.getElementById('retake-btn');
            const resultDiv = document.getElementById('result');
            const previewImg = document.getElementById('preview');
            const messageDiv = document.getElementById('message');
            const fileInput = document.getElementById('file-input');
            const uploadArea = document.getElementById('upload-area');
            const uploadPreview = document.getElementById('upload-preview');
            const uploadPreviewContainer = document.getElementById('upload-preview-container');

            let stream = null;
            let capturedImage = null;
            let currentMethod = 'camera';

            // Start camera
            async function startCamera() {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            width: 400,
                            height: 400,
                            aspectRatio: 1,
                            facingMode: 'user'
                        }
                    });
                    video.srcObject = stream;
                } catch (err) {
                    console.error("Error accessing camera: ", err);
                    showMessage('Tidak dapat mengakses kamera. Pastikan Anda memberikan izin akses kamera.', 'danger');
                }
            }

            // Stop camera
            function stopCamera() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    stream = null;
                }
            }

            // Capture image from camera
            captureBtn.addEventListener('click', function () {
                canvas.width = 400;
                canvas.height = 400;
                context.drawImage(video, 0, 0, 400, 400);

                capturedImage = canvas.toDataURL('image/jpeg');
                previewImg.src = capturedImage;

                resultDiv.style.display = 'block';
                captureBtn.disabled = true;

                stopCamera();
            });

            // Handle file upload
            uploadArea.addEventListener('click', function () {
                fileInput.click();
            });

            fileInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    // Validasi file
                    if (file.size > 5 * 1024 * 1024) {
                        showMessage('File terlalu besar. Maksimal 5MB.', 'danger');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (event) {
                        capturedImage = event.target.result;
                        uploadPreview.src = capturedImage;
                        uploadPreviewContainer.style.display = 'block';

                        // Tampilkan tombol aksi
                        resultDiv.style.display = 'block';
                        previewImg.src = capturedImage;
                        currentMethod = 'upload';
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Retake photo
            retakeBtn.addEventListener('click', function () {
                resultDiv.style.display = 'none';
                capturedImage = null;

                if (currentMethod === 'camera') {
                    captureBtn.disabled = false;
                    startCamera();
                } else {
                    uploadPreviewContainer.style.display = 'none';
                    fileInput.value = '';
                    currentMethod = 'camera';
                    // Switch back to camera tab
                    $('#camera-tab').tab('show');
                }
            });

            // Register face to API
            registerBtn.addEventListener('click', function () {
                if (!capturedImage) {
                    showMessage('Tidak ada foto yang diambil.', 'danger');
                    return;
                }

                registerBtn.disabled = true;
                registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

                // Convert base64 to blob
                fetch(capturedImage)
                    .then(res => res.blob())
                    .then(blob => {
                        const formData = new FormData();
                        formData.append('image', blob, 'face.jpg');
                        formData.append('student_id', '<?= $siswa['id'] ?>');
                        formData.append('name', '<?= $siswa['name'] ?>');

                        return fetch('http://localhost:5000/api/register_face', {
                            method: 'POST',
                            body: formData
                        });
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.message) {
                            showMessage(data.message, 'success');

                            // Update database dengan encoding
                            updateFaceEncoding();
                        } else if (data.error) {
                            throw new Error(data.error);
                        } else {
                            throw new Error('Response tidak valid dari server');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showMessage('Terjadi kesalahan: ' + error.message, 'danger');
                        registerBtn.disabled = false;
                        registerBtn.innerHTML = '<i class="fas fa-save"></i> Simpan ke Database';
                    });
            });

            // Update face encoding in database
            function updateFaceEncoding() {
                $.ajax({
                    url: 'proses_face.php',
                    type: 'POST',
                    data: {
                        aksi: 'update_face_status',
                        student_id: '<?= $siswa['id'] ?>'
                    },
                    success: function (response) {
                        try {
                            const result = JSON.parse(response);
                            if (result.success) {
                                showMessage('Registrasi wajah berhasil!', 'success');
                                setTimeout(() => {
                                    window.location.href = 'index.php';
                                }, 2000);
                            } else {
                                showMessage('Gagal memperbarui status wajah: ' + result.message, 'warning');
                            }
                        } catch (e) {
                            showMessage('Berhasil meregistrasi wajah!', 'success');
                            setTimeout(() => {
                                window.location.href = 'index.php';
                            }, 2000);
                        }
                    },
                    error: function () {
                        showMessage('Registrasi wajah berhasil! Mengarahkan...', 'success');
                        setTimeout(() => {
                            window.location.href = 'index.php';
                        }, 2000);
                    }
                });
            }

            // Show message
            function showMessage(message, type) {
                messageDiv.innerHTML = `
                    <div class="alert alert-${type} alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        ${message}
                    </div>
                `;
            }

            // Handle tab changes
            $('#methodTabs a').on('shown.bs.tab', function (e) {
                const target = $(e.target).attr('href');

                if (target === '#camera') {
                    currentMethod = 'camera';
                    stopCamera();
                    startCamera();
                } else if (target === '#upload') {
                    currentMethod = 'upload';
                    stopCamera();
                }
            });

            // Initialize camera
            startCamera();
        });
    </script>
</body>

</html>