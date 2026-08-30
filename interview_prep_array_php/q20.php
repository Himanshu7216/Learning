
<?php
echo "Q20, Find the second largest number without using sort() or rsort().";
$array = [10,20,30,40,50,40,30,20,10];
echo "<pre>";
print_r($array);
echo "</pre>";

$highest = 0;
foreach ($array as $value) {
	if($value > $highest){
		$highest = $value;
	}
}
echo $highest;
$secondHighest =0;
$new = [];
foreach ($array as $value) {
	if($value == $highest){
		continue;
	}
	$new[] = $value;
}
foreach ($new as $value) {
	if($value > $secondHighest){
		$secondHighest = $value;
	}
}
echo "Second largest Number is $secondHighest";


?>
