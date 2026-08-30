<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
 <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js"></script>
</head>
<body>
	<div class="container">
		<h1 class="text-center">Insert data using AJAX PHP and Mysqli</h1><br>
		<div class="col-lg-8 m-auto">
			<form id="myform" action="insert.php" method="post">
				<div class="form-group">
					<label>Username:</label>
					<input type="text" name="username" class="form-control">
				</div>
				<div class="form-group">
					<label>password:</label>
					<input type="text" name="password" class="form-control">
				</div>
				<input type="submit" id="submit" name="submit" class="btn btn-success" value="Submit">
			</form>
		</div>
	</div>






	<div><br><br>
		<h1 class="text-center bg-dark text-white">Display data using AJAX</h1><br>
		<button class="btn btn-warning" id="displaydata">Display data</button>
		<table class="table table-striped table-bordered text-center">
			<thead>
				<th>Id</th>
				<th>Name</th>
				<th>Password</th>
			</thead>
			<tbody id="response">
				<tr>
					<td></td>
				</tr>
			</tbody>
		</table>

	</div>










	<script type="text/javascript">
		$(document).ready(function(){
			let form =$('#myform');

			$('#submit').click(function(){

				$('#submit').click(function(e){
				    e.preventDefault(); 

				    $.ajax({
				        url: 'insert.php',
				        type: 'POST',
				        data: $('#myform').serialize(),
				        success:function(data){
				            console.log(data);
				        }
				    });
				});
			});


			$('#displaydata').click(function(){
				$.ajax({
				url:'displayajax.php',
				type:'POST',

				success:function(responsedata){
					$('#response').html(responsedata);
				}
			})
			})
			










		})


	</script>
</body>
</html>