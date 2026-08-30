<?php
echo "Q15, Separate positive and negative numbers into two different arrays.";
$array = [10, -5, 20, -8, 15, -2];
echo "<pre>";
print_r($array);
echo "</pre>";

$positive=[];
$negetive= [];

foreach($array as $value){
	if($value < 0){
		$negetive[] = $value;
	}
	if($value > 0){
		$positive[] = $value;
	}
}

print_r($positive);
echo "<br>";
print_r($negetive);

?>