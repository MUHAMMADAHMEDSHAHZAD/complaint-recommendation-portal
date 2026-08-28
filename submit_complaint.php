<?php
session_start();
include('db_connect.php');
if(!isset($_SESSION['email'])) { header("Location: index.php"); exit(); }
if(isset($_POST['submit_c'])) {
    $email = $_SESSION['email']; $cat = $_POST['category']; $sub = $_POST['subject']; $desc = $_POST['description'];
    $t_no = "MNS-" . time();
    mysqli_query($conn, "INSERT INTO complaints (ticket_no, student_email, category, subject, description, assigned_to, status) VALUES ('$t_no', '$email', '$cat', '$sub', '$desc', 'Admin', 'Pending')");
    echo "<script>alert('Complaint Filed! Ticket: $t_no'); window.location='track_status.php';</script>";
}
$tips_q = mysqli_query($conn, "SELECT * FROM recommendations");
$tips = []; while($t = mysqli_fetch_assoc($tips_q)) { $tips[$t['category']] = $t['tip_text']; }
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .sidebar { width: 280px; height: 100vh; background: #800000; color: white; position: fixed; padding: 20px; text-align: center; }
    .main { margin-left: 280px; padding: 40px; background: #f8f9fa; min-height: 100vh; }
    .tip-box { display: none; background: #e7f3ff; border-left: 5px solid #007bff; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
</style></head>
<body>
    <div class="sidebar">
        <img src="logo.png" style="width: 80px;">
        <div style="font-size: 14px; font-weight: bold;">MNS University of Agriculture, Multan</div><hr>
        <a href="dashboard.php" class="btn btn-outline-light w-100">Back Dashboard</a>
    </div>
    <div class="main">
        <h3>Register New Issue</h3>
        <div class="card p-4 shadow-sm border-0 mt-4">
            <form method="POST">
                <label>Category</label>
                <select name="category" id="cat" class="form-select mb-3" onchange="showTip()" required>
                    <option value="">-- Select --</option><option value="Academic">Academic</option><option value="Hostel">Hostel</option><option value="Transport">Transport</option><option value="I.T Support">I.T Support</option>
                </select>
                <div id="tipBox" class="tip-box"></div>
                <label>Subject</label><input type="text" name="subject" class="form-control mb-3" required>
                <label>Details</label><textarea name="description" class="form-control mb-4" rows="5" required></textarea>
                <button name="submit_c" class="btn btn-dark w-100">Submit Ticket</button>
            </form>
        </div>
    </div>
    <script>
        const tips = <?php echo json_encode($tips); ?>;
        function showTip() {
            const cat = document.getElementById('cat').value; const box = document.getElementById('tipBox');
            if(tips[cat]) { box.innerHTML = "💡 <b>Instant Tip:</b> " + tips[cat]; box.style.display = 'block'; }
            else { box.style.display = 'none'; }
        }
    </script>
</body>
</html>