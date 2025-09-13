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
            if(!checkUsertype($conn,$_SESSION['valid_user'],3)){
                if(is_file("../inc/permission.php")) include_once("../inc/permission.php");
            }
else {
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    template_header('Monkem Varieties Store:: Official Websiste');
    if(isset($_SESSION['valid_user'])) $viewcustomerdetails = getUserdetails($conn,$_SESSION['valid_user']);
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
                                    <h5>Your Personal Details:</h5>
                                    <div class="mt-4">
                                        <div class="d-flex align-items-center">
                                            <i data-feather="mail" class="fea icon-ex-md text-muted me-3"></i>
                                            <div class="flex-1">
                                                <h6 class="title mb-0">Email :</h6>
                                                <a href="#" class="text-muted"><?php if(isset($viewcustomerdetails[0]['email'])) echo $viewcustomerdetails[0]['email']; ?></a>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mt-3">
                                            <i data-feather="phone" class="fea icon-ex-md text-muted me-3"></i>
                                            <div class="flex-1">
                                                <h6 class="title mb-0">Phone Number :</h6>
                                                <a href="javascript:void(0)" class="text-muted"><?php if(isset($viewcustomerdetails[0]['phoneno'])) echo $viewcustomerdetails[0]['phoneno']; ?></a>

                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mt-3">
                                            <i data-feather="date" class="fea icon-ex-md text-muted me-3"></i>
                                            <div class="flex-1">
                                                <h6 class="title mb-0">Registered on :</h6>
                                                <p class="text-muted mb-0"><?php if(isset($viewcustomerdetails[0]['entrydate'])) echo $viewcustomerdetails[0]['entrydate']; ?></p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mt-3">
                                            <i data-feather="map-pin" class="fea icon-ex-md text-muted me-3"></i>
                                            <div class="flex-1">
                                                <h6 class="title mb-0">Location :</h6>
                                                <?php if(isset($viewcustomerdetails[0]['add3'])) echo $viewcustomerdetails[0]['add3']; ?>
                                            </div>
                                        </div>

                                    </div>
                                </div><!--end col-->

                                <div class="col-md-6 mt-4 pt-2 pt-sm-0">
                                    <h5>Your Address:</h5>

                                    <div class="d-flex features feature-primary key-feature align-items-center p-3 rounded shadow mt-4">
                                    <i class="mdi mdi-home"></i>
                                        <div class="flex-1 content ms-3">
                                            <h6 class="title mb-0"><?php if(isset($viewcustomerdetails[0]['add1'])) echo $viewcustomerdetails[0]['add1']; ?></h4>
                                            <p class="text-muted mb-0"><?php if(isset($viewcustomerdetails[0]['add2'])) echo $viewcustomerdetails[0]['add2']; ?></p>
                                            <p class="text-muted mb-0"><?php if(isset($viewcustomerdetails[0]['add3'])) echo $viewcustomerdetails[0]['add3']; ?></p>    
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