<?php
include 'config.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head><title>Edit User</title></head>
<body>
<h2>Edit User Details</h2>
<form action="update.php" method="POST">
  <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

  Full Name: <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>"><br><br>
  Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
  Phone: <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>
  City: <input type="text" name="city" value="<?php echo $row['city']; ?>"><br><br>

  <input type="submit" value="Update">
</form>
</body>
</html>
