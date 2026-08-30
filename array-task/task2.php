<?php
$subjects=array(
	array('Maths',64),
	array('Science',72),
	array('English',84),
	array('Hindi',86),
	array('Gujarati',79),
	array('Social Science',72)
);

foreach($subjects as $value){
	echo "<pre>";
	echo  $value[0]." : ". $value[1]."<br>";
	echo "</pre>";
}
echo "<br><br>";


//add 2 subjects
$subjects[]=['Computer',68];
$subjects[]=['Sanscrit',60];

foreach($subjects as $value){
	
	echo  $value[0]." : ". $value[1]."<br>";
	
}

echo "<br><br>";

//sum of obtain marks
$total =0;
foreach($subjects as $s){
     $total += $s[1];
}

echo "Total Marks = ".$total;
echo "<br><br>";



$a=100;

$subjects[0][1]=100;


foreach($subjects as $value){
	echo $value[0]." : ". $value[1]."<br>";
}
echo "<br><br>";
echo "<br><br>";






?>