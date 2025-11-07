<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $dob = $_POST['dob'];
  $gender = $_POST['gender'];
  $address = $_POST['address'];
  $city = $_POST['city'];
  $state = $_POST['state'];
  $country = $_POST['country'];
  $pincode = $_POST['pincode'];
  $qualification = $_POST['qualification'];
  $experience = $_POST['experience'];
  $skills = $_POST['skills'];
  $language_known = $_POST['language_known'];
  $color_preference = $_POST['color_preference'];
  $range_value = $_POST['range_value'];
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $confirm_password = $_POST['confirm_password'];
  $bio = $_POST['bio'];
  $website = $_POST['website'];
  $terms = isset($_POST['terms']) ? 1 : 0;

  // Upload files
  $image_path = "upload/" . basename($_FILES["image"]["name"]);
  $document_path = "upload/" . basename($_FILES["document"]["name"]);
  move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);
  move_uploaded_file($_FILES["document"]["tmp_name"], $document_path);

  $sql = "INSERT INTO users (full_name,email,phone,dob,gender,address,city,state,country,pincode,qualification,experience,skills,language_known,color_preference,range_value,image_path,document_path,username,password,confirm_password,bio,website,terms)
  VALUES ('$full_name','$email','$phone','$dob','$gender','$address','$city','$state','$country','$pincode','$qualification','$experience','$skills','$language_known','$color_preference','$range_value','$image_path','$document_path','$username','$password','$confirm_password','$bio','$website','$terms')";

  if (mysqli_query($conn, $sql)) {
  header("Location: view.php");
  exit();
} else {
  echo "Error: " . mysqli_error($conn);
}


  mysqli_close($conn);
}
?>
