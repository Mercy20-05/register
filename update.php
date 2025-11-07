<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = $_POST['id'];
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $city = $_POST['city'];

  $query = "UPDATE users SET full_name='$full_name', email='$email', phone='$phone', city='$city' WHERE id=$id";
  
  if (mysqli_query($conn, $query)) {
    echo "<script>alert('Record Updated!'); window.location='view.php';</script>";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>
