<?php
echo "Q30, Find the missing number from an array containing numbers from 1 to N.";
$array = [1,2,3,4,6];
echo "<pre>";
print_r($array);
echo "</pre>";
$i=0;
foreach($array as $value){
	
	$i++;
	if($value != $i){
		echo "Missing Number : $i";
		break;
	}
}

?>

