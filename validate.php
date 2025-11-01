<?php
include("db_connect.php");

$username = $_POST['username'];
$password = $_POST['password'];

// Prepare and execute query
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Successful login
    header("Location: success.php");
} else {
    echo "<h3 style='color:red; text-align:center;'>Login Failed! Invalid Username or Password.</h3>";
    echo "<div style='text-align:center;'><a href='login.php'>Try Again</a></div>";
}

$conn->close();
?>
