<?php include('db_connect.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apply for Job</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #ecf0f1;
    }
    .container {
      width: 90%;
      max-width: 600px;
      margin: 40px auto;
      background-color: white;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2c3e50;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }
    input, textarea, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }
    button {
      margin-top: 15px;
      padding: 10px 20px;
      background-color: #16a085;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background-color: #13856b;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Job Application Form</h2>
  <form method="post" action="">
    <label>Full Name:</label>
    <input type="text" name="fullname" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Phone:</label>
    <input type="text" name="phone" required>

    <label>Position Applied For:</label>
    <input type="text" name="position" required>

    <label>Qualification:</label>
    <input type="text" name="qualification" required>

    <label>Experience:</label>
    <textarea name="experience" rows="4"></textarea>

    <button type="submit" name="submit">Submit Application</button>
  </form>
</div>

<?php
if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'];

    $sql = "INSERT INTO applications (fullname, email, phone, position, qualification, experience)
            VALUES ('$fullname', '$email', '$phone', '$position', '$qualification', '$experience')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Application submitted successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>
</body>
</html>
