<?php
session_start();
include('db_connect.php');
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: admin_login.php"); exit(); }

$admin_email = $_SESSION['email'];
$is_super = ($admin_email === 'admin@mnsuam.edu.pk');

// Assignment Logic
if(isset($_POST['assign_btn'])) {
    $cid = intval($_POST['c_id']); $dept = mysqli_real_escape_string($conn, $_POST['dept_name']);
    mysqli_query($conn, "UPDATE complaints SET assigned_to='$dept', status='Assigned' WHERE id=$cid");
    header("Location: manage_complaints.php"); exit();
}

// Resolution Logic
if(isset($_POST['resolve_btn'])) {
    $rid = intval($_POST['r_id']); $msg = mysqli_real_escape_string($conn, $_POST['reply_msg']);
    mysqli_query($conn, "UPDATE complaints SET status='Resolved', admin_reply='$msg', satisfaction_status='Pending' WHERE id=$rid");
    header("Location: manage_complaints.php"); exit();
}

// FETCH LOGIC FIX: 'Satisfied' status ko bhi include kiya hai
if($is_super) { 
    $query = "SELECT * FROM complaints ORDER BY id DESC"; 
} else {
    $admin_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT degree FROM users WHERE email='$admin_email'"));
    $my_dept = $admin_data['degree'];
    // Dept admin ko apni assigned aur apni category ki complaints dikhengi
    $query = "SELECT * FROM complaints WHERE assigned_to='$my_dept' OR (category='$my_dept' AND status='Pending') ORDER BY id DESC";
}
$res = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Complaints | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container-fluid bg-white p-4 shadow rounded">
        <div class="d-flex justify-content-between mb-4">
            <h2 class="fw-bold">Management Portal 🛠️</h2>
            <a href="admin_dashboard.php" class="btn btn-dark">Back to Stats</a>
        </div>
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Ticket</th>
                    <th>Student Email</th>
                    <th>Subject</th>
                    <th>Current Status</th>
                    <th>Assigned To</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)) { 
                    // Dynamic Badge Color
                    $badge_class = 'bg-primary';
                    if($row['status'] == 'Pending') $badge_class = 'bg-danger';
                    if($row['status'] == 'Resolved') $badge_class = 'bg-info';
                    if($row['satisfaction_status'] == 'Satisfied') $badge_class = 'bg-success';
                ?>
                <tr>
                    <td class="fw-bold">#<?php echo $row['ticket_no']; ?></td>
                    <td><small><?php echo $row['student_email']; ?></small></td>
                    <td><b><?php echo $row['subject']; ?></b></td>
                    <td>
                        <span class="badge <?php echo $badge_class; ?>">
                            <?php echo ($row['satisfaction_status'] == 'Satisfied') ? 'Closed (Satisfied)' : $row['status']; ?>
                        </span>
                    </td>
                    <td class="text-uppercase fw-bold text-muted" style="font-size: 12px;"><?php echo $row['assigned_to'] ? $row['assigned_to'] : 'Unassigned'; ?></td>
                    <td>
                        <?php if($is_super && $row['status'] == 'Pending') { ?>
                            <form method="POST" class="d-flex gap-1">
                                <input type="hidden" name="c_id" value="<?php echo $row['id']; ?>">
                                <select name="dept_name" class="form-select form-select-sm" required>
                                    <option value="Academic">Academic</option>
                                    <option value="Hostel">Hostel</option>
                                    <option value="Transport">Transport</option>
                                    <option value="I.T Support">I.T Support</option>
                                </select>
                                <button name="assign_btn" class="btn btn-sm btn-primary">Assign</button>
                            </form>
                        <?php } elseif(!$is_super && $row['status'] == 'Assigned') { ?>
                            <form method="POST" class="d-flex gap-1">
                                <input type="hidden" name="r_id" value="<?php echo $row['id']; ?>">
                                <input type="text" name="reply_msg" class="form-control form-control-sm" placeholder="Type solution..." required>
                                <button name="resolve_btn" class="btn btn-sm btn-success">Resolve</button>
                            </form>
                        <?php } else { 
                            echo "<span class='text-muted small'>No action pending</span>"; 
                        } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>