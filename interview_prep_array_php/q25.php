<?php
echo "Q25, Create a new array containing only numbers divisible by 3.";
$array = [3, 5, 6, 10, 12, 14, 15];
echo "<pre>";
print_r($array);
echo "</pre>";

$newArray=[];
foreach($array as $value){
	if($value % 3 == 0 ){
	$newArray[]  = $value;
	}
}
print_r($newArray);
?>

