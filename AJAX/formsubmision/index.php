<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Form submision</title>
	<script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
 <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js"></script>
</head>
<body>
	<div class="container">
		<div class="row">
			<div class="col-lg-12"><br>
				<h3 class="text-center text-success">AJAX Asynchronous Javascript And XML.</h3>

				<form>
					<div class="form-group">
						<label for="user">Username:</label>
						<input type="text" id="user" class="form-control" name="">
					</div><br>
					<div class="form-group">
						<label for="pwd">Password:</label>
						<input type="text" id="pwd" class="form-control" name="">
					</div><br>
					<div class="form-group">
						<label for="">Choose State:</label>
						<select class="form-control" onchange="myfun(this.value)">
							<option>Select State</option>
							<option>Gujarat</option>
							<option>Rajasthan</option>
							<option>Panjab</option>
						</select>
					</div><br>
					<div class="form-group">
						<label for="">Choose City:</label>
						<select class="form-control" id="city">
							<option>Select City</option>
							
						</select>
					</div><br>
					<button class="btn btn-success" type="submit">Submit</button>
				</form>
			</div>
		</div>
	</div>

	<script type="text/javascript">
		function myfun(data){
			let req =new XMLHttpRequest();
			req.open('GET','http://localhost/himanshu/AJAX/formsubmision/response.php?datavalue='+data,true);
			req.send();

			req.onreadystatechange =function(){
				if(req.readyState==4 && req.status ==200){
					document.getElementById('city').innerHTML = req.responseText;
				}
			}
		}
	</script>
</body>
</html>