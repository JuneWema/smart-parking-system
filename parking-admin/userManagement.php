<?php
include "db.php";

$studentResult = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
$staffResult = $conn->query("SELECT * FROM staffs ORDER BY created_at DESC");
$visitorResult = $conn->query("SELECT * FROM visitors ORDER BY created_at DESC");

$userCounts = [
    'labels' => ['Students', 'Staffs', 'Visitors'],
    'data'   => [
        (int)$conn->query("SELECT COUNT(*) AS c FROM students")->fetch_assoc()['c'],
        (int)$conn->query("SELECT COUNT(*) AS c FROM staffs")->fetch_assoc()['c'],
        (int)$conn->query("SELECT COUNT(*) AS c FROM visitors")->fetch_assoc()['c'],
    ],
];

$typeResult = $conn->query("
    SELECT category, car_type, COUNT(*) AS total FROM (
        SELECT 'Students' AS category, car_type FROM students
        UNION ALL SELECT 'Staffs', car_type FROM staffs
        UNION ALL SELECT 'Visitors', car_type FROM visitors
    ) AS all_users
    GROUP BY category, car_type
");

$categories = ['Students', 'Staffs', 'Visitors'];
$matrix = []; 
while ($row = $typeResult->fetch_assoc()) {
    $matrix[$row['car_type']][$row['category']] = (int)$row['total'];
}

$carTypeChart = ['labels' => $categories, 'datasets' => []];
foreach ($matrix as $type => $counts) {
    $carTypeChart['datasets'][] = [
        'label' => $type,
        'data'  => array_map(fn($c) => $counts[$c] ?? 0, $categories),
    ];
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Manage Users</title>
        <script src="https://kit.fontawesome.com/6c491f9239.js"></script>
        <link rel="stylesheet" href="userManagement.css"> 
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
                <li class="active">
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
            <section class="manage">
                <h1>Users Overview</h1>
               <div class="chart-row">
                    <div class="chart-box"><canvas id="userChart"></canvas></div>
                    <div class="chart-box"><canvas id="carTypeChart"></canvas></div>
                </div>
            </section>
            <section class="manage">
            <h1>Manage Students</h1>
            <div class="add_user">
                <h3>Add a Student</h3>
                <p>Click <a href="../student/registration.html">here</a> to add a student</p>
            </div>
            <table>
                <thead>
                    <tr>
                    <th>Student ID</th>
                    <th>Phone</th>
                    <th>Vehicle Number</th>
                    <th>Vehicle Type</th>
                    <th>Created At</th>
                    <th>Delete</th>
                    <th>Update</th>
                    </tr>
                    <tbody>

                    <?php while ($row = $studentResult->fetch_assoc()): ?>
                    <tr data-type="student" data-id="<?= htmlspecialchars($row['student_id']) ?>">
                    <td><?= htmlspecialchars($row["student_id"]) ?></td>
                    <td><?= htmlspecialchars($row["phone"]) ?></td>
                    <td><?= htmlspecialchars($row["reg_number"]) ?></td>
                    <td><?= htmlspecialchars($row["car_type"]) ?></td>
                    <td><?= $row["created_at"] ?></td>
                    <td><button type="button" class="delete-btn"><i class="fa-solid fa-trash"></i></button></td>
                    <td><button type="button" class="edit-btn"><i class="fa-solid fa-pen"></i></button></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                    </thead>
            </table>
                    </section>
                    <section class="manage">
            
            <h1>Manage Staffs</h1>
            <div class="add_user">
                <h3>Add a Staff</h3>
                <p>Click <a href="../staff/staffRegistration.html">here</a> to add a staff</p>
            </div>
            <table>
                <thead>
                <tr>
                    <th>Staff ID</th>
                    <th>Phone</th>
                    <th>Vehicle Number</th>
                    <th>Vehicle Type</th>
                    <th>Created At</th>
                    <th>Delete</th>
                    <th>Update</th>
                </tr>
                <tbody>

                <?php while ($row = $staffResult->fetch_assoc()): ?>
                <tr data-type="staff" data-id="<?= htmlspecialchars($row['staff_id']) ?>">
                    <td><?= htmlspecialchars($row["staff_id"]) ?></td>
                    <td><?= htmlspecialchars($row["phone"]) ?></td>
                    <td><?= htmlspecialchars($row["reg_number"]) ?></td>
                    <td><?= htmlspecialchars($row["car_type"]) ?></td>
                    <td><?= $row["created_at"] ?></td>
                    <td><button type="button" class="delete-btn"><i class="fa-solid fa-trash"></i></button></td>
                    <td><button type="button" class="edit-btn"><i class="fa-solid fa-pen"></i></button></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
                </thead>
            </table>
                </section>
            
             <section class="manage">
            <h1> Manage Visitors</h1>
            <div class="add_user">
                <h3>Add a Visitor</h3>
                <p>Click <a href="../visitor/visitorRegistration.html">here</a> to add a visitor</p>
            </div>
            <table>
                <thead>
                    <tr>
                    <th>Visitor ID</th>
                    <th>Phone</th>
                    <th>Vehicle Number</th>
                    <th>Vehicle Type</th>
                    <th>Created At</th>
                    <th>Delete</th>
                    <th>Update</th>
                    </tr>
                    <tbody>

                    <?php while ($row = $visitorResult->fetch_assoc()): ?>
                    <tr data-type="visitor" data-id="<?= htmlspecialchars($row['visitor_id']) ?>">
                    <td><?= htmlspecialchars($row["visitor_id"]) ?></td>
                    <td><?= htmlspecialchars($row["phone"]) ?></td>
                    <td><?= htmlspecialchars($row["reg_number"]) ?></td>
                    <td><?= htmlspecialchars($row["car_type"]) ?></td>
                    <td><?= $row["created_at"] ?></td>
                    <td><button type="button" class="delete-btn"><i class="fa-solid fa-trash"></i></button></td>
                    <td><button type="button" class="edit-btn"><i class="fa-solid fa-pen"></i></button></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                    </thead>
            </table>
                </section> 
        </div> 
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const userCounts = <?= json_encode($userCounts) ?>;
            const carTypes   = <?= json_encode($carTypeChart) ?>;

            const palette = ['darkcyan', '#2eb67d', 'darkkhaki', 'khaki','#9b59b6', '#95a5a6'];

            new Chart(document.getElementById('userChart'), {
                type: 'doughnut',
                data: {
                    labels: userCounts.labels,
                    datasets: [{ data: userCounts.data, backgroundColor: palette.slice(0, 3) }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: { display: true, text: 'Users by Category' },
                        legend: { position: 'bottom' }
                    }
                }
            });

            carTypes.datasets.forEach((d, i) => d.backgroundColor = palette[i % palette.length]);

            new Chart(document.getElementById('carTypeChart'), {
                type: 'bar',
                data: carTypes,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: { display: true, text: 'Vehicle Types by Category' },
                        legend: { position: 'bottom' }
                    },
                    scales: {
                        x: { stacked: true },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                    } 
                }
            });
        </script>
    </body>
</html>