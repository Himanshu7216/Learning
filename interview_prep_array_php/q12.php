<?php
echo "Q12, Find the first element of an array without using reset() or index 0.";
$array = [30,45,19,65,12,87,16];
echo "<pre>";
print_r($array);
echo "</pre>";

$first_key= array_key_first($array);
echo "First Key : ".$first_key."<br>";
echo "Frist Value :".$array[$first_key];

?>