<!-- This code only applies to students that have logged in using the credentials
   that were stored in the database (student_id and password).
-->   
<?php
    session_start();
    define("KEY_COLUMN", "student_id");

    if (!isset($_SESSION["student_id"])) {
        header("Location: login.php");
        exit;
    }

    $studentId = $_SESSION["student_id"]; 

    function redirectWithMessage($section, $success, $text) {
       $_SESSION["flash"] = [
            "section" => $section,
            "success" => $success,
            "text"    => $text
        ];
        header("Location: settings.php");
        exit;
    }
?>