<?php
include('db_connect.php');
if(isset($_POST['reset'])) {
    $e = mysqli_real_escape_string($conn, $_POST['email']);
    $r = mysqli_real_escape_string($conn, $_POST['reg']);
    $p = mysqli_real_escape_string($conn, $_POST['pass']);
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$e' AND reg_no='$r'");
    if(mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE users SET password='$p' WHERE email='$e'");
        echo "<script>alert('Success!'); window.location='index.php';</script>";
    } else { echo "<script>alert('Invalid details');</script>"; }
}
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-dark d-flex align-items-center vh-100">
    <div class="container bg-white p-4 rounded shadow" style="max-width: 400px;">
        <h4 class="fw-bold mb-4">Reset Password</h4>
        <form method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Registered Email" required>
            <input type="text" name="reg" class="form-control mb-3" placeholder="Registration Number" required>
            <input type="password" name="pass" class="form-control mb-3" placeholder="New Password" required>
            <button name="reset" class="btn btn-primary w-100">Update Password</button>
        </form>
    </div>
</body>
</html>