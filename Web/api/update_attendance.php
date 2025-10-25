<?php
session_start();
header('Content-Type: application/json');
require_once "../db/config.php";

if ($_SESSION['peran'] != '1') {
  echo json_encode(['success' => false, 'message' => 'Unauthorized']);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $student_id = $_POST['student_id'] ?? null;
  $status = $_POST['status'] ?? null;
  $date = date('Y-m-d');
  $user_id = $_SESSION['user_id'] ?? null;

  if (!$student_id || !$status) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
  }

  try {
    // Check if student exists and teacher has access
    $stmt = $conn->prepare("
            SELECT s.id 
            FROM students s 
            JOIN classes c ON s.class_id = c.id 
            WHERE s.id = ? AND c.teacher_id = ?
        ");
    $stmt->bind_param("ii", $student_id, $_SESSION['teacher_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
      echo json_encode(['success' => false, 'message' => 'Siswa tidak ditemukan']);
      exit;
    }

    // Insert or update attendance status
    $stmt = $conn->prepare("
            INSERT INTO attendance_status (student_id, date, status, created_by) 
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE status = ?, updated_at = CURRENT_TIMESTAMP
        ");
    $stmt->bind_param("issss", $student_id, $date, $status, $user_id, $status);

    if ($stmt->execute()) {
      echo json_encode(['success' => true, 'message' => 'Status berhasil diperbarui']);
    } else {
      echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status']);
    }
  } catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
  }
} else {
  echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
}
?>