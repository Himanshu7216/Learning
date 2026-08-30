<?php
echo "Q28, Find the frequency of each element without using array_count_values().";
$array = [10,20,10,30,50,40,30,20,10];
echo "<pre>";
print_r($array);
echo "</pre>";

$frequency = [];
foreach($array as $value){
	if (isset($frequency[$value])) {
        $frequency[$value]++;
    } else {
        $frequency[$value] = 1;
    }
}
print_r($frequency);
?>

