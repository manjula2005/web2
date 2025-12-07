<?php
include 'db_connect.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

  $roll_no  = $_POST['roll_no'];
  $fullname = $_POST['fullname'];
  $email    = $_POST['email'];
  $phone    = $_POST['phone'];
  $gender   = $_POST['gender'];
  $course   = $_POST['course'];
  $address  = $_POST['address'];

  $stmt = $conn->prepare("INSERT INTO students (roll_no, fullname, email, phone, gender, course, address)
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssssss", $roll_no, $fullname, $email, $phone, $gender, $course, $address);

  if($stmt->execute()){
    echo $stmt->insert_id;   // IMPORTANT!
  } else {
    echo "Error: ".$stmt->error;
  }
  $stmt->close();
}
$conn->close();
?>
