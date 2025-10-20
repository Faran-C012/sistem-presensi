<?php
date_default_timezone_set('Asia/Jakarta');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['image'])) {
  exit("Gambar tidak diterima.");
}

// Decode base64 image
$img = $data['image'];
$img = str_replace('data:image/jpeg;base64,', '', $img);
$img = str_replace(' ', '+', $img);
$imageData = base64_decode($img);

// Simpan ke folder uploads/selfie/
$folder = '../uploads/selfie/';
if (!file_exists($folder)) {
  mkdir($folder, 0777, true);
}

$filename = $folder . 'selfie_' . date('Ymd_His') . '.jpg';
file_put_contents($filename, $imageData);

echo "✅ Foto berhasil disimpan: " . basename($filename);
?>
