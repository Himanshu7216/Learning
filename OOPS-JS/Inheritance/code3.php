<?php
//PHP - Overriding Inherited Methods

//parent class
class Fruit{
	public $name;
	public $color;
	
	public function __construct($name,$color){
		$this->name=$name;
		$this->color=$color;
	}
	
	public function intro(){
		echo "The fruit is ".$this->name."and the color is ".$this->color."<br>";
	}
}
class Strawberry extends Fruit{
	public $weight;
	
	public function __construct($name,$color,$weight){
		$this->name=$name;
		$this->color=$color;
		$this->weight=$weight;
	}
	public function intro(){
		echo  "A $this->name is ".$this->color.", and the weight is ".$this->weight." gram.";
	}
}
$Strawberry= new Strawberry('Strawberry','red',50);
$Strawberry->intro();



// class constant 
//Class constants are useful if you need to define some constant data within a class.
//A class constant has a fixed value, and cannot be changed once it is declared.
//A class constant is declared inside a class with the const keyword.
//The default visibility of class constants is public.
//Class constants are case-sensitive. However, it is recommended to name the constants in all uppercase letters.

class goodbye{
	const MESSAGE="Thank you for visiting!";
}
echo goodbye::MESSAGE;
?>