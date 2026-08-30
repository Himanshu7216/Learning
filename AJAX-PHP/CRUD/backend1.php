<?php
$conn = mysqli_connect('localhost','root','','himanshudb');

if (isset($_POST['action']) && $_POST['action'] == 'insert') {

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $email     = $_POST['email'];
    $mobile    = $_POST['mobile'];

    $errors = [];

	$photoPath = null;

	if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {

		$uploadDir = 'uploads/';

		if (!is_dir($uploadDir)) {
			mkdir($uploadDir, 0777, true);
		}

		$extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

		$fileName = time() . '_' . uniqid() . '.' . $extension;

		$targetFile = $uploadDir . $fileName;

		if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
			$photoPath = $targetFile;
		}
	}

    //check email
    $emailcheck = "SELECT id FROM students 
                   WHERE email='$email'";
    $emailresult = mysqli_query($conn,$emailcheck);

    if (mysqli_num_rows($emailresult) > 0) {
    	$errors['email']='Email already exists';
    }

    //check mobile
    $mobilecheck = "SELECT id FROM students WHERE  mobile='$mobile'";
    $mobileresult = mysqli_query($conn,$mobilecheck);

    if (mysqli_num_rows($mobileresult) > 0) {
        $errors['mobile']='mobile number already exists';
    }

    //if error found then stop insert
    if(!empty($errors)){
    	
    	echo json_encode([
            "status"=>"error",
            "message"=>$errors
        ]);
        exit;
    }


    //insert record
    $sql = "INSERT INTO students (firstname,lastname,email,mobile,photo) 
	VALUES ('$firstname','$lastname','$email','$mobile','$photoPath')";

    if (mysqli_query($conn,$sql)) {
        echo json_encode([
            "status"=>"success",
            "message"=>"Record inserted successfully"
        ]);
        exit();
    }
}

//json_encode : convert php array/object into json string

//show records in table
if (isset($_POST['readrecord'])) {
	$data = '<table class="table table-bordered table-striped">
				<tr>
					<th>Id</th>
					<th>First Name</th>
					<th>Last name</th>
					<th>Email Address</th>
					<th>Mobile Number</th>
					<th>Photo</th>
					<th>Edit Action</th>
					<th>Delete Action</th>
				</tr>';

	$displayquery = 'SELECT * FROM students';
	$result = mysqli_query($conn, $displayquery);

	if (mysqli_num_rows($result) > 0) {
		$number = 1;
		while ($row = mysqli_fetch_assoc($result)) {
			$data .= "<tr>
			  <td>" . $number . "</td>
			  <td>" . $row['firstname'] . "</td>
			  <td>" . $row['lastname'] . "</td>
			  <td>" . $row['email'] . "</td>
			  <td>" . $row['mobile'] . "</td>
			  <td>";

				if (!empty($row['photo']) && file_exists($row['photo'])) {
					$data .= "<img src='" . $row['photo'] . "' 
								width='70' height='70' 
								style='object-fit:cover;'>";
				} else {
					$data .= "No Photo";
				}

				$data .= "</td>
			  <td>
			    <button class='btn btn-warning' onclick='GetUserDetail(" . $row['id'] . ")'>Edit</button>
			  </td>
			  <td>
			    <button class='btn btn-danger' onclick='DeleteUser(" . $row['id'] . ")'>Delete</button>
			  </td>
			</tr>";

			$number++;
		}
	}

	$data .= '</table>';
	echo $data;
}




//delete user records
if (isset($_POST['deleteid'])) {
	$userid = $_POST['deleteid'];

	$deletequery = "DELETE FROM students WHERE id = '$userid' ";
	mysqli_query($conn, $deletequery);
}




//get user id for update
if(isset($_POST['id']) && isset($_POST['id']) !==""){
	$id=$_POST['id'];
	$query ="SELECT * FROM students WHERE id = '$id'";
	$result=mysqli_query($conn,$query);

	$response = array();

	if(mysqli_num_rows($result)>0){
		while($row=mysqli_fetch_assoc($result)){
			$response = $row;
		}
	}else{
		$response['status']= 200;
		$response['message'] = 'Data Not Found';
	}

	echo json_encode($response);
}


//update record
if(isset($_POST['hidden_user_idupd'])){
	$hidden_user_idupd=$_POST['hidden_user_idupd'];
	$firstnameupd=$_POST['firstnameupd'];
	$lastnameupd=$_POST['lastnameupd'];
	$emailupd=$_POST['emailupd'];
	$mobileupd=$_POST['mobileupd'];
	$photoUpdate = "";

	if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {

		$uploadDir = 'uploads/';

		if (!is_dir($uploadDir)) {
			mkdir($uploadDir, 0777, true);
		}

		$extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

		$fileName = time() . '_' . uniqid() . '.' . $extension;

		$targetFile = $uploadDir . $fileName;

		if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {

			$photoUpdate = ", photo='$targetFile'";
		}
	}

	$query = "UPDATE students SET 
			firstname='$firstnameupd',
			lastname='$lastnameupd',
			email='$emailupd',
			mobile='$mobileupd'
			$photoUpdate
			WHERE id='$hidden_user_idupd'";
		$result= mysqli_query($conn,$query);
}
?>


