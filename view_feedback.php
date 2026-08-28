<?php
session_start();
include('db_connect.php');
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: admin_login.php"); exit(); }

$res = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Feedback | Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { background: #212529; min-height: 100vh; padding: 20px; color: white; position: fixed; width: 250px; }
        .main { margin-left: 250px; padding: 40px; }
    </style>
</head>
<body class="bg-light">
    <div class="sidebar text-center">
        <img src="logo.png" style="width:70px;"> <h6 class="mt-2 text-white">MNS-UAM ADMIN</h6><hr>
        <nav class="text-start">
            <a href="admin_dashboard.php" class="nav-link text-white-50 mb-2">Analytics Overview</a>
            <a href="manage_complaints.php" class="nav-link text-white-50 mb-2">Manage Issues</a>
            <a href="view_feedback.php" class="nav-link text-white mb-2">Student Feedback</a>
            <a href="logout.php" class="nav-link text-danger mt-5 fw-bold">Logout System</a>
        </nav>
    </div>
    <div class="main">
        <div class="d-flex justify-content-between mb-4">
            <h2 class="fw-bold">Student Feedbacks 💬</h2>
            <a href="admin_dashboard.php" class="btn btn-dark btn-sm">Back</a>
        </div>
        <div class="card p-3 shadow-sm border-0">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr><th>Student Email</th><th>Message / Suggestion</th><th>Date Submitted</th></tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><?php echo $row['student_email']; ?></td>
                            <td><?php echo $row['message']; ?></td>
                            <td><small class="text-muted"><?php echo date('d M, Y', strtotime($row['date_submitted'])); ?></small></td>
                        </tr>
                    <?php } } else { echo "<tr><td colspan='3' class='text-center'>No feedback received yet.</td></tr>"; } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>