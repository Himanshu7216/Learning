<?php
echo "<h1>=> Indexed (Numerical) Arrays:</h1><br>";
echo '<br>';
//create array
$cars= array('Volvo','BMW','Toyota','Tata');

$bikes[0]='Hero';
$bikes[1]='Honda';
$bikes[2]='Bajaj';
$bikes[3]='Pulsur';
$bikes[4]='Yamaha';

$length= count($cars);






echo '-> Print Array Cars using loops or function <br><br>';
//print using for loop
for($i=0;$i<$length;$i++){
	echo $cars[$i]."<br>";
}
echo '<br>';




//print using while loop
$j=0;
while($j<$length){
	echo $cars[$j]." , ";
	$j++;
}
echo '<br><br>';





//print using do-while loop
$k=0;
do{
	echo $cars[$k]."<br>";
	$k++;
}while($k<$length);
	
echo '<br><br>';




//print using foreach loop
foreach($cars as $value){
	echo $value." ";
}
echo '<br><br>';




//print using print_r function
print_r($cars);
echo '<br><br>';





echo '-> Print Array Bikes using loops or isset() function <br><br>';

//while loop
$a=0;
while(isset($bikes[$a])){
	echo $bikes[$a] ."<br>";
	$a++;
}

?>