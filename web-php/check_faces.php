<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Wajah Terdaftar</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
    }

    .face-list {
      background: #f5f5f5;
      padding: 20px;
      border-radius: 10px;
    }

    .face-item {
      background: white;
      padding: 15px;
      margin: 10px 0;
      border-radius: 5px;
      border-left: 4px solid #4f46e5;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>👥 Daftar Wajah Terdaftar</h1>
    <div id="faceList" class="face-list">
      Memuat data...
    </div>
  </div>

  <script>
    async function loadKnownFaces() {
      try {
        const response = await fetch('http://127.0.0.1:8000/api/face/known-faces');
        const data = await response.json();

        const faceList = document.getElementById('faceList');

        if (data.total_faces > 0) {
          let html = `<h3>Total: ${data.total_faces} wajah terdaftar</h3>`;
          data.known_faces.forEach(studentId => {
            html += `<div class="face-item">🎓 Student ID: ${studentId}</div>`;
          });
          faceList.innerHTML = html;
        } else {
          faceList.innerHTML = '<p>Belum ada wajah yang terdaftar</p>';
        }

      } catch (error) {
        document.getElementById('faceList').innerHTML =
          '<p style="color: red;">Error memuat data</p>';
      }
    }

    loadKnownFaces();
  </script>
</body>

</html>