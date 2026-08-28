<?php
session_start();
include('db_connect.php');
if(!isset($_SESSION['email'])) { header("Location: index.php"); exit(); }

if(isset($_POST['feed_btn'])) {
    $email = $_SESSION['email'];
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO feedback (student_email, message) VALUES ('$email', '$msg')");
    echo "<script>alert('Thank you for your feedback!'); window.location='dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback | MNS University of Agriculture, Multan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { width: 280px; height: 100vh; background: #800000; color: white; position: fixed; padding: 20px; text-align: center; }
        .main { margin-left: 280px; padding: 40px; }
    </style>
</head>
<body class="bg-light">
    <div class="sidebar">
        <img src="logo.png" style="width: 80px; margin-bottom: 10px;">
        <div style="font-size: 14px; font-weight: bold;">MNS University of Agriculture, Multan</div><hr>
        <a href="dashboard.php" class="btn btn-outline-light w-100">Back Dashboard</a>
    </div>
    <div class="main">
        <h2>General Feedback</h2>
        <div class="card border-0 shadow-sm p-4 col-md-6 mt-4">
            <form method="POST">
                <label class="fw-bold mb-2">Suggestions for Improvement</label>
                <textarea name="message" class="form-control mb-4" rows="6" required></textarea>
                <button type="submit" name="feed_btn" class="btn btn-dark w-100">Send Feedback</button>
            </form>
        </div>
    </div>
</body>
</html>