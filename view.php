<?php
include 'db_connect.php';

$id = $_GET['id'];
$q = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $q->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Details</title>
<link rel="stylesheet" href="style.css">
<style>
.single-data {
  width: 500px;
  margin: 30px auto;
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.label { font-weight: bold; color: #1e90ff; }
</style>
</head>
<body>

<div class="single-data">
<h2>Student Details</h2>

<p><span class="label">ID:</span> <?= $row['id'] ?></p>
<p><span class="label">Roll No:</span> <?= $row['roll_no'] ?></p>
<p><span class="label">Full Name:</span> <?= $row['fullname'] ?></p>
<p><span class="label">Email:</span> <?= $row['email'] ?></p>
<p><span class="label">Phone:</span> <?= $row['phone'] ?></p>
<p><span class="label">Gender:</span> <?= $row['gender'] ?></p>
<p><span class="label">Course:</span> <?= $row['course'] ?></p>
<p><span class="label">Address:</span> <?= $row['address'] ?></p>

<br><br>
<a href="admin.php" target="_blank">
  <button>View Registered Records</button>
</a>

</div>
</body>
</html>
