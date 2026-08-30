<?php
echo "Q2, Print all elements with their indexes.";
$array = [12,45,16,65,12,87];
echo "<pre>";
print_r($array);
echo "</pre>";

foreach($array as $key => $value){
	echo "Key :$key & Value :$value <br>";
}

?>