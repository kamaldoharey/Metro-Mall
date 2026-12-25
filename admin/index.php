<?php
error_reporting(0);
require_once __DIR__.'/../db.php';
start_secure_session();

$login_error = '';
if (input($_POST, 'login') == "Submit")
{
	$exe = db_query("select sno, upass from admin where uname = ?", array(input($_POST, 'UN')));
	$fetch = mysqli_fetch_assoc($exe);
	if ($fetch && check_password('admin', 'upass', $fetch, input($_POST, 'PW')))
	{
		session_regenerate_id(true);
		$_SESSION["ADMINID"] = $fetch["sno"];
		header('Location: home.php');
		exit;
	}
	$login_error = 'Wrong user name or password';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Metro Mall</title>
	<link rel="stylesheet" href="css/bootstrap-grid.css">
	<link rel="stylesheet" href="css/bootstrap-grid.min.css">
	<link rel="stylesheet" href="css/bootstrap-reboot.css">
	<link rel="stylesheet" href="css/bootstrap-reboot.min.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
	<div class="container-fluid bg-dark text-white">
		<h1>
			<center>Metro Mall Control Panel</center>
		</h1>
	</div>
	<center>
		<h1>HOME</h1>
	</center>
	<center class="text-danger"><?php echo $login_error; ?></center>
	<div class="row">
		<div class="col-md-3"></div>
		<div class="col-md-6">
			<div class="jumbotron">
				<table class="table">
					<form method="post">
						<tr>
							<td>User Name</td>
							<td><input class="form-control" placeholder="User Name" type="text" name="UN" id=""></td>
						</tr>
						<tr>
							<td>Password</td>
							<td><input class="form-control" placeholder="Password" type="password" name="PW" id=""></td>
						</tr>
						<tr>
							<td style="text-align: right;"> <input type="checkbox" name="" id=""> </td>
							<td> Remember Me </td>
						</tr>
						<tr>
							<td colspan="2"><input type="submit" value="Submit" name="login" style="text-align: center;" class="form-control btn-primary"></td>
						</tr>
					</form>
				</table>
			</div>
		</div>
		<div class="col-md-3"></div>
	</div>
	<div class="fixed-bottom bg-dark text-white">
		<h1>
			<center>www.metromall.com</center>
		</h1>
	</div>
</body>
</html>