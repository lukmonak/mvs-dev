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
    $productcategory = getProductCategory($conn);
    $viewproducts = getAllProduct($conn);
    $viewrecentproducts = getRecentProduct($conn);
    if(isset($_SESSION['valid_user'])) $viewcustomerinvoices = getCustomerInvoices($conn,$_SESSION['valid_user']);
?>


    <body>
        <!-- Loader -->
        <!-- <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div> -->
        <!-- Loader -->
        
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
                    <div class="col-lg-9 ol-md-6">
                        <h5><strong>Your Invoices:</strong</h5><hr>
                        <?php 
                            if(isset($viewcustomerinvoices) && count($viewcustomerinvoices) > 0){
                                for($i = 0; $i < count($viewcustomerinvoices); $i++){
                        ?>
                           <a href="invoicedtl.php?invoiceno=<?php if(isset($viewcustomerinvoices[$i]['invoiceno'])) echo $viewcustomerinvoices[$i]['invoiceno']; ?>"> <div class="col-lg-4 mt-4 pt-2 pt-sm-0">
                                <div class="d-flex features feature-primary key-feature align-items-center p-3 rounded shadow mt-4">
                                    <i class="mdi mdi-book-open"></i>
                                    <div class="flex-1 content ms-3">
                                        <h6 class="title mb-0"><?php if(isset($viewcustomerinvoices[$i]['invoiceno'])) echo $viewcustomerinvoices[$i]['invoiceno']; ?></h6><br>
                                        <i class="mdi mdi-currency-ngn"></i><?php if(isset($viewcustomerinvoices[$i]['total'])) echo number_format($viewcustomerinvoices[$i]['total'],2); ?><br>
                                        <p class="text-muted h6 me-2"><?php if(isset($viewcustomerinvoices[$i]['entrydate'])) echo $viewcustomerinvoices[$i]['entrydate']; ?></a></p>
                                            <?php if(isset($viewcustomerinvoices[$i]['status']) && ($viewcustomerinvoices[$i]['status']) ==1){echo "<small class='text-success h6 me-2'>Payment Confirmed</small>";} else {echo "<small class='text-danger h6 me-2'>Payment Not Confirmed</small>";} ?>    
                                    </div>
                                </div>
                            </div></a>  <!--end col-->  
                        <?php
                                }
                            }
                        ?>  
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- Profile Setting End -->

    <!-- Footer Start -->
        <?php
            template_footer();
        ?>
    <!-- Footer End -->
    <?php 
            } 
        } 
    ?>
    </body>
</html>