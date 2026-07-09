<?php
include('includes/header.php');
include('includes/nav.php');


?>

                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Products</h1>

                    </div>

                    <!-- Content Row -->
                    <div class="row">

                    <?php
                    if(!isset( $_GET['name'])){

                    include("design/allpro.php");

                    }elseif($_GET['name']=="add"){

                   include("design/addpro.php");

                    }elseif($_GET['name']=="edit"){

                      include("design/editpro.php");

                    }
                    ?>
                </div>

                 

            <!-- Footer -->
          <?php
include('includes/script.php');
include('includes/footer.php');

?>