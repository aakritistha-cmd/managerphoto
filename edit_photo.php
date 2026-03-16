<?php
include "config.php";

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM photos WHERE id='$id'");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$title=$_POST['title'];
$category=$_POST['category'];
$location=$_POST['location'];

mysqli_query($conn,"UPDATE photos SET
title='$title',
category='$category',
location='$location'
WHERE id='$id'");

header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Edit Photo</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

<h2>Edit Photo</h2>

<form method="POST">

<input type="text" name="title" value="<?php echo $row['title']; ?>">

<input type="text" name="category" value="<?php echo $row['category']; ?>">

<input type="text" name="location" value="<?php echo $row['location']; ?>">

<button name="update">Update</button>

</form>

</div>

</body>
</html>