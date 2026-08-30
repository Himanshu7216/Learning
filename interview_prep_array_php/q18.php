
<?php
echo "Q18, Find the sum of elements at even indexes.";
$array = [10, 5, 25, 8, 15,4,26,9];
echo "<pre>";
print_r($array);
echo "</pre>";

$sum=0;
foreach ($array as $value) {
	if($value % 2 == 0){
		$sum += $value;
	}
}
echo "Sum of even numbers : $sum";

?>
