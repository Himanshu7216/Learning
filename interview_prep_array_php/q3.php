<?php
echo "Q3, Count the number of elements in an array without using count().";

$array = [12,45,16,65,12,87];
echo "<pre>";
print_r($array);
echo "</pre>";
$count =0;
foreach($array as $value){
	$count++;
}

echo "total Count : $count";

?>