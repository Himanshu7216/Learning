<?php
echo 'Q1, Print all elements of an array using a foreach loop.<br>';
$array = [12,45,16,65,12,87];
echo "<pre>";
print_r($array);
echo "</pre>";
$i=0;
foreach ($array as $value) {
	echo "index $i :".$value."<br>";
	$i++;
}

?>