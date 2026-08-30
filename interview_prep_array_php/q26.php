<?php
echo "Q26, Remove duplicate elements from an array without using array_unique().";
$array = [10,20,30,40,50,40,30,20,5];
echo "<pre>";
print_r($array);
echo "</pre>";

$unique=[];
foreach ($array as $value) {
	if(!in_array($value,$unique)){
		$unique[] = $value;
	}
		
}
print_r($unique);
?>

