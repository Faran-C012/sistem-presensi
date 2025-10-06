<?php
// register_api.php - Optional: Jika butuh PHP proxy
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $student_id = $_POST['student_id'] ?? '';
  $image = $_FILES['image'] ?? null;

  // Validasi input
  if (empty($student_id) || !$image) {
    http_response_code(400);
    echo json_encode(['error' => 'Student ID dan gambar wajib diisi']);
    exit;
  }

  // Validasi file image
  $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
  if (!in_array($image['type'], $allowed_types)) {
    http_response_code(400);
    echo json_encode(['error' => 'Format file tidak didukung. Gunakan JPG/PNG']);
    exit;
  }

  // Forward ke FastAPI
  $api_url = 'http://127.0.0.1:8000/api/face/register';

  $post_data = [
    'student_id' => $student_id,
    'image' => new CURLFile($image['tmp_name'], $image['type'], $image['name'])
  ];

  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, $api_url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json'
  ]);

  $response = curl_exec($ch);
  $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  http_response_code($http_code);
  echo $response;

} else {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
}
?>