<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Records</title>
<style>
table {
  border-collapse: collapse;
  width: 100%;
}
th, td {
  border: 1px solid #ddd;
  padding: 8px;
}
th {
  background: #2980b9;
  color: white;
}
a {
  text-decoration: none;
  color: #2980b9;
}
</style>
</head>
<body>

<h2>User Records</h2>
<a href="index.html">➕ Add New Record</a><br><br>

<table>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Email</th>
  <th>Phone</th>
  <th>City</th>
  <th>Image</th>
  <th>Document</th>
  <th>Actions</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['full_name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['phone']}</td>
    <td>{$row['city']}</td>
    <td><img src='{$row['image_path']}' width='70'></td>
    <td><a href='{$row['document_path']}'>View Doc</a></td>
    <td>
      <a href='edit.php?id={$row['id']}'>Edit</a> |
      <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Delete this record?');\">Delete</a>
    </td>
  </tr>";
}
?>
</table>

</body>
</html>
