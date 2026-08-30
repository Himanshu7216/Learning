<?php
$data=$_GET['datavalue'];

$a=array('bhangadh','patiyala');
$b=array('Pokhran','jesalmer');
$c=array('surat','vadodara');

if($data == 'Gujarat'){
	foreach($c as $value){
		echo "<option>$value</option>";
	}
}else if($data == 'Rajasthan'){
	foreach($b as $value){
		echo "<option>$value</option>";
	}
}else if($data == 'Panjab'){
	foreach($a as $value){
		echo "<option>$value</option>";
	}
}


?>