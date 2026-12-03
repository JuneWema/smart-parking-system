<?php
include "db.php";
header('Content-Type: application/json');

$map = [
    'student' => ['students', 'student_id'],
    'staff' => ['staffs',   'staff_id'],
    'visitor' => ['visitors', 'visitor_id'],
];

$type = $_POST['type'] ?? '';
$id   = $_POST['id'] ?? '';

if (!isset($map[$type]) || $id === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Bad request']);
    exit;
}

[$table, $col] = $map[$type];
$stmt = $conn->prepare("DELETE FROM $table WHERE $col = ?");
$stmt->bind_param("s", $id);
$stmt->execute();

echo json_encode(['ok' => $stmt->affected_rows > 0]);
?>