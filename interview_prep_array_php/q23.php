<?php

echo "Q23, Copy one array into another array using a loop.";
$array = ["Paritra", "Aarti" , "Upasna", "Anjali", "Radhika"];
echo "<pre>";
print_r($array);
echo "</pre>";

$newArray= [];
 foreach($array as $value){
 	$newArray[] = $value; 
 }
 print_r($newArray);

?>



