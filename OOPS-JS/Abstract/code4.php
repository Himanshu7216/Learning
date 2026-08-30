<?php
//Abstract Method with Argument
abstract class ParentClass{
	//Abstract method with an argument 
	abstract protected function prefixName($name);
}

class ChildClass extends ParentClass{
	public function prefixName($name,$seprator=".", $greet="dear"){
		if($name=='Clint Barton'){
			$prefix="Mr";
		}elseif($name=='Laura Barton'){
			$prefix ="Mrs";
		}else{
			$prefix ="";
		} 
		return "$greet $prefix $seprator $name"; 
	}
}

$person1=new ChildClass();
echo $person1->prefixName("Clint Barton");

echo "<br>";

$person2=new ChildClass();
echo $person2->prefixName('Laura Barton');

?>