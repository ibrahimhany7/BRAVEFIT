<div class="col-lg-12">
            <form method="post" action="func/do_add_emp.php" enctype="multipart/form-data" >
                <div class="form-group">
                    <label for="name" style="font-weight: bold;"> User name :</label>
                    <input type="text" class="form-control" name="name">
                </div>
                <div class="form-group">
                    <label for="price" style="font-weight: bold;"> Password :</label>
                    <input type="password" class="form-control" name="pass">
                    
                </div>
                <div class="form-group">
                    <label for="count" style="font-weight: bold;"> E-Mail :</label>
                    <input type="text" class="form-control" name="email">
                </div>

                <div class="form-group">
                    <label for="image" style="font-weight: bold;"> Image :</label>
                    <input type="file" class="form-control-file" name="image">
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
                        <option value="<?=$y['id']?>"><?=$y['name']?></option>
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
     

                        <option value="<?=$r['id']?>"><?=$r['name']?></option>
<?php
}
?>
                    </select>
                </div>

                <input type="submit" value="Add Product" class="form-control btn btn-success">
               

                
                

            </form>

        </div>
