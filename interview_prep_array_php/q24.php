<?php

echo "Q24, Create a new array containing the squares of all elements.";
$array = [10, 20,30,40,50];
echo "<pre>";
print_r($array);
echo "</pre>";

$newArray= [];
foreach ($array as $value) {
	$newArray[] = $value * $value;
}
print_r($newArray);
?>





