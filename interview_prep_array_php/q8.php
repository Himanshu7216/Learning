<?php
echo "Q8, Find whether a particular number exists in an array without using in_array().";
$array = [30,45,16,65,12,87,16];
echo "<pre>";
print_r($array);
echo "</pre>";

$number = 65;
echo "i want to find number 65 <br>";
foreach ($array as $value) {
	echo "number $value <br>";
	if($number == $value){
		echo "number found <br>";
		break;
	}
}

?>