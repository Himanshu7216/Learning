<?php
//Inheritance and protected Access modifier
//parent class
class Fruit{
	public $name;
	public $color;
	
	public function __construct($name,$color){
		$this->name=$name;
		$this->color=$color;
	}
	protected function intro(){
		echo "Fruit Name : ".$this->name." "."Color : ".$this->color."<br>";
	}
}
//child class
class Watermelon extends Fruit{
	public function message(){
		//echo "this is Watermelon";
		echo $this->intro();
	}
}
$Watermelon1 = new Watermelon('Watermelon','orange');
$Watermelon1->message();	// ok : message() is public
//$Watermelon1->intro();  // error : intro() is protected


?>