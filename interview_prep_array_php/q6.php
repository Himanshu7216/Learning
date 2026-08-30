<?php
echo "Q6, Find the smallest and largest number without using min(), max().";

$array = [30,45,16,65,12,87,16];
echo "<pre>";
print_r($array);
echo "</pre>";

$maxnum= 0;
$minnum= $array[0];

foreach($array as $value){
	if($value > $maxnum){
		$maxnum = $value;
	}
	if($value < $minnum){
		$minnum = $value;
	}
}
echo "Largest Number : $maxnum <br>";
echo "Smallest Number : $minnum";


?>