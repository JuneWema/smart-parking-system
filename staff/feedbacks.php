<?php
    require "../student/settingsDb.php";
    require "feedbackAuth.php";

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: staffFeedback.php");
        exit;
    }

    function feedbackRedirect($success, $text) {
        $_SESSION["feedback_flash"] = ["success" => $success, "text" => $text];
        header("Location: staffFeedback.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT full_name, email FROM staffs WHERE " . STAFF_KEY_COLUMN . " = ?");
    $stmt->bind_param("s", $staffId);
    $stmt->execute();
    $staff = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$staff) {
        feedbackRedirect(false, "We could not find your account.");
    }

    $name = $staff["full_name"];
    $email = $staff["email"];
    $type = $_POST["type"] ?? "";
    $experience = $_POST["experience"] ?? "";
    $rating = (int) ($_POST["rating"] ?? 0);
    $message = trim($_POST["message"] ?? "");

    $allowed_types = ["suggestions", "bug-report", "compliment", "complaint", "other"];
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
        "INSERT INTO staff_feedback (name, email, type, experience, rating, message)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssis", $name, $email, $type, $experience, $rating, $message);

    if ($stmt->execute()) {
        feedbackRedirect(true, "Thank you! Your feedback has been sent.");
    }
    feedbackRedirect(false, "Something went wrong. Please try again.");
?>