<?php
echo "Q27, Find all duplicate elements in an array.";
$array = [10,20,30,40,50,40,30,20,5];
echo "<pre>";
print_r($array);
echo "</pre>";

$duplicate = [];
$newArray=[];

foreach ($array as $value) {
	if(in_array($value,$newArray)){
		if(!in_array($value,$duplicate)){
			$duplicate[] = $value;
		}
;	}else{
		$newArray[] = $value;
	}
}
print_r($duplicate);
?>

