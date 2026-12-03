<?php
include "db.php";

$result = $conn->query("SELECT * FROM access_codes ORDER BY created_at DESC");
$purposeChart = ['labels' => [], 'data' => []];
$pRes = $conn->query("SELECT purpose, COUNT(*) AS total FROM access_codes GROUP BY purpose");
while ($row = $pRes->fetch_assoc()) {
    $purposeChart['labels'][] = $row['purpose'];
    $purposeChart['data'][]   = (int)$row['total'];
}
$perDay = [];
$dRes = $conn->query("
    SELECT DATE(created_at) AS day, COUNT(*) AS total
    FROM access_codes
    WHERE created_at >= CURDATE() - INTERVAL 13 DAY
    GROUP BY DATE(created_at)
");
while ($row = $dRes->fetch_assoc()) {
    $perDay[$row['day']] = (int)$row['total'];
}

$dailyChart = ['labels' => [], 'data' => []];
for ($i = 13; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-$i days"));
    $dailyChart['labels'][] = date('M j', strtotime($day));
    $dailyChart['data'][]   = $perDay[$day] ?? 0;
}

?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Admin - Feedback</title>
        <script src="https://kit.fontawesome.com/6c491f9239.js"></script>
        <link rel="stylesheet" href="visitorAccess.css"> 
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
                <li class="active">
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
                <li>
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
            <section class="access">
                <h1>Access Codes Overview</h1>
                <div class="chart-row">
                    <div class="chart-box"><canvas id="purposeChart"></canvas></div>
                        <div class="chart-box"><canvas id="dailyChart"></canvas></div>
                </div>
            </section>
            <section class="access">
            <h1>Generated Access Codes Records</h1>

            <table>
                <thead>
                    <tr>
                    <th>Number</th>
                    <th>Visitor ID</th>
                    <th>Purpose</th>
                    <th>Generated Code</th>
                    <th>Created At</th>
                    <th>Expires At</th>
                    </tr>
                    <tbody>

                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                    <td><?= $row["number"] ?></td>
                    <td><?= htmlspecialchars($row["visitor_id"]) ?></td>
                    <td><?= htmlspecialchars($row["purpose"]) ?></td>
                    <td><?= htmlspecialchars($row["code"]) ?></td>
                    <td><?= $row["created_at"] ?></td>
                    <td><?= $row["expires_at"] ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <tbody>
                </thead>
            </table>
            </section>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const purpose = <?= json_encode($purposeChart) ?>;
            const daily   = <?= json_encode($dailyChart) ?>;

            new Chart(document.getElementById('purposeChart'), {
                type: 'doughnut',
                data: {
                    labels: purpose.labels,
                    datasets: [{
                        data: purpose.data,
                        backgroundColor: ['darkcyan', '#2eb67d', 'darkkhaki', 'khaki', '#9b59b6', '#95a5a6']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: { display: true, text: 'Visits by Purpose' },
                        legend: { position: 'bottom' }
                    }
                }
            });

            new Chart(document.getElementById('dailyChart'), {
                type: 'bar',
                data: {
                    labels: daily.labels,
                    datasets: [{ label: 'Codes generated', data: daily.data, backgroundColor: '#95a5a6' }]
                }, 
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: { display: true, text: 'Codes Generated (Last 14 Days)' },
                        legend: { display: false }
                    },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        </script>
    </body>
</html>