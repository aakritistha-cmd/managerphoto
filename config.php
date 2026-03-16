<?php
session_start();

$conn = mysqli_connect("localhost","root","","manager_photo");

if(!$conn){
die("Database Connection Failed");
}
?>