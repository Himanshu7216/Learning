<?php
//👉 Trait is a mechanism to reuse code in multiple classes.

//	PHP does not support multiple inheritance,
//	so Traits are used to share methods between classes.
echo "<h1>Trait</h1> <br>";

// 	trait is defined with the 'trait' keyword
//	To use a trait in a class, use the 'use' keyword
echo 'example 1: <br>';

trait message1{
	public function msg1(){
		echo 'PHP oop is fun';
	}
}
class welcome{
	use message1;
}
$obj= new welcome();
//$obj->msg1();








echo 'example 2 : Two Classes and One Trait<br>';

trait Logger{
	public function LogMessage($msg){
		echo "Log : $msg <br>";
	}
}

class User{
	use Logger;
	public function createUser(){
		$this->LogMessage('User created successfully!');
	}
}

class Product{
	use Logger;
	public function addProduct(){
		$this->LogMessage('Product add Successfully!');
	}
}

$user= new user();
$user->createUser();

$product= new Product();
$product->addProduct();

?>