<?php
 $conn=new mysqli("localhost","root","","project");
    $sel="SELECT * FROM employee";
     $result=$conn->query($sel);

?>
<table class="table">
  <thead>
    <tr>
      <th>Id</th>
      <th>username</th>
      <th>Image</th>
      <th>E-mail</th>
      <th>Permission</th>
      <th>Gender</th>
      <th>Status</th>
      <th>Controls</th>
    </tr>
  </thead>
  <tbody>
    <?php
    while( $data=$result->fetch_assoc()){
    ?>
    <tr>
    
      <td><?=$data["id"]?></td>
      <td><?=$data["username"]?></td>;
      <td> <img src="img/<?=$data["img"]?>" style="width: 100px; hight:100px;  border-radius: 50%"> </td>
      <td><?=$data["email"]?></td>

      <td><?php $pr=$data["pr"];
      $select="SELECT * FROM pr WHERE id='$pr'";
      $resut=$conn->query($select);
      $r=$resut->fetch_assoc();
         echo $r["name"];
?></td>
      <td><?php $v=$data["gender"];
      $s="SELECT * FROM gender WHERE id='$v'";
      $t=$conn->query($s);
      $y=$t->fetch_assoc();
      echo $y['name'];
      
      ?></td>

      <td>
                <?php
                if($data["is_online"]==1){
                  ?>
                 <span style="display: inline-block; width: 12px; height: 12px; background-color: green; border-radius: 50%;"></span>
    <span style="font-size: 12px;">Online</span>

                  <?php
                }else{?>
                                    <span style="display: inline-block; width: 12px; height: 12px; background-color: gray; border-radius: 50%;"></span>
    <span style="font-size: 12px;">Offline</span><?php

                }

?>
      </td>
          
      <td>
                    <a href="?name=edit&&id=<?=$data["id"]?>"><button type="button" class="btn btn-secondary">Edit</button></a>
<br>
<br>
            <a href="design/delemp.php?id=<?=$data["id"]?>"><button type="button" class="btn btn-danger">Delete</button></a>

      </td>
      <td></td>
    </tr>
<?php
    }
    ?>
  </tbody>
</table>
            <a href="?name=add"><button type="button" class="btn btn-warning">Add Employee</button></a>