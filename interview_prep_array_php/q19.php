
<?php
echo "Q19, Print all elements greater than the average of the array.";
$array = [10, 20,30,40,50];
echo "<pre>";
print_r($array);
echo "</pre>";

$sum=0;
$count=0;
foreach ($array as $value) {
		$sum += $value;
		$count++;
}
$average = $sum/$count;
$newArray =[];
foreach($array as $value){
	if($value > $average){
		$newArray[] = $value;
	}
}

echo "Average : $average <br> greater than the average : ";
print_r($newArray);
?>
