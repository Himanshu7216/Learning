<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validation</title>
	<style>
	#error{
		color:red;
	}
	</style>
</head>
<body>
	<?php
	$name=$email=$contact=$gender=$address="";
	$ErrName=$ErrEmail=$ErrContact=$ErrGender=$ErrAddress="";
	
	if($_SERVER['REQUEST_METHOD']=='POST'){
		//name validation
		if(empty($_POST['name'])){
			$ErrName="Name is required!";
		}else{
			$name = test_data($_POST['name']);

			if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
				$ErrName = "Only letters and white space allowed";
			}
		}
		
		
		//email valdation
		if(empty($_POST['email'])){
			$ErrEmail='Email is required!';
		}elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$emailErr = "Invalid email format";
		}else{
			$email=$_POST['email'];
		}
		
		//contact Validation
		if(empty($_POST['contact'])){
			$ErrContact='Contact is required!';
		}else{
			$contact=test_data($_POST['contact']);
		}
		
		//gender Validation
		if(empty($_POST['gender'])){
			$ErrGender=' Choose your gender..';
		}else{
			$gender=test_data($_POST['gender']);
		}
		
		//Address Validation
		if(empty($_POST['address'])){
			$ErrAddress='Address is required!';
		}else{
			$address=test_data($_POST['address']);
		}
	}
	
	function test_data($data){
		$data=trim($data);
		$data=stripslashes($data);
		$data=htmlspecialchars($data);
		return $data;
	}
	?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
	 <h1>Registration Form </h1>
	 Name: <input type='text' name='name'>
	 <span id='error'><?php echo $ErrName;  ?></span><br><br>
	 
	 Email: <input type='text' name='email'>
	 <span id='error'><?php echo $ErrEmail;  ?></span><br><br>
	 
	 Contact No: <input type='text' name='contact'>
	 <span id='error'><?php echo $ErrContact;  ?></span><br><br>
	 
	 Gender:<input type='radio' name='gender' value='male'> Male 
			<input type='radio' name='gender' value='female'> Female 
			<input type='radio' name='gender' value='other'> Other
	<span id='error'><?php echo $ErrGender;  ?></span><br><br>	
			
	Address: <textarea name="address" rows="5" cols="40"></textarea>
	<span id='error'><?php echo $ErrAddress;  ?></span><br><br>
	
	<input type='submit' value='submit'>
	</form>
	
	<?php
	
	echo "Name : ".$name."<br>";
	echo "Email : ".$email."<br>";
	echo "Contact : ".$contact."<br>";
	echo "gender : ".$gender."<br>";
	echo "Address : ".$address."<br>";
	
	
	?>
</body>
</html>