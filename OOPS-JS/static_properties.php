<?php
echo "<h1> Static Properties </h1><br>";

class Pi{
	public static $value=3.14;
	public function StaticValue(){
		return self::$value;
	}
}
$pi = new Pi();
echo $pi->StaticValue();
echo $pi::$value;

?>