<?php
echo "Q29, Find the first non-repeating element in an array.";
$array = [10,20,30,40,50,40,30,20,10];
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

foreach ($array as $value) {
	if($frequency[$value] == 1){
		echo $value;
		break;
	}
}
?>