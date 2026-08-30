<?php
echo "Q9, Count how many times a particular number occurs. (search = 10)";
$array = [10, 20, 10, 30, 10, 40];
$search = 10;

echo "<br>";
$count =0;
foreach ($array as $value) {
	if($value == $search){
		$count++;
	}
}
echo "10 Found $count times";

?>