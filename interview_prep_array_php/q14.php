<?php
echo "Q14, Replace a specific value in an array.Replace 19 with 20.";
$array = [30,45,19,65,12,87,19];
echo "<pre>";
print_r($array);
echo "</pre>";

foreach ($array as $key => $value) {
	if($value==19 ){
		$array[$key] = 20;
	}
}

print_r($array);
?>