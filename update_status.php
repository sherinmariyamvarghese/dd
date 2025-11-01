<?php
include("db_connect.php");

if(isset($_POST['id']) && isset($_POST['action'])){
    $id = $_POST['id'];
    $status = $_POST['action'];

    $sql = "UPDATE applicants SET status='$status' WHERE id=$id";
    if($conn->query($sql) === TRUE){
        echo $status; // returned to AJAX success()
    } else {
        echo "Error";
    }
}
$conn->close();
?>
