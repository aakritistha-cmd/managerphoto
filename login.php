<?php
include "config.php";

$message="";

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE username='$username'";
$result=mysqli_query($conn,$sql);

$user=mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];
$_SESSION['username']=$user['username'];

header("Location: dashboard.php");

}else{
$message="Invalid username or password";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

<h2>Photo Manager</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<p class="message"><?php echo $message; ?></p>

<a href="register.php">Create new account</a>

</div>

</body>
</html>