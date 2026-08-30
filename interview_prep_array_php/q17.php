
<?php
echo "Q17, Print the elements at even indexes of an array.";
$array = [10, 5, 25, 8, 15,4,26,90];
echo "<pre>";
print_r($array);
echo "</pre>";

foreach ($array as $key => $value) {
	if($key % 2 == 0){
		echo "Even indexs value : $value <br>";
	}
}

?>
