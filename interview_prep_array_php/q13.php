<?php
echo "Q14, Find the last element of an array without using end() or array_pop().";
$array = [30,45,19,65,12,87,16];
echo "<pre>";
print_r($array);
echo "</pre>";

$last_key= array_key_last($array);
echo "Last key : $last_key <br>";
echo "Last Element : $array[$last_key]";

?>