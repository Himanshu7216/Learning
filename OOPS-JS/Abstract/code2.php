<?php
abstract class vehicle{
	abstract public function start();
}
//child class
class car extends vehicle{
	public function start(){
		echo "cars start with key";
	}
}
//child class
class bike extends vehicle{
	public function start(){
		echo "bike start with self button";
	}
}
$car=new car();
$car->start();

echo "<br>";
echo "<br>";

$bike=new bike();
$bike->start();
?>