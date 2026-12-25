<?php
// Sets a WHERE clause and its parameter for the list pages.
$src = "";
$src_params = array();
if (!empty($_POST['Find']) && input($_POST, 'st1') !== '')
{
	$src = " where name like ?";
	$src_params = array('%'.input($_POST, 'st1').'%');
}
?>
<center>
	<table class="table jumbotron bg-dark">
		<form method="post">
			<tr>
				<td><input class="form-control" type="text" name="st1" placeholder="Search"></td>
				<td><input class="form-control btn-primary" type="submit" name="Find" value="Find" id=""></td>
			</tr>
		</form>
	</table>
</center>