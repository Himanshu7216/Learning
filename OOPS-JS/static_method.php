<?php
//Static methods
//Static methods can be called directly - without creating an instance of the class first.

//Static methods are declared with the 'static' keyword:
echo "example : 1 <br><br>";
class greeting{
	public static function welcome(){
		echo 'hello coder <br>';
	}
	public function __construct(){
		self::welcome();
	}
}
//greeting::welcome();
//new greeting();


// PHP - More on Static Methods
// A class can have both static and non-static methods. A static method can be accessed from a method in the same class using the self keyword and double colon (::)

echo "example : 2 <br><br>";


class A{
	public static function hello(){
		echo 'say hello..';
	}
}
class B{
	public function say(){
		A::hello();
	}
}

$greet=new B();
// $greet->say();


echo "example : 3 <br><br>";

class domain{
	protected static function getWebsiteName(){
		echo "shopify.com";
	}
}
class website extends domain{
	public $websiteName;
	
	public function __construct(){
		$this->websiteName=domain::getWebsiteName();
	}
}
$web=new website();



?>