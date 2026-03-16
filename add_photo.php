<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

if(isset($_POST['add'])){

$user_id=$_SESSION['user_id'];

$title=$_POST['title'];
$category=$_POST['category'];
$location=$_POST['location'];
$camera=$_POST['camera'];
$date=$_POST['date'];
$description=$_POST['description'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$image);

$sql="INSERT INTO photos(user_id,title,category,location,camera_used,date_taken,description,image)
VALUES('$user_id','$title','$category','$location','$camera','$date','$description','$image')";

mysqli_query($conn,$sql);

header("Location: dashboard.php");

}
?>

<!DOCTYPE html>
<html>

<head>
<title>Add Photo</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

<h2>Add Photo</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Title" required>

<input type="text" name="category" placeholder="Category">

<input type="text" name="location" placeholder="Location">

<input type="text" name="camera" placeholder="Camera Used">

<input type="date" name="date">

<textarea name="description" placeholder="Description"></textarea>

<label>Upload Image</label>

<input type="file" name="image" required>

<button name="add">Add Photo</button>

</form>

</div>

</body>
</html>