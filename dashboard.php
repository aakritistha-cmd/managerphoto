<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$user_id=$_SESSION['user_id'];

$sql="SELECT * FROM photos WHERE user_id='$user_id'";
$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="navbar">

<h2>Photography Portfolio</h2>

<div class="nav-links">

<a href="dashboard.php">Dashboard</a>
<a href="add_photo.php">Add Photo</a>
<a href="logout.php">Logout</a>

</div>

</div>

<div class="container">

<h3>Welcome, <?php echo $_SESSION['username']; ?></h3>

<a class="btn btn-add" href="add_photo.php">+ Add Photo</a>

<table>

<tr>

<th>Image</th>
<th>Title</th>
<th>Category</th>
<th>Location</th>
<th>Camera</th>
<th>Date</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<img src="uploads/<?php echo $row['image']; ?>" width="80">
</td>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['camera_used']; ?></td>
<td><?php echo $row['date_taken']; ?></td>

<td>

<a class="btn btn-edit" href="edit_photo.php?id=<?php echo $row['id']; ?>">Edit</a>

<a class="btn btn-delete" href="delete_photo.php?id=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>