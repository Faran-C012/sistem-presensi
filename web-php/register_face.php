<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Wajah - Sistem Presensi</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      padding: 20px;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .header {
      background: #4f46e5;
      color: white;
      padding: 30px;
      text-align: center;
    }

    .header h1 {
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .content {
      padding: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #374151;
    }

    input[type="number"] {
      width: 100%;
      padding: 12px 15px;
      border: 2px solid #e5e7eb;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.3s;
    }

    input[type="number"]:focus {
      outline: none;
      border-color: #4f46e5;
    }

    .camera-section {
      margin: 30px 0;
    }

    .video-container {
      position: relative;
      width: 100%;
      max-width: 640px;
      margin: 0 auto;
      border-radius: 10px;
      overflow: hidden;
      background: #000;
    }

    #video {
      width: 100%;
      height: auto;
      display: block;
    }

    #canvas {
      display: none;
    }

    .controls {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
    }

    .btn-primary {
      background: #4f46e5;
      color: white;
    }

    .btn-primary:hover {
      background: #4338ca;
    }

    .btn-secondary {
      background: #6b7280;
      color: white;
    }

    .btn-secondary:hover {
      background: #4b5563;
    }

    .btn-success {
      background: #10b981;
      color: white;
    }

    .btn-success:hover {
      background: #059669;
    }

    .btn:disabled {
      background: #9ca3af;
      cursor: not-allowed;
    }

    .result {
      margin-top: 20px;
      padding: 15px;
      border-radius: 8px;
      text-align: center;
      font-weight: 600;
    }

    .success {
      background: #d1fae5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }

    .error {
      background: #fee2e2;
      color: #991b1b;
      border: 1px solid #fecaca;
    }

    .loading {
      display: none;
      text-align: center;
      margin: 20px 0;
    }

    .spinner {
      border: 4px solid #f3f3f3;
      border-top: 4px solid #4f46e5;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 1s linear infinite;
      margin: 0 auto;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    .instructions {
      background: #f3f4f6;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    .instructions ol {
      margin-left: 20px;
      line-height: 1.6;
    }

    .instructions li {
      margin-bottom: 8px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <h1>📷 Registrasi Wajah</h1>
      <p>Sistem Presensi Face Recognition</p>
    </div>

    <div class="content">
      <div class="instructions">
        <h3>📝 Petunjuk Registrasi:</h3>
        <ol>
          <li>Masukkan Student ID Anda</li>
          <li>Klik "Mulai Kamera" dan izinkan akses kamera</li>
          <li>Pastikan wajah terlihat jelas di frame kamera</li>
          <li>Klik "Ambil Foto" ketika sudah siap</li>
          <li>Klik "Register Wajah" untuk menyimpan</li>
        </ol>
      </div>

      <form id="registerForm">
        <div class="form-group">
          <label for="student_id">🎓 Student ID:</label>
          <input type="number" id="student_id" name="student_id" required placeholder="Masukkan ID siswa Anda">
        </div>

        <div class="camera-section">
          <h3>📸 Kamera</h3>
          <div class="video-container">
            <video id="video" autoplay playsinline></video>
            <canvas id="canvas"></canvas>
          </div>

          <div class="controls">
            <button type="button" id="startCamera" class="btn btn-primary">
              📷 Mulai Kamera
            </button>
            <button type="button" id="captureBtn" class="btn btn-secondary" disabled>
              📸 Ambil Foto
            </button>
            <button type="button" id="retakeBtn" class="btn btn-secondary" disabled>
              🔄 Ulangi Foto
            </button>
          </div>
        </div>

        <div class="loading" id="loading">
          <div class="spinner"></div>
          <p>Memproses registrasi wajah...</p>
        </div>

        <div id="result"></div>

        <div class="controls">
          <button type="submit" id="registerBtn" class="btn btn-success" disabled>
            💾 Register Wajah
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Elements
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const startCameraBtn = document.getElementById('startCamera');
    const captureBtn = document.getElementById('captureBtn');
    const retakeBtn = document.getElementById('retakeBtn');
    const registerBtn = document.getElementById('registerBtn');
    const registerForm = document.getElementById('registerForm');
    const loading = document.getElementById('loading');
    const resultDiv = document.getElementById('result');

    let stream = null;
    let capturedImageBlob = null;

    // Start Camera
    startCameraBtn.addEventListener('click', async () => {
      try {
        stream = await navigator.mediaDevices.getUserMedia({
          video: {
            width: 640,
            height: 480,
            facingMode: 'user'
          }
        });

        video.srcObject = stream;
        captureBtn.disabled = false;
        startCameraBtn.disabled = true;
        showResult('Kamera berhasil diaktifkan', 'success');

      } catch (err) {
        console.error("Error accessing camera:", err);
        showResult('Error: Tidak dapat mengakses kamera', 'error');
      }
    });

    // Capture Image
    captureBtn.addEventListener('click', () => {
      const context = canvas.getContext('2d');
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;

      context.drawImage(video, 0, 0, canvas.width, canvas.height);

      // Convert to blob
      canvas.toBlob((blob) => {
        capturedImageBlob = blob;
        registerBtn.disabled = false;
        retakeBtn.disabled = false;
        captureBtn.disabled = true;

        showResult('Foto berhasil diambil! Klik "Register Wajah" untuk menyimpan.', 'success');
      }, 'image/jpeg', 0.8);
    });

    // Retake Photo
    retakeBtn.addEventListener('click', () => {
      capturedImageBlob = null;
      registerBtn.disabled = true;
      retakeBtn.disabled = true;
      captureBtn.disabled = false;
      clearResult();
    });

    // Submit Form
    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const studentId = document.getElementById('student_id').value;

      if (!studentId) {
        showResult('Error: Student ID harus diisi', 'error');
        return;
      }

      if (!capturedImageBlob) {
        showResult('Error: Silakan ambil foto terlebih dahulu', 'error');
        return;
      }

      await registerFace(studentId, capturedImageBlob);
    });

    // Register Face to FastAPI
    async function registerFace(studentId, imageBlob) {
      loading.style.display = 'block';
      registerBtn.disabled = true;

      const formData = new FormData();
      formData.append('student_id', studentId);
      formData.append('image', imageBlob, `face_${studentId}.jpg`);

      try {
        console.log('🔄 Mengirim permintaan registrasi...');

        const response = await fetch('http://127.0.0.1:8000/api/face/register', {
          method: 'POST',
          body: formData
        });

        console.log('📨 Status response:', response.status);

        const data = await response.json();
        console.log('📊 Response data:', data);

        if (response.ok) {
          showResult(`✅ ${data.message} - Student ID: ${data.student_id}`, 'success');

          // Reset form
          registerForm.reset();
          capturedImageBlob = null;
          registerBtn.disabled = true;
          retakeBtn.disabled = true;
          captureBtn.disabled = false;

        } else {
          showResult(`❌ Error: ${data.detail || data.message}`, 'error');
          registerBtn.disabled = false;
        }

      } catch (error) {
        console.error('💥 Fetch error:', error);
        showResult('❌ Error: Gagal menghubungi server', 'error');
        registerBtn.disabled = false;
      } finally {
        loading.style.display = 'none';
      }
    }

    // Utility Functions
    function showResult(message, type) {
      resultDiv.innerHTML = `<div class="result ${type}">${message}</div>`;
    }

    function clearResult() {
      resultDiv.innerHTML = '';
    }

    // Clean up when leaving page
    window.addEventListener('beforeunload', () => {
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
      }
    });
  </script>
</body>

</html>