<?php

    session_start();

    define("KEY_COLUMN", "visitor_id");        

    if (!isset($_SESSION["visitor_id"])) {
        header("Location: visitorLogin.php"); 
        exit;
    }

    $visitorId = $_SESSION["visitor_id"];

    function redirectWithMessage($section, $success, $text) {
        $_SESSION["flash"] = [
            "section" => $section,
            "success" => $success,
            "text" => $text
        ];
        header("Location: visitorSettings.php"); 
        exit;
    }
?>