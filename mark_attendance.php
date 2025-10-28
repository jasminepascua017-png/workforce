<?php
header('Content-Type: application/json');
include 'db_connect.php';

// ✅ Basahin ang data mula sa POST (x-www-form-urlencoded)
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$status = isset($_POST['status']) ? $conn->real_escape_string($_POST['status']) : '';
$date = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');

// ✅ Validation
if (empty($user_id) || empty($status)) {
  echo json_encode(["success" => false, "message" => "Missing fields"]);
  exit;
}

// ✅ Optional flags
$onLeave = $status === 'On Leave' ? 1 : 0;
$absent = $status === 'Absent' ? 1 : 0;

// ✅ Check kung may record na sa date na 'yan
$chk = $conn->prepare("SELECT id FROM attendance WHERE user_id=? AND date=?");
$chk->bind_param("is", $user_id, $date);
$chk->execute();
$res = $chk->get_result();

if ($res->num_rows > 0) {
  echo json_encode(["success" => false, "message" => "Already marked for this date"]);
  exit;
}

// ✅ Insert new record
$stmt = $conn->prepare("INSERT INTO attendance (user_id, date, status, approved, on_leave, absent) VALUES (?, ?, ?, 0, ?, ?)");
$stmt->bind_param("issii", $user_id, $date, $status, $onLeave, $absent);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Attendance marked"]);
} else {
  echo json_encode(["success" => false, "message" => "DB error: " . $conn->error]);
}
?>