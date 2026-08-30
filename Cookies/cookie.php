<?php
echo '<h1>Cookie:</h1>';
$name='user';
$value='Himanshu Thakor';
 setcookie($name,$value,time()+86400 , '/'); 
?>
<html>
<head>
<title>Cookie</title>
</head>
<body>
<?php
if(isset($_COOKIE[$name])){
	echo 'Cookie '.$_COOKIE[$name] . ' is set.';
}else{
	echo 'Cookie is not set';
}
?>
</body>
</html>