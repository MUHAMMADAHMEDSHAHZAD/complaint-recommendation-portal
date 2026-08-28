<?php
session_start();
include('db_connect.php');
if(!isset($_SESSION['email'])) { header("Location: index.php"); exit(); }
$email = $_SESSION['email'];

// Updated Stats Query: 'Resolved' status ko bhi count karega
$t = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints WHERE student_email='$email'"))['c'];
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints WHERE student_email='$email' AND status IN ('Pending', 'Assigned')"))['c'];
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints WHERE student_email='$email' AND status='Resolved'"))['c'];

// POPUP LOGIC: Sirf tab dikhao jab status 'Resolved' ho aur student ne feedback na diya ho
$sat_query = mysqli_query($conn, "SELECT * FROM complaints WHERE student_email='$email' AND status='Resolved' AND satisfaction_status='Pending' LIMIT 1");
$sat_row = mysqli_fetch_assoc($sat_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard | MNS University of Agriculture, Multan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .sidebar { width: 280px; height: 100vh; background: #800000; color: white; position: fixed; padding: 20px; text-align: center; }
        .sidebar img { width: 90px; margin-bottom: 10px; }
        .uni-title { font-size: 14px; font-weight: bold; line-height: 1.2; margin-bottom: 5px; }
        .portal-title { font-size: 11px; opacity: 0.7; margin-bottom: 20px; }
        .main { margin-left: 280px; padding: 40px; }
        .stat-card { border: none; border-radius: 15px; padding: 25px; color: white; }
        .sat-popup { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); display: flex; align-items: center; justify-content: center; z-index: 9999; }
    </style>
</head>
<body>
    <?php if($sat_row): ?>
    <div class="sat-popup">
        <div class="bg-white p-4 rounded text-center shadow-lg" style="max-width: 450px;">
            <h4 class="fw-bold text-success">Decision Required!</h4>
            <p>Ticket #<?php echo $sat_row['ticket_no']; ?> is Resolved.</p>
            <div class="alert alert-info text-start small border-0">
                <b>Department Reply:</b><br>
                <?php echo $sat_row['admin_reply'] ? $sat_row['admin_reply'] : "Issue fixed by the department."; ?>
            </div>
            <p>Are you satisfied with this solution?</p>
            <div class="d-flex gap-2 mt-4">
                <a href="process_sat.php?id=<?php echo $sat_row['id']; ?>&status=Satisfied" class="btn btn-success w-100 fw-bold">Yes, Satisfied</a>
                <a href="process_sat.php?id=<?php echo $sat_row['id']; ?>&status=Unsatisfied" class="btn btn-danger w-100 fw-bold">No, Reopen Issue</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="sidebar">
        <img src="logo.png" alt="Logo">
        <div class="uni-title">MNS University of Agriculture, Multan</div>
        <div class="portal-title">Complaint & Recommendation Portal</div><hr>
        <nav>
            <a href="dashboard.php" class="nav-link text-white active py-2">🏠 Dashboard Overview</a>
            <a href="submit_complaint.php" class="nav-link text-white-50 py-2">📝 Register Complaint</a>
            <a href="recommendations.php" class="nav-link text-white-50 py-2">💡 Recommendations System</a>
            <a href="track_status.php" class="nav-link text-white-50 py-2">📊 Track My History</a>
            <a href="feedback.php" class="nav-link text-white-50 py-2">💬 General Feedback</a>
            <a href="logout.php" class="nav-link text-warning mt-5 fw-bold">Logout</a>
        </nav>
    </div>
    <div class="main">
        <h2>Dashboard Overview</h2><hr>
        <div class="row g-4 mt-3">
            <div class="col-md-4"><div class="stat-card bg-primary"><h6>Total Submitted</h6><h3><?php echo $t; ?></h3></div></div>
            <div class="col-md-4"><div class="stat-card bg-danger"><h6>Pending Actions</h6><h3><?php echo $p; ?></h3></div></div>
            <div class="col-md-4"><div class="stat-card bg-success"><h6>Resolved Issues</h6><h3><?php echo $r; ?></h3></div></div>
        </div>
        <div class="alert alert-info mt-5 border-0 shadow-sm">
            <b>Student:</b> <?php echo $_SESSION['name']; ?> | <b>Reg:</b> <?php echo $_SESSION['reg']; ?>
        </div>
    </div>
</body>
</html>