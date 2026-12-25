<?php include 'header.php'; ?>
<?php
$message = '';
if (input($_POST, 'submit') == "Submit")
{
	$name = trim(input($_POST, 'name'));
	$password = input($_POST, 'password');
	$dob = input($_POST, 'bod');

	if ($name === '' || $password === '')
	{
		$message = 'Name and password are required.';
	}
	else if (mysqli_num_rows(db_query("select sno from regis where name = ?", array($name))) > 0)
	{
		$message = 'That name is already registered. Please choose another.';
	}
	else
	{
		$photo = upload_image('photo', __DIR__.'/images/user');
		if ($photo === '')
		{
			$message = 'Please upload a JPG, PNG or GIF photo.';
		}
		else
		{
			db_query("INSERT INTO regis(name, gender, dob, address, state, check1, phone, email, photo, password)
				VALUES (?,?,?,?,?,?,?,?,?,?)", array(
				$name,
				input($_POST, 'gender'),
				$dob === '' ? null : $dob,
				input($_POST, 'address'),
				input($_POST, 'state'),
				input($_POST, 'check'),
				input($_POST, 'phone'),
				input($_POST, 'email'),
				$photo,
				password_hash($password, PASSWORD_DEFAULT)));
			$message = 'Registration successful. You can now log in.';
		}
	}
}
?>
<div class="row">
	<div class="col-md-2"></div>
	<div class="col-md-8 jumbotron regoo">
		<center><h1>Registration</h1></center>
		<center><b><?php echo $message; ?></b></center>
		<table class="table">
			<form method="post" enctype="multipart/form-data">
				<tr>
					<td>Name</td>
					<td><input type="text" required placeholder="Name" name="name" required class="form-control"></td>
				</tr>
				<tr>
					<td>Gender</td>
					<td>
						Male <input  type="radio" name="gender" value="1" >
						Female <input  type="radio" name="gender" value="2" >
					</td>
				</tr>
				<tr>
					<td>Birthdate</td>
					<td><input required class="input-group date" required  type="date" class="form-control" name="bod"  ></td>
				</tr>
				<tr>
					<td>Address</td>
					<td><textarea required placeholder="Address" class="form-control" name="address"  cols="30" rows="10" required></textarea></td>
				</tr>
				<tr>
					<td>State</td>
					<td><input required type="text" name="state" ></td>
				</tr>
				<tr>
					<td>Qualification</td>
					<td>
						10th<input type="checkbox" name="check" value="10" >
						12th<input type="checkbox" name="check" value="12" >
						Graduated<input type="checkbox" name="check" value="15" >
					</td>
				</tr>
				<tr>
					<td>Phone No.</td>
					<td><input required placeholder="Phone no" type="number" required class="form-control" name="phone" ></td>
				</tr>
				<tr>
					<td>Email ID</td>
					<td><input required placeholder="Email Address" type="Email" required class="form-control" name="email" ></td>
				</tr>
				<tr>
					<td>Upload Photo</td>
					<td><input required  type="file" class="form-control" name="photo" ></td>
				</tr>
				<tr>
					<td>Enter Password</td>
					<td><input required placeholder="Password" type="password" required class="form-control" name="password" ></td>
				</tr>
				<tr>
					<td colspan="2">
						<input class="form-control btn" type="submit" name="submit" value="Submit" >
					</td>
				</tr>
			</form>
		</table>
	</div>
	<div class="col-md-2"></div>
</div>
<?php include 'footer.php'; ?>