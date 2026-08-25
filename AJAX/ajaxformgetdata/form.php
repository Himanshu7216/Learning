<?php
	$conn = mysqli_connect('localhost','root','','formdb');
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>php form</title>
	<script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
 <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js"></script>
</head>
<body>
	<div class="container col-lg-6">
	<h2 class="text-center text-danger">Get data from database </h2>
	<form>
		Username : <input type="text" class="form-control"><br>
		Password : <input type="text" class="form-control"><br>
		Degree : <select class="form-control" onchange="myfun(this.value)">
				<option>Select anyone</option>
				<?php
					$sql='SELECT * FROM degree';
					$result= mysqli_query($conn,$sql);

					while($row=mysqli_fetch_array($result)){
					?>
						<option value="<?php echo $row['mid']; ?>"><?php echo $row['degree']; ?></option>
				<?php
					}
				?>
				</select><br>



		Class :<select class="form-control" id="getdata">
			<option>choose anyone</option>

		</select><br>
		<button class="btn btn-primary form-control text-center">Submit</button>
	</form>
</div>
<script type="text/javascript">
	function myfun(datavalue){
		$.ajax({
			url:'class.php',
			type:'POST',
			data:{datapost : datavalue },

			success:function(result){
				$('#getdata').html(result);
			}
		})
	}
</script>
</body>
</html>
