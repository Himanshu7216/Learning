<?php
echo '<h1>Array Functions</h1>';
echo '<br><br>';

$city=['Vadodara','Ahemdabad','Surat','Aanand','Dahod','Nadiyad'];
foreach($city as $a){
	echo $a ." , ";
}
echo '<br><br>';

$sorted=sort($city);	//Assending Order
echo '<h4>Assending Order :</h4> ';
print_r($city);
echo '<br><br>';


$rsorted=rsort($city);  //Decending Order
echo ' <h4>Decending Order :</h4>';
print_r($city);
echo '<br><br>';

//Syntax : array_push(array, value1, value2, ...); 
array_push($city,'Valsad','Bharuch'); 	//push elements in array in last
echo ' <h4>array_push() :</h4>';
print_r($city);
echo '<br><br>';

//Syntax : array_pop(array); 
array_pop($city); 	//deletes the last element of an array.
echo ' <h4>array_pop() :</h4>';
print_r($city);
echo '<br><br>';

array_reverse($city); 	//reverse order.
echo ' <h4>array_reverse() :</h4>';
print_r($city);
echo '<br><br>';

	
//Syntax: array_replace(array1, array2, array3, ...); 
echo ' <h4>array_replace() :</h4>';	//replace array
$name1=array('ridhi','Stuti','Vandana','Priyanshi');
$name2=array('ronak','Krinal','Shikha','kunj');

$replaced_array=array_replace($name1,$name2);
print_r($replaced_array);
echo '<br><br>';


echo ' <h4>array_shift() :</h4>';
$shifted=array_shift($name1); 		//removes the first element from an array
print_r($name1);
echo '<br><br>';


echo ' <h4>array_unshift() :</h4>';
array_unshift($name1,'Nidhi','Dhruvi'); 		//add the first element in an array
print_r($name1);
echo '<br><br>';

//Syntax : array_slice(array, start, length); 
echo ' <h4>array_slice() :</h4>';	//returns selected parts of an array. 
$slice=array_slice($name1,0,2);
print_r($slice);
echo '<br><br>';

//Syntax :array_splice(array, start, length, array) 
echo ' <h4>array_splice() :</h4>';		//removes selected elements from an array and replaces it with new elements
array_splice($name1,2,2,$name2);
print_r($name1);
echo '<br><br>';


echo ' <h4>array_search() :</h4>';
print_r($city);	
$s=array_search('Aanand',$city);
echo $s;
echo '<br><br>';

echo ' <h4>array_intersect() :</h4>';	//compares two arrays and returns the matches
$car1=array("Volvo"=>"XC90","BMW"=>"X5","Toyota"=>"Fortuner");
$car2=array("Honda"=>"CRV","BMW"=>"X5","Hyundai"=>"Tucson","Toyota"=>"Fortuner");

$cars=array_intersect($car1,$car2);
print_r($cars);		//returns the common values in two arrays
echo '<br><br>';

//merge two arrays
echo ' <h4>Array Merge :</h4>';
$merged=array_merge($car1,$car2);	
print_r($merged);
echo '<br><br>';


echo ' <h4>in_array() :</h4>';	//checks if a value exists in an array
if(in_array("Krinal",$name2)){
	echo "Found";
}else{
	echo "Not Found";
}
echo '<br><br>';


echo ' <h4>array_unique() :</h4>'; 	//remove duplicate values
$number=array(1,2,2,3,4,5,5,6,2,8,7,9,9,10);
$uniqueNumber=array_unique($number);
print_r($uniqueNumber);
echo '<br><br>';


echo "<h4>unset() :</h4>";
$color=['red','blue','pink','purple','black'];
unset($color[0],$color[1],$color[2]);
print_r($color);

?>