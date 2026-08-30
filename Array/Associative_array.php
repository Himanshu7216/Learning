<?php
echo "<h1>=> Associative Arrays:</h1><br>";
echo '<br>';
//create array

$car= array('Brand'=>'Ford', 'Model'=>'Mustang', 'Year'=>2006);
$bike['Brand']='hero';
$bike['Model']='SP125';
$bike['Year']=2023;
//echo $car['Brand'];

foreach($car as $key=>$value){
	echo $key .' : '. $value ."<br>";
}
echo '<br><br>';

foreach($bike as $key=>$value){
	echo $key ." : ". $value."<br>";
}

echo '<br><br>';
echo 'Execute function by referring to the key name';
echo '<br><br>';

function myFunction() {
  echo "I come from a function!";
}

$myArr = array("Volvo", 15, "myFunction");

//$myArr[2]();
//is_callable())

//If you're looping and don’t know what’s inside the array:

foreach($myArr as $x){
	if(is_callable($x)){
		echo $x();
	}else{
	echo $x ."<br>";
	}
}



echo '<br><br>';
$cars = array("brand" => "Ford", "model" => "Mustang");
$cars += ["color" => "red", "year" => 1964];
print_r($cars);
echo '<br><br>';







?>