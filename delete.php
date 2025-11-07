<?php
include 'config.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM users WHERE id=$id");

echo "<script>alert('Record Deleted!'); window.location='view.php';</script>";
?>
