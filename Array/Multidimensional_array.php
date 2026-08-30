<?php
echo "<h1>=> Multidimensional Arrays:</h1><br>";
echo '<br>';

echo "<h4> examples 1 :</h4>";
//create array
$persons=array(
    array("Niyati",21,"cutie"),			// 0 //	0 1 2
    array("Divya",25,"gorgeous"),		// 1 //	0 1 2
    array("Bharti",24,"sweetheart"),		// 2 //	0 1 2
);

//using for loop
for($i=0;$i<count($persons);$i++){
	for($j=0;$j<count($persons[$i]);$j++){
		echo $persons[$i][$j];
	}
	echo '<br>';
}
echo '<br>';

//using foreach loop 
foreach($persons as $p){
	foreach($p as $value){
		echo $value." ";
	}
	echo '<br>';
}




echo "<h4> examples 2 : key-value pair</h4>";
$contacts = array(
    array(
        "name" => "Mital Thakor",
        "email" => "mital@example.com",
        "phone" => "123-456-7890"
    ),
    array(
        "name" => "Himanshu Thakor",
        "email" => "himanshu@example.com",
        "phone" => "098-765-4321"
    ),
    array(
        "name" => "Jignesh Thakor",
        "email" => "jignesh@example.com",
        "phone" => "111-222-3333"
    )
);


//using for loop
for($i=0;$i<count($contacts);$i++){
	echo "name :".$contacts[$i]['name']."<br>";
	echo "email :".$contacts[$i]['email']."<br>";
	echo "phone :".$contacts[$i]['phone']."<br>";
}
echo '<br><br>';

//using foreach loop
foreach($contacts as $c){
	foreach($c as $value){
		echo $value ." ";
	}
	echo '<br>';
}
echo '<br><br>';
//using foreach loop
 foreach($contacts as $c){
	 echo 'name:'.$c['name'].' | ';
	 echo 'email:'.$c['email'].' | ';
	 echo 'phone:'.$c['phone'].' | ';
	 echo '<br>';
 }
 //using foreach loop in table
 echo "<table border='1' cellpadding='8'>";
 echo "<tr><th>Name</th><th>Email</th><th>Phone</th></tr>";
 foreach($contacts as $value){
		 echo "<tr>";
		 echo "<td>".$value['name']."</td>";
		 echo "<td>".$value['email']."</td>";
		 echo "<td>".$value['phone']."</td>";
		 echo "</tr>";
	 
 }
 echo "</table>";

?>
