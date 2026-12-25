<?php include'header.php' ?>
<div class="row prodpage" >
	<div class="col-md-9 ho56">
		<h1>Category</h1>
		<?php
		$s1=1;
		$selp = "select * from cat";
		$exe = mysql_query($selp);
		while ($fetchp=mysql_fetch_array($exe)) {
			?>
			<a href="subcategory.php?catname=<?php echo $fetchp['name'];?>"
				onMouseMove="highlightName(<?php echo $s1 ?>)" onMouseOut="unhighlightName(<?php echo $s1 ?>)"
				>
				<img 
				class="ho5"
				id="tab-<?php echo $s1 ?>"
				src="images/cat/<?php echo $fetchp['image'] ?> " 
				alt="error" width="150" height="150" > 
			</a>
			<?php $s1++; } ?>
		</div>
		<div class="col-md-3">
			<?php
			$s2=1;
			$selp = "select * from cat";
			$exe = mysql_query($selp);
			while ($fetchp=mysql_fetch_array($exe)) {
				?>
				<a id="evof<?php echo $s2 ?>" style="margin-top: 5px;" 
					class="btn-white form-control" 
					onMouseMove="dimImage(<?php echo $s2 ?>)" onMouseOut="undimImage(<?php echo $s2 ?>)"
					href="subcategory.php?catname=<?php echo $fetchp['name'];?>"  > 
					<?php echo $fetchp['name'] ?>
				</a>
				<?php $s2++; } ?>
			</div>
		</div>
		<?php include'footer.php' ?>