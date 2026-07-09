<?php
// $conn=new mysqli("localhost","root","","project");

$id=$_GET['id'];
$sel="SELECT * FROM product WHERE id='$id'";
$result=$conn->query($sel);
$raw=$result->fetch_assoc();

?>
<div class="col-lg-12">
            <form method="post" action="func/do_editpro.php?id=<?=$raw['id']?>" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name" style="font-weight: bold;"> Product name :</label>
                    <input type="text" class="form-control" name="name" value="<?=$raw['name']?>">
                </div>
                <div class="form-group">
                    <label for="price" style="font-weight: bold;"> Price :</label>
                    <input type="number" class="form-control" name="price" value="<?=$raw['price']?>">
                </div>
                <div class="form-group">
                    <label for="count" style="font-weight: bold;"> Count :</label>
                    <input type="text" class="form-control" name="count" value="<?=$raw['count']?>">
                </div>
                <div class="form-group">
                    <label for="description" style="font-weight: bold;"> Description :</label>
                    <textarea class="form-control" name="descr" style="height:150px;"><?=$raw['dsc']?></textarea>
                </div>
                <div class="form-group">
                    <label for="image" style="font-weight: bold;"> Image :</label>
                    <input type="file" class="form-control-file" name="image[]" multiple>
                    <img src="img/<?=$raw['img']?>" style="width: 100px;hight: 100px;">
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
                        <option value="<?=$cat['id']?>"
                        <?php
                        if($raw["category"]==$cat['id']){
                            echo "selected";
                        }
                        ?>
                        >
                            <?=$cat['name']?></option>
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
                        <option value="<?=$b['id']?>"
                        <?php
                          if($raw["brand"]==$b["id"]){
                            echo "selected";
                          }
                        ?>
                        ><?=$b['name']?></option>
                        <?php
}
                        ?>
                    </select>

                </div>

                <input type="submit" value="Edit Product" class="form-control btn btn-success">
               

                
                

            </form>

        </div>