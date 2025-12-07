<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Registered Students</title>
<link rel="stylesheet" href="style.css">

<style>
body {
  font-family: Arial, sans-serif;
  background: #f0f6ff;
  margin: 0;
  padding: 0;
}

.page {
  width: 95%;
  max-width: 1100px;
  margin: 40px auto;
  background: #ffffff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
  color: #1e90ff;
  margin-bottom: 20px;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}

th, td {
  border: 1px solid #ddd;
  padding: 10px;
  text-align: center;
}

th {
  background: #1e90ff;
  color: white;
}

tr:nth-child(even) {
  background: #f7fbff;
}
</style>
</head>
<body>

<div class="page">
  <h2>Registered Students</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Roll No</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Gender</th>
      <th>Course</th>
      <th>Address</th>
    </tr>

    <?php while($row = $result->fetch_assoc()){ ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['roll_no'] ?></td>
      <td><?= $row['fullname'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['phone'] ?></td>
      <td><?= $row['gender'] ?></td>
      <td><?= $row['course'] ?></td>
      <td><?= $row['address'] ?></td>
    </tr>
    <?php } ?>

  </table>
</div>

</body>
</html>
