<?php
echo "<h1>"."PHP Interface"."</h1>"."<br>";
// An interface only declares methods, it does not define them.
//🧠 Think of it like this (Real-life example)
//🎮 Game Controller Interface
//	It says:
//		startGame()
//		pauseGame()
//		endGame()
//	But it doesn’t say how these work.

//	🧠 Real-Life Example: Smart Phone
//	A smartphone can:
//	Make calls 📞
//	Use internet 🌐
//	Take photos 📸
//Interfaces are declared with the 'interface' keyword, 
//and the methods declared in an interface must be public

//To implement an interface, a class must use the 'implements' keyword.

//	PHP ❌ does NOT allow multiple class inheritance
//	BUT
//	PHP ✅ allows multiple interfaces

echo "Example 1 : <br>";

interface calling{
	public function makeCall();
}
interface internet{
	public function browseInternet();
}
interface camera{
	public function takePicture();
}

class mobile implements calling, internet, camera{
	public function makeCall(){
		echo "phone calling..<br>";
	}
	public function browseInternet(){
		echo 'browse internet..<br>';
	}
	public function takePicture(){
		echo "photo clicked in portraid mode..<br>";
	}
}

$oneplus = new mobile();
$oneplus->makeCall();
$oneplus->browseInternet();
$oneplus->takePicture();
echo '<br><br>';

echo "Example 2 : <br>";
 interface Lights{
	 public function TurnOnLights();
	 public function TurnOffLights();
 }
 interface Fan{
	 public function TurnOnFan();
	 public function TurnOffFan();
 }
 interface Door{
	 public function DoorOpen();
	 public function DoorClose();
 }
 
 class SmartHome implements Door, Lights, Fan {
	 public function DoorOpen(){
		 echo "Door opens <br>";
		 
	 }
	 public function DoorClose(){
		 echo "Door close <br>";
	 }
	 public function TurnOnLights(){
		 echo "Lights On <br>";
	 }
	 public function TurnOffLights(){
		 echo "Lights Off <br>";
	 }
	 public function TurnOnFan(){
		 echo 'Fans are On <br>';
	 }
	 public function TurnOffFan(){
		 echo 'Fans are Off <br>';
	 }
 }
 
 $thakorHome = new SmartHome();
 $thakorHome->DoorClose();
 $thakorHome->TurnOffLights();
 $thakorHome->TurnOffFan();
 
?>