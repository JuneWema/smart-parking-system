/* This code checks for the data in the database (studentid and password)
   that was stored for you to be granted access to view the student dashboard.
*/
<?php
    session_start();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: login.html');
        exit;
    }
    $studentId = trim($_POST['studentId'] ?? '');
    $password  = $_POST['password'] ?? '';

    if (!preg_match('/^\d{6}$/', $studentId) || $password === '') {
        header('Location: login.html?error=1');
        exit;
    }
    $pdo = new PDO('mysql:host=localhost;dbname=smart-parking;charset=utf8mb4', 'root', '', [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $stmt = $pdo->prepare('SELECT student_id, full_name, password_hash FROM students WHERE student_id = ?');
    $stmt->execute([$studentId]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student && password_verify($password, $student['password_hash'])) {
        session_regenerate_id(true); 
        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['full_name']  = $student['full_name'];

        header('Location: dashboard.html');
        exit;
    }
    header('Location: login.html?error=1');
    exit;
?>