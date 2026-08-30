<?php

echo "Q22, Swap the first and last elements of an array.";
$array = [10,20,30,40,50,40,30,20,5];
echo "<pre>";
print_r($array);
echo "</pre>";

$first = $array[0];
echo "First value $first <br>";

$i = count($array)-1;
$last =$array[$i];
echo "Last value $last <br>";

$array[$i] = $first;
$array[0] = $last;

print_r($array);
?>