<?php
include('db_connect.php');
if(isset($_POST['signup_btn'])) {
    $f_name = mysqli_real_escape_string($conn, $_POST['f_name']);
    $reg = mysqli_real_escape_string($conn, $_POST['reg']);
    $email = mysqli_real_escape_string($conn, $_POST['email']); 
    $deg = mysqli_real_escape_string($conn, $_POST['deg']);
    $sem = mysqli_real_escape_string($conn, $_POST['sem']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);
    $q = "INSERT INTO users (email, password, full_name, reg_no, degree, semester, role) VALUES ('$email', '$pass', '$f_name', '$reg', '$deg', '$sem', 'student')";
    if(mysqli_query($conn, $q)) { echo "<script>alert('Account Created!'); window.location='index.php';</script>"; }
    else { echo "Error: " . mysqli_error($conn); }
}
?>