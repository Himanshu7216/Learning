<?php
echo "Q11, Create a new array containing only numbers greater than 30.";
$array = [30,45,19,65,12,87,16];
echo "<pre>";
print_r($array);
echo "</pre>";

$newArray =[];
foreach($array as $value){
	if($value > 30){
		$newArray[] = $value;
	}
}
echo "result :";
print_r($newArray);
?>