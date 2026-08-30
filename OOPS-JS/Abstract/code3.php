<?php
	abstract class car{
		public $name;
		public $color;
		
		public function __construct($name,$color){
			$this->name=$name;
			$this->color=$color;
		}
		abstract public function intro();
	}
	
	class Scorpio extends car{
		public function intro(){
			echo "This is ".$this->name." with ".$this->color." color"."<br>";
		}
	}
	class XUV extends car{
		public function intro(){
			echo "This is ".$this->name." with ".$this->color." color"."<br>";
		}
	}
	$scorpio= new Scorpio('Scorpio','Black');
	$scorpio->intro();
	
	$xuv=new XUV('XUV','white');
	$xuv->intro();
?>