<?php
$server='localhost';
$user ='root';
$password='';
$database='formdb';

$conn= mysqli_connect($server,$user,$password,$database);

if(!$conn){
	die("Connection failed: " . mysqli_connect_error());
}else{
	echo 'connection success <br>';
}

//$sql='CREATE DATABASE formdb';

// if(mysqli_query($conn,$sql)){
// 	echo "Database created successfully"; 
// } else { 
//   echo "Error creating database: " . mysqli_error($conn); 
// } 

// $sql='CREATE TABLE degree(
// 	mid INT(250) UNSIGNED AUTO_INCREMENT PRIMARY KEY NOT NULL,
// 	degree VARCHAR(250) UNIQUE NOT NULL 
// )';

// $sql='CREATE TABLE classes(
// 	id INT(250) UNSIGNED AUTO_INCREMENT NOT NULL PRIMARY KEY ,
// 	class VARCHAR(250) NOT NULL 
// )';

// if(mysqli_query($conn,$sql)){
// 	echo 'table classes created successfully';
// }else{
// 	 echo "Error creating table: " . mysqli_error($conn);
// }


// $sql = "ALTER TABLE classes ADD mid INT(250)";

// if(mysqli_query($conn, $sql)){
//     echo "Column added successfully";
// }else{
//     echo "Error: " . mysqli_error($conn);
// }

//  $sql='INSERT INTO degree(mid,degree)VALUES(1,"BCA"),(2,"B.Tech")';

// if(mysqli_multi_query($conn,$sql)){
// 	echo 'multiple record inserted';
// }else{
// 	echo 'record insert failed';
// }

// $sql='INSERT INTO classes(id,class,mid)VALUES(4,"First Year",2),(5,"Second Year",2),(6,"Third Year",2),(7,"Fourth Year",2)';

// if(mysqli_multi_query($conn,$sql)){
// 	echo 'multiple record inserted in classes base on mid';
// }else{
// 	echo 'recoed not inserted';
// }





?>