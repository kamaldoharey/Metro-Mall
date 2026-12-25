<?php include'header.php'; ?>
<?php include'session.php'; ?>
<div class="container">
	<div class="row">
		<div class="col-md-3"></div>
		<div class="col-md-6 jumbotron">
			<center>
				<h1>Add Category</h1>
			</center>
			<table class="table">
				<form method="post" enctype="multipart/form-data">
					<?php
					$exe = db_query("select * from cat where sno = ?", array(input($_GET, 'did')));
					$fetch=mysqli_fetch_array($exe);
                    // file upload code
                    // co2  is for file upload
					$name = upload_image('co2', __DIR__.'/../images/cat');
                    // code end here
					if ($_POST['submit']=="Submit") {
						
						if ($_GET['did']=="")
						{
							
							db_query("insert into cat(name,image,status) values(?,?,?)",
								array(input($_POST, 'co1'), $name, input($_POST, 'catradio')));
						}
						
						else
						{
							db_query("UPDATE cat SET name = ?, image = IF(? = '', image, ?), status = ? WHERE sno = ?",
								array(input($_POST, 'co1'), $name, $name, input($_POST, 'catradio'), input($_GET, 'did')));
						}
					}
					?>
					<tr>
						<td>Category Title </td>
						<td><input class="form-control" placeholder="Category Title" type="text" name="co1" value="<?php echo $fetch['name'] ?>"></td>
					</tr>
					<tr>
						<td>Category Image :</td>
						<td><input class="form-control" type="file" name="co2" ></td>
					</tr>
					<tr>
						<td>Status :</td>
						<td>
							Enable <input type="radio" name="catradio" value="1" >
							Disable <input type="radio" name="catradio" value="0" >
						</td>
					</tr>
					<tr>
						<?php if ($_GET['did']!="")  { ?>
							<img class="img-thumbnail" src="../images/cat/<?php echo $fetch['image'] ?> " alt="" >
						<?php } ?>
					</tr>
					<tr>
						<td colspan="2"><input class="btn-primary form-control" type="submit" name="submit" value="Submit"></td>
					</tr>
				</form>
			</table>
		</div>
		<div class="col-md-3"></div>
	</div>
</div>
<?php include'footer.php'; ?>