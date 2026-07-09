<?php
    $conn=new mysqli("localhost","root","","project");
    $sel="SELECT * FROM product";
    $result=$conn->query($sel);
   
?>

            <a href="?name=add"><button type="button" class="btn btn-warning">Add Product</button></a>
<br>
<table class="table  table-hover table-bordered text-center ">
  <thead class="thead-dark " >
    <tr>
      <th>Id</th>
      <th>Name</th>
      <th>Image</th>
      <th>Count</th>
      <th>Price</th>
      <th>Category</th>
      <th>Brand</th>
      <th>Describ</th>
      <th>Views</th>
      <th>Controls</th>
    </tr>
  </thead>
  <tbody>
    <?php
    while( $data=$result->fetch_assoc()){
    ?>
    <tr>
    
      <td><?=$data["id"]?></td>
      <td><?=$data["name"]?></td>
      <?php
$img_array = explode(",", $data['img']);
$first_img = $img_array[0];
?>

      <td> <img src="img/<?=$first_img?>" style="width:100px; height:100px"> </td>
      <td><?=$data["count"]?></td>
      <td><?=$data["price"]?></td>
      <td><?php $ca=$data["category"];
      $sc="SELECT * FROM cat WHERE id= '$ca'";
      $rc=$conn->query($sc);
      $cat=$rc->fetch_assoc();
      echo $cat['name'];
      
      ?></td>
      <td><?php $brn=$data["brand"];
      $srb="SELECT * FROM brand Where id= '$brn'";
      $rrb=$conn->query($srb);
      $b=$rrb->fetch_assoc();
      echo $b['name'];
      ?></td>
      <td><?=$data["dsc"]?></td>
      <td><?=$data["views"]?></td>
      <td>
                    <a href="?name=edit&&id= <?=$data["id"]?> "><button type="button" class="btn btn-secondary">Edit</button></a>
<br>
<br>
            <a href="design/dellpro.php?id=<?=$data["id"]?>"><button type="button" class="btn btn-danger">Delete</button></a>

      </td>
      <td></td>
    </tr>
<?php
    }
    ?>
  </tbody>
</table>
