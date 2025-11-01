<?php include('db_connect.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Applications</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9f9;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #2c3e50;
    }
    table {
      width: 100%;
      max-width: 900px;
      margin: 20px auto;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ccc;
    }
    th {
      background-color: #16a085;
      color: white;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
  </style>
</head>
<body>

<h2>Submitted Job Applications</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Position</th>
    <th>Qualification</th>
    <th>Experience</th>
    <th>Date</th>
  </tr>

  <?php
  $result = $conn->query("SELECT * FROM applications ORDER BY id DESC");
  if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['id']}</td>
                  <td>{$row['fullname']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['phone']}</td>
                  <td>{$row['position']}</td>
                  <td>{$row['qualification']}</td>
                  <td>{$row['experience']}</td>
                  <td>{$row['created_at']}</td>
                </tr>";
      }
  } else {
      echo "<tr><td colspan='8' style='text-align:center;'>No applications yet.</td></tr>";
  }
  ?>
</table>

</body>
</html>
