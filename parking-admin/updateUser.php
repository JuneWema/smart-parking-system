<?php
include "db.php";
header('Content-Type: application/json');

$map = [
    'student' => ['students', 'student_id'],
    'staff'   => ['staffs',   'staff_id'],
    'visitor' => ['visitors', 'visitor_id'],
];

$type = $_POST['type'] ?? '';
$id   = $_POST['id'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$reg   = trim($_POST['reg_number'] ?? '');
$car   = trim($_POST['car_type'] ?? '');

if (!isset($map[$type]) || $id === '' || $phone === '' || $reg === '' || $car === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Missing fields']);
    exit;
}

[$table, $col] = $map[$type];
$stmt = $conn->prepare("UPDATE $table SET phone = ?, reg_number = ?, car_type = ? WHERE $col = ?");
$stmt->bind_param("ssss", $phone, $reg, $car, $id);
$stmt->execute();

echo json_encode(['ok' => $stmt->errno === 0]);
?>