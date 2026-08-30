<?php
$conn =mysqli_connect('localhost','root','','ajaxcrud');
// $username=$_POST['username'];
// $password=$_POST['password'];
extract($_POST);

if(isset($_POST['submit'])){
	$sql="INSERT INTO ajaxinsert(username,password)VALUES('$username','$password')";
	$query=mysqli_query($conn,$sql);
	header('location:myform.php');
}
?>

