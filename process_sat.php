<?php
include('db_connect.php');
if(isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    if($status == 'Satisfied') {
        // Ticket is now closed
        mysqli_query($conn, "UPDATE complaints SET satisfaction_status='Satisfied' WHERE id=$id");
    } else {
        // If not satisfied, return to Super Admin (Pending)
        mysqli_query($conn, "UPDATE complaints SET status='Pending', assigned_to='Admin', satisfaction_status='Pending', admin_reply=NULL WHERE id=$id");
    }
}
header("Location: dashboard.php");
exit();
?>