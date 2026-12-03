<?php

include "db.php";

$studentResult = $conn->query("SELECT * FROM student_feedback ORDER BY created_at DESC");
$staffResult = $conn->query("SELECT * FROM staff_feedback ORDER BY created_at DESC");
$visitorResult = $conn->query("SELECT * FROM visitor_feedback ORDER BY created_at DESC");

function getRatingCounts($conn, $table) {
    $allowed = ['student_feedback', 'staff_feedback', 'visitor_feedback'];
    if (!in_array($table, $allowed)) return [0, 0, 0, 0, 0];
    $counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
    $result = $conn->query("SELECT rating, COUNT(*) AS total FROM $table GROUP BY rating");
    while ($row = $result->fetch_assoc()) {
        $counts[(int)$row['rating']] = (int)$row['total'];
    }
    return array_values($counts);
}
$ratingChart = [
    'students' => getRatingCounts($conn, 'student_feedback'),
    'staffs' => getRatingCounts($conn, 'staff_feedback'),
    'visitors' => getRatingCounts($conn, 'visitor_feedback'),
];
$expResult = $conn->query("
    SELECT experience, COUNT(*) AS total FROM (
        SELECT experience FROM student_feedback
        UNION ALL SELECT experience FROM staff_feedback
        UNION ALL SELECT experience FROM visitor_feedback
    ) AS all_feedback
    GROUP BY experience
");
$expChart = ['labels' => [], 'data' => []];
while ($row = $expResult->fetch_assoc()) {
    $expChart['labels'][] = $row['experience'];
    $expChart['data'][]   = (int)$row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Admin - Feedback</title>
        <script src="https://kit.fontawesome.com/6c491f9239.js"></script>
        <link rel="stylesheet" href="feedbackManagement.css"> 
    </head>
    <body>
        <div class="sidebar">
            <div class="logo">

            </div>
            <ul class="menu">
                <li>
                    <a href="adminDashboard.html">
                        <i class="fa-regular fa-house"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="ParkingSpaces.html">
                        <i class="fa-solid fa-square-parking"></i>
                        <span>Parking Spaces</span>
                    </a>
                </li>
                <li>
                    <a href="userManagement.php">
                        <i class="fa-solid fa-users"></i>
                        <span>Manage Users</span>
                    </a>
                </li>
                <li>
                    <a href="visitorAccess.php">
                        <i class="fa-solid fa-question"></i>
                        <span>Visitor Requests</span>
                    </a>
                </li>
                <li>
                    <a href="parkingReports.php">
                        <i class="fa-solid fa-chart-simple"></i>
                        <span>Parking Reports</span>
                    </a>
                </li>
                <li class="active">
                    <a href="feedbackManagement.php">
                        <i class="fa-regular fa-comment-dots"></i>
                        <span>Feedback Management</span>
                    </a>
                </li>
                <li class="logout">
                    <a href="../role-selection/roleSelection.html">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Log out</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="main--content">
            <div class="header--wrapper">
                <div class="header--title">
                    <span>Hello,</span>
                    <h2>Welcome Back</h2>
                </div>
                <div class="user--info">
                    <div class="search--box">
                        <i class="fa-solid fa-magnifying-glass" id="search"></i>
                        <input type="text" placeholder="search"> 
                    </div>
                    <img src="../images/parking-placeholder.png" alt="Parking Administrator">
                </div>
            </div>
            <section class="feedback">
                <h1>Feedback Overview</h1>
                <div class="chart-row">
                    <div class="chart-box"><canvas id="ratingChart"></canvas></div>
                        <div class="chart-box"><canvas id="experienceChart"></canvas></div>
                </div>
            </section>
            <section class="feedback">
            <h1>Student Feedback</h1>

            <table>
                <thead>
                    <tr>
                    <th>Name</th>
                    <th>Experience</th>
                    <th>Rating</th>
                    <th>Message</th>
                    <th>Date</th>
                    </tr> 
                    <tbody>
                    <?php while ($row = $studentResult->fetch_assoc()): ?>
                    <tr>
                    <td><?= $row["name"] ?></td>
                    <td><?= htmlspecialchars($row["experience"]) ?></td>
                    <td><?= str_repeat("★", $row["rating"]) ?></td>
                    <td><?= htmlspecialchars($row["message"]) ?></td>
                    <td><?= $row["created_at"] ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </thead>
            </table>
            </section>
            <section class="feedback">
            <h1>Staff Feedback</h1>

            <table>
                <thead>
                    <tr>
                    <th>Name</th>
                    <th>Experience</th>
                    <th>Rating</th>
                    <th>Message</th>
                    <th>Date</th>
                    </tr>
                    <tbody>
                    <?php while ($row = $staffResult->fetch_assoc()): ?>
                    <tr>
                    <td><?= $row["name"] ?></td>
                    <td><?= htmlspecialchars($row["experience"]) ?></td>
                    <td><?= str_repeat("★", $row["rating"]) ?></td>
                    <td><?= htmlspecialchars($row["message"]) ?></td>
                    <td><?= $row["created_at"] ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </thead>
            </table>
            </section>
            <section class="feedback">
            <h1>Visitor Feedback</h1>

            <table>
                <thead>
                    <tr>
                    <th>Name</th>
                    <th>Experience</th>
                    <th>Rating</th>
                    <th>Message</th>
                    <th>Date</th>
                    </tr>
                    <tbody>

                        <?php while ($row = $visitorResult->fetch_assoc()): ?>
                        <tr>
                    <td><?= $row["name"] ?></td>
                    <td><?= htmlspecialchars($row["experience"]) ?></td>
                    <td><?= str_repeat("★", $row["rating"]) ?></td>
                    <td><?= htmlspecialchars($row["message"]) ?></td>
                    <td><?= $row["created_at"] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </thead>
            </table>
        </div> 
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>

            const ratings = <?= json_encode($ratingChart) ?>;
            const exp = <?= json_encode($expChart) ?>;

            new Chart(document.getElementById('ratingChart'), {
                type: 'bar',
                data: {
                    labels: ['1 ★', '2 ★', '3 ★', '4 ★', '5 ★'],
                    datasets: [
                        { label: 'Students', data: ratings.students, backgroundColor: '#2eb67d' },
                        { label: 'Staff',    data: ratings.staffs,   backgroundColor: 'darkcyan' },
                        { label: 'Visitors', data: ratings.visitors, backgroundColor: 'darkkhaki' }
                    ]
                 },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { title: { display: true, text: 'Ratings by User Type' } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });

            new Chart(document.getElementById('experienceChart'), {
                type: 'doughnut',
                data: {
                    labels: exp.labels,
                    datasets: [{
                        data: exp.data,
                        backgroundColor: ['#2eb67d', 'darkcyan', 'darkkhaki', '#e0524d', '#9b59b6', '#95a5a6']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: { display: true, text: 'Overall Experience' },
                        legend: { position: 'bottom' }
                    }
                }
            });
        </script>
    </body>
</html>