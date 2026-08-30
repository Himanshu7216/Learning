<?php
echo '<h1>Session page 1:</h1>';
  session_start();
$_SESSION = [
    'id' => 1,
    'name' => 'Himanshu',
    'email' => 'h@gmail.com',
    'role' => 'admin'
];
?>
<html>
<head>
<title>Session</title>
</head>
<body>
<?php

if(isset($_SESSION)){
	echo 'Session Id :'.$_SESSION['id']."<br>";
	echo 'Session Name :'.$_SESSION['name']."<br>";
	echo 'Session Email :'.$_SESSION['email']."<br>";
	echo 'Session Role :'.$_SESSION['role']."<br>";
}else{
	echo 'session variable not set';
}
?>
</body>
</html>