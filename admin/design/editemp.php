<?php
$id=$_GET['id'];
$select="SELECT * FROM employee WHERE id='$id'";
$result=$conn->query($select);
$dta=$result->fetch_assoc();



?>
<div class="col-lg-12">
            <form method="post" action="func/do_edit_emp.php?id=<?=$dta["id"]?>" enctype="multipart/form-data" >
                <div class="form-group">
                    <label for="name" style="font-weight: bold;"> User name :</label>
                    <input type="text" class="form-control" name="name" value="<?=$dta["username"]?>"  >
                </div>
                <div class="form-group">
                    <label for="price" style="font-weight: bold;"> Password :</label>
                    <input type="password" class="form-control" name="pass" value="<?=$dta["password"]?>">
                    
                </div>
                <div class="form-group">
                    <label for="count" style="font-weight: bold;"> E-Mail :</label>
                    <input type="text" class="form-control" name="email" value="<?=$dta["email"]?>">
                </div>

                <div class="form-group">
                    <label for="image" style="font-weight: bold;"> Image :</label>
                    <input type="file" class="form-control-file" name="image">
                    <img src="img/<?=$dta["img"]?>" style="width: 100px; hight:100px ">
                </div>
                
            
                <div class="form-group">
                    <label for="category" style="font-weight: bold;"> Gender :</label>
                            <?php
                            $s="SELECT * FROM gender  ";
      $t=$conn->query($s);
     
      ?>
                    <select class="form-control" name="gender">
                        <?php
while($y=$t->fetch_assoc()){
?>
                        <option value="<?=$y['id']?>"
                        <?php
                        if($dta['gender']==$y['id']){
                            echo "selected";
                        }
                        ?>
                        ><?=$y['name']?></option>
                        <?php
}
?>
                    </select>
                </div>


                <div class="form-group">
                    <label for="brand" style="font-weight: bold;"> Permission :</label>
                    <?php
                           $select="SELECT * FROM pr";
      $resut=$conn->query($select);
                    ?>
                    <select class="form-control" name="pr">
                        <?php
     while( $r=$resut->fetch_assoc()){
        ?>
     

                        <option value="<?=$r['id']?>"
                           <?php
                        if($dta['pr']==$r['id']){
                            echo "selected";
                        }
                        ?>
                        ><?=$r['name']?></option>
<?php
}
?>
                    </select>
                </div>

                <input type="submit" value="Edit Product" class="form-control btn btn-success">
               

                
                

            </form>

        </div>
