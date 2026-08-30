<?php
echo "Q21, Find the second smallest number without using sort() or sort().";
$array =  [10, 20,30,40,50];
echo "<pre>";
print_r($array);
echo "</pre>";

$smallest_first=$array[0];
foreach ($array as $key => $value) {
	if($value < $smallest_first){
		$smallest_first = $value;
	}
}
echo "Smallest Value : $smallest_first <br>";

$new =[];
foreach ($array as $value){
	if($value == $smallest_first){
		continue;
	}
	$new[] = $value;
}
$smallest_second = $new[0];
foreach ($new as $value) {
	if($value < $smallest_second){
		$smallest_second = $value;
	}
}
echo "Second Smallest Value : $smallest_second <br>";

?>