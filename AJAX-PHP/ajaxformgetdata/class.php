<?php
	$conn = mysqli_connect('localhost',
	'root','','formdb');

	$nameid=$_POST['datapost'];

	$sql="SELECT * FROM classes WHERE mid = '$nameid'";
	$result=mysqli_query($conn,$sql);

	while($row=mysqli_fetch_array($result)){
		?>
		<option><?php echo $row['class']; ?></option>
	<?php
	}
?>