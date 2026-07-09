<?php
$status = "view_message";

include('includes/header.php');
include('includes/nav.php');

  $sel="SELECT * FROM conects";
     $result=$conn->query($sel);
?>

                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Messages</h1>

                    </div>

                    <!-- Content Row -->
                    <div class="row">

    <table class="table">
  <thead>
    <tr>
      <th>Id</th>
      <th>Name</th>
      <th>E-mail</th>
      <th>PHONE</th>
      <th>SUBJECT</th>
      <th>Message</th>
      <th>Controls</th>
    </tr>
  </thead>
  <tbody>
    <?php
    while( $data=$result->fetch_assoc()){
    ?>
        <tr>
    
      <td class="tdId"><?=$data["id"]?></td>
      <td><?=$data["name"]?></td>
      <td><?=$data["email"]?></td>
      <td><?=$data["phone"]?></td>
      <td><?=$data["subject"]?></td>
      <td>
        <button type="button" class="btn btn-primary show_message" data-toggle="modal" data-target="#exampleModal<?= $data['id'] ?>">
  Show Message
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal<?= $data['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <?= $data['massage'] ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>

      </td>

           <td class="st"><?php
                    
                echo $data['seen'] == 0 ? "Unread" : "Read"

                    
                    ?></td>
    </tr>
<?php
    }
    ?>
  </tbody>
</table>
                 

            <!-- Footer -->
          <?php
include('includes/script.php');
include('includes/footer.php');

?>

<script>
  $(".show_message").click(function(){
    // console.log("test");

    // console.log($(this).parent().parent().find('.tdId').text());
    

    // $(".st").text("Read")
    // console.log( $(this).parent().next() );
    let statusTd = $(this).parent().next();
    statusTd.text("Read")
    
})
</script>