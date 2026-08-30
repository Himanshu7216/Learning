<?php
//inheritance : child class inherit all property and methods from a parent class
//				child class have its own properties and methods

//parent class
class Fruit{
	public $name;
	public $color;
	
	public function __construct($name,$color){
		$this->name=$name;
		$this->color=$color;
	}
	public function intro(){
		echo "Fruit Name : ".$this->name." "."Color : ".$this->color."<br>";
	}
}
//child class
class Mango extends Fruit{
	public function message(){
		echo "this is mango";
	}
}
$kesar = new Mango('Mango','orange');
$kesar->intro();
$kesar->message();
?>