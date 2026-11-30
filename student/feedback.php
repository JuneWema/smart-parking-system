/* This is the php code for the student feedback form that allows the data / information
   posted to be stored in MySQL database. It also performs checks not fully relying on the 
   client side. 
*/
<?php
require "settingsDb.php";
require "settingsAuth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: studentFeedback.php");
    exit;
}

function feedbackRedirect($success, $text) {
    $_SESSION["feedback_flash"] = ["success" => $success, "text" => $text];
    header("Location: studentFeedback.php");
    exit;
}


$stmt = $conn->prepare("SELECT full_name, email FROM students WHERE " . KEY_COLUMN . " = ?");
$stmt->bind_param("s", $studentId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    feedbackRedirect(false, "We could not find your account.");
}

$name       = $student["full_name"];
$email      = $student["email"];
$type       = $_POST["type"] ?? "";
$experience = $_POST["experience"] ?? "";
$rating     = (int) ($_POST["rating"] ?? 0);
$message    = trim($_POST["message"] ?? "");

$allowed_types       = ["suggestions", "bug-report", "compliment", "complaint", "other"];
$allowed_experiences = ["Terrible", "Bad", "Okay", "Good", "Excellent"];

if (!in_array($type, $allowed_types, true)) {
    feedbackRedirect(false, "Please choose a feedback type.");
}
if (!in_array($experience, $allowed_experiences, true) || $rating < 1 || $rating > 5) {
    feedbackRedirect(false, "Please select your experience and a star rating.");
}
if (mb_strlen($message) > 2000) {
    feedbackRedirect(false, "Your message is too long (max 2000 characters).");
}

$stmt = $conn->prepare(
    "INSERT INTO student_feedback (name, email, type, experience, rating, message)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("ssssis", $name, $email, $type, $experience, $rating, $message);

if ($stmt->execute()) {
    feedbackRedirect(true, "Thank you! Your feedback has been sent.");
}
feedbackRedirect(false, "Something went wrong. Please try again.");
?>