<?php
session_start();
include('db_connect.php');
if(isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass'");
    if(mysqli_num_rows($res) > 0) {
        $u = mysqli_fetch_assoc($res);
        $_SESSION['email'] = $u['email'];
        $_SESSION['name'] = $u['full_name'];
        $_SESSION['reg'] = $u['reg_no'];
        $_SESSION['deg'] = $u['degree'];
        $_SESSION['sem'] = $u['semester'];
        $_SESSION['role'] = $u['role'];
        header("Location: dashboard.php");
        exit();
    } else { 
        echo "<script>alert('Invalid Email or Password.'); window.location='index.php';</script>"; 
    }
}
?>