<?php
echo '<h1>Array Functions</h1>';


echo "<h4> array_combine() :</h4>";
$name=array('Himanshu','Milan','Niraj');
$age=array(23,22,22);

$combine=array_combine($name,$age); // it will combine two array key value pair
print_r($combine);
echo '<br><br>';


echo "<h4> array_map() :</h4>";
echo "<h6> Example 1 : multiply each elements of array </h6>";
$arr=[1,2,3,4,5];

print_r(array_map(function($n){
	return $n*2;
},$arr));
 
 
 
 
 
 
echo "<h6> Example 2 : find squre root of each elements of array </h6>";
function myfunction($n){
	return $sqrt= sqrt($n);
}

print_r(array_map('myFunction',$arr));




echo "<h6> Example 3 : Convert Names to Uppercase </h6>";
print_r(array_map('strtoupper',$name));


 echo "<h4> compact() :</h4>";
 $fname='himanshu';
 $lname='thakor';
 $age=22;
 
 function hello(){
	 echo "hello coder..";
 }
 
 $result=compact('fname','lname','age');
print_r($result);

echo "<h4> array_filter() :</h4>";
//array_filter() is used to remove unwanted values from an array.
function odd($var){
	return $var &1;
}
function even($var){
	return !($var &1);
}
$array1=['a'=>0,'b'=>1,'c'=>2,'d'=>3,'e'=>4,'f'=>5];
$array2=[6,7,8,9,10];
print_r(array_filter(($array1 + $array2),'even'));


?>