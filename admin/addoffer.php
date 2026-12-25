<?php include'header.php'; ?>
    <?php include'session.php'; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6 jumbotron">
                <table class="table">
                    <?php
                    $exe = db_query("select * from offer where sno = ?", array(input($_GET, 'did')));
                    $fetch=mysqli_fetch_array($exe);
                // file upload code start here
                    $name = upload_image('co3', __DIR__.'/../images/offer');
                // file upload code end here
                    if($_POST['submit']=="Submit")
                    {
                        if ($_GET['did']=="")
                        {
                            db_query("INSERT INTO offer(name, offerdec, image, status) VALUES (?,?,?,?)",
                                array(input($_POST, 'co1'), input($_POST, 'co2'), $name, input($_POST, 'co4')));
                        }
                        else
                        {
                            db_query("UPDATE offer SET name = ?, offerdec = ?, image = IF(? = '', image, ?), status = ? WHERE sno = ?",
                                array(input($_POST, 'co1'), input($_POST, 'co2'), $name, $name, input($_POST, 'co4'), input($_GET, 'did')));
                        }
                    }
                    ?>
                    <form method="post" enctype="multipart/form-data">
                        <center>
                            <h1>Add Offer</h1>
                        </center>
                        <tr>
                            <td>Offer Title</td>
                            <td><input class="form-control" placeholder="Offer Title" type="text" name="co1" value="<?php echo $fetch['name'] ?>" id=""></td>
                        </tr>
                        <tr>
                            <td>Offer Description</td>
                            <td><input class="form-control" placeholder="Offer Description" type="text" name="co2" id="" value="<?php echo $fetch['offerdec'] ?>"></td>
                        </tr>
                        <tr>
                            <td>Offer Image</td>
                            <td><input class="form-control" type="file" name="co3" id=""></td>
                        </tr>
                        <tr>
                            <?php if ($_GET['did']!="") {
                                ?>
                                <img class="img-thumbnail" src="../images/offer/<?php echo $fetch['image']; ?>" alt="">
                            <?php }  ?>
                        </tr>
                        <tr>
                            <td>Status</td>
                            <td>
                                Enable <input value="1" type="radio" name="co4" id=""> Disable <input value="0" type="radio" name="co3" id="">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;" colspan="2">
                                <input class="btn-primary form-control" type="submit" value="Submit" name="submit" id=""></td>
                            </tr>
                        </form>
                    </table>
                </div>
                <div class="col-md-3"></div>
            </div>
        </div>
        <?php include'footer.php'; ?>