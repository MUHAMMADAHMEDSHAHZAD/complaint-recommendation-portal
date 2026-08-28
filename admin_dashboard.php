<?php
session_start();
include('db_connect.php');
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: admin_login.php"); exit(); }

//  
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints"))['c'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints WHERE status != 'Resolved'"))['c'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints WHERE status='Resolved'"))['c'];

//  
$dept_data = mysqli_query($conn, "SELECT category, COUNT(*) as count FROM complaints GROUP BY category");
$depts = []; $dept_counts = [];
while($row = mysqli_fetch_assoc($dept_data)) { 
    $depts[] = $row['category']; 
    $dept_counts[] = $row['count']; 
}

// 
$improvement_query = mysqli_query($conn, "SELECT category, 
    COUNT(*) as total,
    SUM(CASE WHEN status != 'Resolved' THEN 1 ELSE 0 END) as unresolved 
    FROM complaints GROUP BY category");

$imp_labels = []; $imp_values = [];
while($row = mysqli_fetch_assoc($improvement_query)) {
    $imp_labels[] = $row['category'];
    $imp_values[] = $row['unresolved'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard | MNSUAM Intelligence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f4f7f6; }
        .sidebar { background: #212529; min-height: 100vh; padding: 20px; color: white; position: fixed; width: 250px; }
        .main { margin-left: 250px; padding: 40px; }
        .stat-card { border-radius: 15px; border: none; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .chart-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="sidebar text-center">
        <img src="logo.png" style="width:75px;"> <h6 class="mt-2 text-warning fw-bold">MNS-UAM ADMIN</h6><hr>
        <nav class="text-start">
            <a href="admin_dashboard.php" class="nav-link text-white mb-2 fw-bold">📈 Analytics Overview</a>
            <a href="manage_complaints.php" class="nav-link text-white-50 mb-2">🛠️ Manage Issues</a>
            <a href="view_feedback.php" class="nav-link text-white-50 mb-2">💬 Student Feedback</a>
            <a href="logout.php" class="nav-link text-danger mt-5 fw-bold">Secure Logout</a>
        </nav>
    </div>

    <div class="main">
        <h2 class="fw-bold text-dark">System Intelligence 📊</h2>
        <p class="text-muted">Real-time departmental performance and resolution metrics.</p>

        <div class="row g-4 mt-2 text-white text-center">
            <div class="col-md-4"><div class="card stat-card p-4 bg-primary"><h6>Total Received</h6><h3><?php echo $total; ?></h3></div></div>
            <div class="col-md-4"><div class="card stat-card p-4 bg-danger"><h6>Pending Actions</h6><h3><?php echo $pending; ?></h3></div></div>
            <div class="col-md-4"><div class="card stat-card p-4 bg-success"><h6>Resolved Issues</h6><h3><?php echo $resolved; ?></h3></div></div>
        </div>

        <div class="row mt-5 g-4">
            <div class="col-md-4">
                <div class="chart-card">
                    <h6 class="fw-bold border-bottom pb-2">Resolution Ratio</h6>
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
            <div class="col-md-8">
                <div class="chart-card">
                    <h6 class="fw-bold border-bottom pb-2">Complaints per Department</h6>
                    <canvas id="deptBarChart"></canvas>
                </div>
            </div>
        </div>

        <div class="row mt-4 mb-5">
            <div class="col-md-12">
                <div class="chart-card">
                    <h6 class="fw-bold border-bottom pb-2 text-danger">Improvement Priority (Unresolved Issues per Dept)</h6>
                    <canvas id="impChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Pie: Pending vs Resolved
        new Chart(document.getElementById('pieChart'), { 
            type: 'doughnut', 
            data: { 
                labels: ['Pending', 'Resolved'], 
                datasets: [{ data: [<?php echo $pending; ?>, <?php echo $resolved; ?>], backgroundColor: ['#dc3545', '#198754'] }] 
            } 
        });

        // Bar: Workload distribution
        new Chart(document.getElementById('deptBarChart'), { 
            type: 'bar', 
            data: { 
                labels: <?php echo json_encode($depts); ?>, 
                datasets: [{ label: 'Total Tickets', data: <?php echo json_encode($dept_counts); ?>, backgroundColor: '#0d6efd', borderRadius: 8 }] 
            } 
        });

        // Line: Departments needing attention
        new Chart(document.getElementById('impChart'), { 
            type: 'line', 
            data: { 
                labels: <?php echo json_encode($imp_labels); ?>, 
                datasets: [{ 
                    label: 'Pending Complaints', 
                    data: <?php echo json_encode($imp_values); ?>, 
                    borderColor: '#ffc107', 
                    backgroundColor: 'rgba(255, 193, 7, 0.1)', 
                    fill: true, 
                    tension: 0.3,
                    pointRadius: 5
                }] 
            },
            options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });
    </script>
</body>
</html>