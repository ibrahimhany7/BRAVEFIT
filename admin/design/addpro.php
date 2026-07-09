
    
    <!-- <div class="row"> -->
		<div class="col-lg-12">
            <form method="post" action="func/do_add.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name" style="font-weight: bold;"> Product name :</label>
                    <input type="text" class="form-control" name="name">
                </div>
                <div class="form-group">
                    <label for="price" style="font-weight: bold;"> Price :</label>
                    <input type="number" class="form-control" name="price">
                </div>
                <div class="form-group">
                    <label for="count" style="font-weight: bold;"> Count :</label>
                    <input type="text" class="form-control" name="count">
                </div>
                <div class="form-group">
                    <label for="description" style="font-weight: bold;"> Description :</label>
                    <textarea class="form-control" name="descr" style="height:150px;" ></textarea>
                </div>
                <div class="form-group">
                    <label for="image" style="font-weight: bold;"> Image :</label>
                    <input type="file" class="form-control-file" name="image[]" multiple>
                </div>
               
                <div class="form-group">
                    <label for="category" style="font-weight: bold;"> Category :</label>
                    <?php
                          $sc="SELECT * FROM cat ";
      $rc=$conn->query($sc);
       
                    ?>
                    <select class="form-control" name="category">
                        <?php
       while($cat=$rc->fetch_assoc()){

                        ?>
                        <option value="<?=$cat['id']?>"><?=$cat['name']?></option>
                        <?php
}
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="brand" style="font-weight: bold;"> Brand :</label>
                    <?php
                    $srb="SELECT * FROM brand ";
      $rrb=$conn->query($srb);
       
      ?>
                    <select class="form-control" name="brand">
                        <?php
                             while($b=$rrb->fetch_assoc()){
                                ?>
                        <option value="<?=$b['id']?>"><?=$b['name']?></option>
                        <?php
}
                        ?>
                    </select>

                </div>

                <input type="submit" value="Add Product" class="form-control btn btn-success">
               

                
                

            </form>

        </div>
    <!-- </div> -->

