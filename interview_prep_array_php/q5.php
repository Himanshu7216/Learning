<?php  

echo "Q5, Find the average of all elements.";

$array = [12,45,16,65,12,87];
echo "<pre>";
print_r($array);
echo "</pre>";

$count =0 ;
$sum= 0;
 foreach($array as $value){
 	$count++;
 	$sum += $value;
 }
 echo "sum : $sum <br> Count : $count <br>";
 echo "Average : ".$sum/$count;
?>