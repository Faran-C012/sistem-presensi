<!DOCTYPE html>
<html>
<head>
    <title>Face Recognition Presensi</title>
</head>
<body>
    <div id="camera-container">
        <video id="video" width="640" height="480" autoplay></video>
        <canvas id="canvas" width="640" height="480" style="display:none;"></canvas>
        <br>
        <button id="capture-btn">Ambil Foto</button>
        <button id="start-camera">Mulai Kamera</button>
    </div>
    
    <div id="result"></div>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const captureBtn = document.getElementById('capture-btn');
        const startCameraBtn = document.getElementById('start-camera');
        const resultDiv = document.getElementById('result');
        let stream = null;

        // Start camera
        startCameraBtn.addEventListener('click', async () => {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { 
                        width: 640, 
                        height: 480,
                        facingMode: 'user' // Front camera
                    } 
                });
                video.srcObject = stream;
                captureBtn.disabled = false;
            } catch (err) {
                console.error("Error accessing camera:", err);
                alert("Tidak dapat mengakses kamera");
            }
        });

        // Capture image
        captureBtn.addEventListener('click', () => {
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, 640, 480);
            
            // Convert to blob and send to API
            canvas.toBlob(async (blob) => {
                await sendToAPI(blob);
            }, 'image/jpeg', 0.8);
        });

        // Send to FastAPI
        async function sendToAPI(imageBlob) {
            const sesiKode = 'SESI123'; // Ganti dengan kode sesi yang sesuai
            
            const formData = new FormData();
            formData.append('image', imageBlob, 'capture.jpg');
            formData.append('sesi_kode', sesiKode);

            try {
                resultDiv.innerHTML = '<p>Mengenali wajah...</p>';
                
                const response = await fetch('http://localhost:8000/api/face/recognize', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                displayResult(data);
                
            } catch (error) {
                console.error('Error:', error);
                resultDiv.innerHTML = '<p style="color: red;">Error menghubungi server</p>';
            }
        }

        function displayResult(data) {
            if (data.status === 'success') {
                let html = `<h3>Hasil Presensi:</h3>`;
                html += `<p>Wajah terdeteksi: ${data.faces_detected}</p>`;
                
                data.recognitions.forEach((recognition, index) => {
                    if (recognition.student_id) {
                        html += `
                            <div style="border: 2px solid green; padding: 10px; margin: 10px;">
                                <h4>✅ Berhasil dikenali</h4>
                                <p>Student ID: ${recognition.student_id}</p>
                                <p>Confidence: ${(recognition.confidence * 100).toFixed(2)}%</p>
                                <p>Status: ${recognition.presensi_result.status}</p>
                                <p>Waktu: ${recognition.presensi_result.waktu_absen}</p>
                            </div>
                        `;
                    } else {
                        html += `
                            <div style="border: 2px solid red; padding: 10px; margin: 10px;">
                                <h4>❌ Wajah tidak dikenali</h4>
                                <p>Confidence: ${(recognition.confidence * 100).toFixed(2)}%</p>
                            </div>
                        `;
                    }
                });
                
                resultDiv.innerHTML = html;
            } else {
                resultDiv.innerHTML = `<p style="color: red;">Error: ${data.message}</p>`;
            }
        }

        // Clean up
        window.addEventListener('beforeunload', () => {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
        });
    </script>
</body>
</html>