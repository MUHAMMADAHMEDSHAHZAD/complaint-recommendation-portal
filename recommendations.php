<?php
session_start();
include('db_connect.php');
if(!isset($_SESSION['email'])) { header("Location: index.php"); exit(); }
$res = mysqli_query($conn, "SELECT * FROM recommendations");
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .sidebar { width: 280px; height: 100vh; background: #800000; color: white; position: fixed; padding: 20px; text-align: center; }
    .main { margin-left: 280px; padding: 40px; background: #f8f9fa; min-height: 100vh; }
</style></head>
<body>
    <div class="sidebar">
        <img src="logo.png" style="width: 80px;">
        <div style="font-size: 14px; font-weight: bold;">MNS University of Agriculture, Multan</div><hr>
        <a href="dashboard.php" class="btn btn-outline-light w-100">Back</a>
    </div>
    <div class="main">
        <h2 class="fw-bold">General Recommendations 💡</h2>
        <div class="row mt-4">
            <?php while($row = mysqli_fetch_assoc($res)) { ?>
            <div class="col-md-6 mb-4">
                <div class="card p-4 border-0 shadow-sm h-100">
                    <h5 class="fw-bold text-primary"><?php echo $row['category']; ?></h5>
                    <p><?php echo $row['tip_text']; ?></p>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>