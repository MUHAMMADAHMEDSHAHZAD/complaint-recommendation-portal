<?php
session_start();
include('db_connect.php');
if(!isset($_SESSION['email'])) { header("Location: index.php"); exit(); }
$email = $_SESSION['email'];
$res = mysqli_query($conn, "SELECT * FROM complaints WHERE student_email='$email' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light p-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between mb-4"><h2>My Complaint History</h2><a href="dashboard.php" class="btn btn-dark">Back Dashboard</a></div>
        <div class="card shadow-sm border-0"><table class="table table-hover mb-0"><thead class="table-dark"><tr><th>Ticket No</th><th>Category</th><th>Subject</th><th>Status</th><th>Assignment</th></tr></thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($res)) { ?>
            <tr><td class="fw-bold text-danger">#<?php echo $row['ticket_no']; ?></td><td><?php echo $row['category']; ?></td><td><?php echo $row['subject']; ?></td><td><span class="badge <?php echo ($row['status']=='Pending'?'bg-danger':'bg-success'); ?>"><?php echo $row['status']; ?></span></td><td><?php echo $row['assigned_to']; ?></td></tr>
            <?php } ?>
        </tbody></table></div>
    </div>
</body>
</html>