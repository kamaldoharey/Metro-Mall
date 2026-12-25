<?php include'header.php'; ?>
<?php include'session.php'; ?>

<?php
    $dir = __DIR__.'/../images/product';
    $name1 = upload_image('im1', $dir);
    $name2 = upload_image('im2', $dir);
    $name3 = upload_image('im3', $dir);
    $name4 = upload_image('im4', $dir);
 ?>

<?php 
if (input($_POST, 'submit') == "Submit")
{
    $text = array();
    foreach (array('name', 'cat', 'subcat', 'code', 'for1', 'mrp', 'dmrp') as $key) {
        $text[] = input($_POST, $key);
    }
    $rest = array(input($_POST, 'about'), input($_POST, 'status'), input($_POST, 'latest'));

    if (input($_GET, 'did') == "")
    {
        db_query("INSERT INTO product(name, cat, subcat, procode, fo, mrp, dismrp, i1, i2, i3, i4, about, status, lat)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            array_merge($text, array($name1, $name2, $name3, $name4), $rest));
    }
    else
    {
        // An image column keeps its old value when no new file is chosen.
        db_query("UPDATE product SET name=?, cat=?, subcat=?, procode=?, fo=?, mrp=?, dismrp=?,
            i1=IF(?='', i1, ?), i2=IF(?='', i2, ?), i3=IF(?='', i3, ?), i4=IF(?='', i4, ?),
            about=?, status=?, lat=? WHERE sno=?",
            array_merge($text,
                array($name1, $name1, $name2, $name2, $name3, $name3, $name4, $name4),
                $rest, array(input($_GET, 'did'))));
    }
}
?>
<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6 jumbotron">
            <center>
            <h1>Add Product</h1>
            </center>
            <table class="table">
                <form method="post" enctype="multipart/form-data">
                    <tr>
                        <td>Product Name </td>
                        <td><input class="form-control" type="text" name="name"  placeholder="Product Name"></td>
                    </tr>
                    <tr>
                        <td>Category </td>
                        <td>
                            <select class="form-control" name="cat" >
                                <?php
                                $sel = "Select name from cat";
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
                        <td>Sub-category </td>
                        <td>
                            <select class="form-control" name="subcat" >
                                <?php
                                $sel = "Select name from subcat";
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
                        <td>Product Code </td>
                        <td><input class="form-control" type="text" name="code"  placeholder="Product Code"></td>
                    </tr>
                    <tr>
                        <td>For</td>
                        <td>
                            <select class="form-control" name="for1" >
                                <option value="All">All</option>
                                <option value="Man">Man</option>
                                <option value="Woman">Woman</option>
                                <option value="Kids">Kids</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Mrp Price </td>
                        <td><input class="form-control" type="text" name="mrp"  placeholder="MRP Price"></td>
                    </tr>
                    <tr>
                        <td>Discounted Price </td>
                        <td><input class="form-control" type="text" name="dmrp"  placeholder="Discounted Price "></td>
                    </tr>
                    <tr>
                        <td>Image 1</td>
                        <td><input class="form-control" type="file" name="im1" ></td>
                    </tr>
                    <tr>
                        <td>Image 2</td>
                        <td><input class="form-control" type="file" name="im2" ></td>
                    </tr>
                    <tr>
                        <td>Image 3</td>
                        <td><input class="form-control" type="file" name="im3" ></td>
                    </tr>
                    <tr>
                        <td>Image 4</td>
                        <td><input class="form-control" type="file" name="im4" ></td>
                    </tr>
                    <tr>
                        <td>About Product</td>
                        <td><input class="form-control" type="text" name="about"  placeholder="About Product"></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>
                            Enable <input type="radio" name="status" value="1" >
                            Disable <input type="radio" name="status" value="0" >
                        </td>
                    </tr>
                    <tr>
                        <td>Latest </td>
                        <td>
                            Enable <input type="radio" name="latest" value="1"> Disable <input type="radio" name="latest" value="0">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2"><input class="form-control btn-primary" type="submit" value="Submit" name="submit" ></td>
                    </tr>
                </form>
            </table>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>
<?php include'footer.php'; ?>