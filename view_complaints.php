<?php
include 'db.php';
$result = $conn->query("SELECT * FROM complaints ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <title>View Complaints</title>
  <link rel='stylesheet' href='style.css'>
</head>
<body>
  <div class='container'>
    <h1>All Complaints</h1>
    <table border='1' cellpadding='10' cellspacing='0' style='width:100%; border-radius:10px;'>
      <tr style='background:#2575fc; color:white;'>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Category</th>
        <th>Description</th>
        <th>Status</th>
        <th>Date</th>
      </tr>

      <?php while($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['category'] ?></td>
        <td><?= $row['description'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= $row['date'] ?></td>
      </tr>
      <?php } ?>
    </table>
    <br>
    <a href='index.html' class='view-btn'>Back to Home</a>
  </div>
</body>
</html>
