<?php
echo "Q10, Print the array in reverse order without using array_reverse().";
$array = [30,45,19,65,12,87,16];
echo "<pre>";
print_r($array);
echo "</pre>";

$arr=[];
for ($i=count($array)-1 ; $i >= 0 ; $i--) { 
	$arr[] = $array[$i];
}
echo "Reverse Array:<br>";
foreach ($arr as $value) {
	echo $value . " , ";
}

?>