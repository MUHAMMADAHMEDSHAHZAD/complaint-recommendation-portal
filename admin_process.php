<?php
session_start();
include('db_connect.php');
if(isset($_POST['admin_login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass' AND role='admin'");
    if(mysqli_num_rows($res) > 0) {
        $u = mysqli_fetch_assoc($res);
        $_SESSION['email'] = $u['email'];
        $_SESSION['admin_name'] = $u['full_name'];
        $_SESSION['role'] = 'admin';
        header("Location: admin_dashboard.php");
        exit();
    } else { echo "<script>alert('Access Denied!'); window.location='admin_login.php';</script>"; }
}
?>