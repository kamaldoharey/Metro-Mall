<?php include'header.php'; ?>
<?php include'session.php'; ?>
<?php
$exe_sub_cat = db_query("select * from subcat where sno = ?", array(input($_GET, 'did')));
$fetch_sub_cat = mysqli_fetch_array($exe_sub_cat);
?>
<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6 jumbotron">
            <?php
            // file upload code
            // sub_cat_img  is for file upload
            $name = upload_image('sub_cat_img', __DIR__.'/../images/sub cat');
            // code end here
            if ($_POST['submit']=="Submit")
            {
                if ($_GET['did']=="")
                {
                    db_query("insert into subcat(cat,name,image,status) values(?,?,?,?)",
                        array(input($_POST, 'obj'), input($_POST, 'sub_cat'), $name, input($_POST, 'subradio')));
                }
                else
                {
                    db_query("UPDATE subcat SET cat = ?, name = ?, image = IF(? = '', image, ?), status = ? WHERE sno = ?",
                        array(input($_POST, 'obj'), input($_POST, 'sub_cat'), $name, $name, input($_POST, 'subradio'), input($_GET, 'did')));
                }
            }
            ?>
            <center>
                <h1>Add Sub-Category</h1>
            </center>
            <form method="post" enctype="multipart/form-data">
                <table class="table">
                    <tr>
                        <td>Category Title </td>
                        <td>
                            <select class="form-control" name="obj">
                                <?php
                                $sel = "Select * from cat";
                                $q=db_query($sel);
                                while($fetch=mysqli_fetch_array($q))
                                {
                                    ?>
                                    <option value="<?php echo $fetch['name']; ?>"><?php echo $fetch['name']; ?></option>
                                <?php } ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <?php if ($_GET['did']!="") {
                            ?>
                            <img class="img-thumbnail" src="../images/sub cat/<?php echo $fetch_sub_cat['image']; ?>" alt="">
                        <?php }  ?>
                    </tr>
                    <tr>
                        <td>Sub Category </td>
                        <td><input class="form-control" placeholder="Sub-Category" type="text" value="<?php echo $fetch_sub_cat['name']?>" name="sub_cat" ></td>
                    </tr>
                    <tr>
                        <td>Category Image </td>
                        <td><input class="form-control" type="file" name="sub_cat_img" ></td>
                    </tr>
                    <tr>
                        <td>Status </td>
                        <td>
                            Enable <input type="radio" value="1" name="subradio" >
                            Disable <input type="radio" value="0" name="subradio" >
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align center;" colspan="2"><input class="btn-primary form-control" type="submit" name="submit" value="Submit"></td>
                    </tr>
                </table>
            </form>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>
<?php include'footer.php'; ?>