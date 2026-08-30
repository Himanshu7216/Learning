<?php
echo "Q7, Count how many even or odd numbers are present in an array.";
$array = [30,45,16,65,12,87,16];
echo "<pre>";
print_r($array);
echo "</pre>";

$evenNumbers=[];
$oddNumbers=[];
foreach ($array as $value) {
	if($value % 2 == 0){
		$evenNumbers[] = $value;
	}else{
		$oddNumbers[] = $value;
	}
}

echo "Total Even Numbers : ".count($evenNumbers)."<br>";
print_r($evenNumbers);
echo "<br>";

echo "Total Odd Numbers : ".count($oddNumbers)."<br>";
print_r($oddNumbers);
?>