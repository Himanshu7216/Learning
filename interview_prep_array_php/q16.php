
<?php
echo "Q16, Find the difference between the largest and smallest element.";
$array = [10, 5, 25, 8, 15];
echo "<pre>";
print_r($array);
echo "</pre>";

$max = 0;
$min =$array[0];
foreach ($array as $value) {
	if($value > $max){
		$max = $value;
	}
	if($value < $min){
		$min = $value;
	}
}
echo "Largest Number $max and Lowest Number $min <br>";
$diff = $max-$min ;
echo "difference : $diff";
?>
