<?php
echo "<h1>"."PHP - Abstract Classes and Methods"."</h1>"."<br>";

//Abstract class ka use common structure define karne aur child classes ko force karne ke liye hota hai taaki wo required methods implement karein.

abstract class Bank{
	//Abstract function
	Abstract public function interest();
}
//child class 1
class SBI extends Bank{
	public function interest(){
		echo "SBI Interest Rate is 5%";
	}
}

//child class 2
class HDFC extends Bank{
	public function interest(){
		echo "HDFC Interest Rate is 6%";
	}
}

//Object Creation
$sbi=new SBI();
$sbi->interest();

echo "<br>";

$hdfc=new HDFC();
$hdfc->interest();

?>