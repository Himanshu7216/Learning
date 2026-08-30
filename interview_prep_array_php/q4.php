<?php  

echo "Q4, Find the sum of all elements without using array_sum().";

$array = [12,45,16,65,12,87];
echo "<pre>";
print_r($array);
echo "</pre>";
$sum =0;
foreach($array as $value){
	$sum += $value;
}
echo "sum of all elements : $sum";
?>