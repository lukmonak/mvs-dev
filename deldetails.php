<?php
    @session_start();
    if(is_file("methods/checkType.php")) include_once("methods/checkType.php");
    if (!isset($_SESSION['valid_user']))
    {    
    //    #3c8dbc

        ?>
        <script>
                window.location.href='login.php'; 
        </script>
    <?php    
    die;
    }
    else { 
        if(isset($_SESSION['valid_user'],$_SESSION['usertypeid'])) checkUsertype($conn,$_SESSION['valid_user'],3); 
            if(!checkUsertype($conn,$_SESSION['valid_user'],$_SESSION['usertypeid'])){
                if(is_file("inc/permission.php")) include_once("inc/permission.php");
            }
else {
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    template_header('Monkem Varieties Store:: Official Websiste');
    if(isset($_REQUEST['invoiceno'])) $viewdeliverydetails = getDevliveryDetails($conn,$_REQUEST['invoiceno']);
?>


    <body>
        
        <!-- Navbar STart -->
        <?php navbar(); ?>
        <!-- Navbar End -->
        <?php if(is_file("inc/customer-topbar.php")) include_once("inc/customer-topbar.php"); ?>
        <!-- Hero Start -->

        <!-- Hero End -->

        <!-- Profile Start -->
        <section class="section mt-60">
            <div class="container mt-lg-3">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-12 d-lg-block d-none">
                    <?php if(is_file("inc/customer-sidebar.php")) include_once("inc/customer-sidebar.php"); ?>
                    </div><!--end col-->

                    <div class="col-lg-9 col-12">                        
                        <div class="border-bottom pb-4">
                            <div class="row">
                                <div class="col-md-6 mt-4">
                                    <h5>Receipient's Contact Details:</h5>
                                    <div class="flex-1 content ms-3">
                                        <div class="d-flex align-items-center">
                                            <!-- <i data-feather="profile" class="fea icon-ex-md text-muted me-3"></i> -->
                                            <div class="flex-1">
                                                <h6 class="text-dark mb-0">Name :</h6>
                                                <?php if(isset($viewdeliverydetails[0]['receipientname'])) echo $viewdeliverydetails[0]['receipientname']; ?>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mt-3">
                                            <i data-feather="phone" class="fea icon-ex-md text-muted me-3"></i>
                                            <div class="flex-1">
                                                <h6 class="text-dark mb-0">Phone Number :</h6>
                                                <?php if(isset($viewdeliverydetails[0]['receipientphone'])) echo $viewdeliverydetails[0]['receipientphone']; ?>

                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mt-3">
                                            <i data-feather="map-pin" class="fea icon-ex-md text-muted me-3"></i>
                                            <div class="flex-1">
                                                <h6 class="text-dark mb-0">Location :</h6>
                                                <?php if(isset($viewdeliverydetails[0]['location'])) echo $viewdeliverydetails[0]['location']; ?>
                                            </div>
                                        </div>

                                    </div>
                                </div><!--end col-->
                                <div class="col-md-6 mt-4 pt-2 pt-sm-0">
                                    <div class="d-flex features feature-primary key-feature align-items-center p-3 rounded shadow mt-4">
                                        <i data-feather="map-pin" class="fea icon-ex-md text-muted me-3"></i>
                                        <div class="flex-1 content ms-3">
                                            <h4 class="title mb-0">Address:</h4>
                                            <p class="text-muted mb-0"><?php if(isset($viewdeliverydetails[0]['receipientaddress'])) echo $viewdeliverydetails[0]['receipientaddress']; ?></p>
                                        </div>
                                    </div>
                                    <div class="d-flex features feature-primary key-feature align-items-center p-3 rounded shadow mt-4">
                                        <i data-feather="map-pin" class="fea icon-ex-md text-muted me-3"></i>
                                        <div class="flex-1 content ms-3">
                                            <h4 class="title mb-0">Nearest Bus Stop:</h4>
                                            <p class="text-muted mb-0"><?php if(isset($viewdeliverydetails[0]['receipientnearestbs'])) echo $viewdeliverydetails[0]['receipientnearestbs']; ?></p>
                                        </div>
                                    </div>
                                    <div class="d-flex features feature-primary key-feature align-items-center p-3 rounded shadow mt-4">
                                        <img src="images/job/Circleci.svg" class="avatar avatar-ex-sm" alt="">
                                        <div class="flex-1 content ms-3">
                                            <h4 class="title mb-0">State:</h4>
                                            <p class="text-muted mb-0"><?php if(isset($viewdeliverydetails[0]['name'])) echo $viewdeliverydetails[0]['name'].' State'; ?></p>
                                        </div>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div>
                    </div><!--end col-->
                    
                </div><!--end row-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- Profile Setting End -->

        <!-- Footer Start -->
        <?php
            template_footer();
        ?>
    <?php 
            } 
        } 
    ?>

    </body>
</html>