<?php

require "visitorSettingsDb.php";
require "visitorSettingsAuth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: visitorSettings.php");
    exit;
}

$fullName      = trim($_POST["fullName"] ?? "");
$email         = trim($_POST["email"] ?? "");
$phone         = trim($_POST["telephone"] ?? "");
$vehicleNumber = strtoupper(trim($_POST["regNumber"] ?? ""));
$vehicleColor  = trim($_POST["color"] ?? "");
$vehicleType   = $_POST["vehicleType"] ?? "";

$allowedTypes = ["saloon", "suv", "van", "pick-up", "other"];

if ($fullName === "") {
    redirectWithMessage("profile", false, "Please enter your full name.");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithMessage("profile", false, "Please enter a valid email address.");
}
if ($phone !== "" && !preg_match('/^\+?[0-9 ]{9,15}$/', $phone)) {
    redirectWithMessage("profile", false, "Please enter a valid phone number.");
}
if (!in_array($vehicleType, $allowedTypes)) {
    redirectWithMessage("profile", false, "Please choose a valid vehicle type.");
}

$check = $conn->prepare(
    "SELECT " . KEY_COLUMN . " FROM visitors WHERE email = ? AND " . KEY_COLUMN . " <> ?"
);
$check->bind_param("ss", $email, $visitorId);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    redirectWithMessage("profile", false, "That email is already used by another account.");
}
$check->close();

$stmt = $conn->prepare(
    "UPDATE visitors
     SET full_name = ?, email = ?, phone = ?,
        reg_number = ?, color = ?, car_type = ?
     WHERE " . KEY_COLUMN . " = ?"
);
$stmt->bind_param("sssssss",
    $fullName, $email, $phone,
    $vehicleNumber, $vehicleColor, $vehicleType,
    $visitorId
);
$stmt->execute();
$stmt->close();

redirectWithMessage("profile", true, "Your details have been saved.");
?>