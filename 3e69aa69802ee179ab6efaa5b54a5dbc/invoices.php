<?php
    @session_start();
    if(is_file("../methods/checkType.php")) include_once("../methods/checkType.php");
    if (!isset($_SESSION['valid_user']))
    {    
    //    #3c8dbc

        ?>
        <script>
                window.location.href='../login.php'; 
        </script>
    <?php    
    die;
    }
    else { 
        if(isset($_SESSION['valid_user'],$_SESSION['usertypeid'])) checkUsertype($conn,$_SESSION['valid_user'],2); 
            if(!checkUsertype($conn,$_SESSION['valid_user'],2)){
                if(is_file("../inc/permission.php")) include_once("../inc/permission.php");
            }
else {
    if(is_file("../methods/functions.php")) include_once("../methods/functions.php");
    if(is_file("../inc/template_header_footer.php")) include_once("../inc/template_header_footer.php");
    rep_header('Monkem Varieties Store:: Sales Rep Dashboard');
    if(isset($_SESSION['valid_user'])) $viewcustomerinvoices = getCustomerInvoices($conn,$_SESSION['valid_user']);
?>
    <link href="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

    <body>
        <div class="page-wrapper landrick-theme toggled">
            <?php     if(is_file("../inc/rep-navbar.php")) include_once("../inc/rep-navbar.php"); ?>
            <!-- sidebar-wrapper  -->

            <!-- Start Page Content -->
            <main class="page-content bg-light">           
                <?php if(is_file("../inc/repheader.php")) include_once("../inc/repheader.php"); ?>
                <div class="container-fluid">
                    <div class="layout-specing">
                        <div class="row">
                            <div class="col-xl-12 mt-4 card-box">
                                <h5><strong>Your Invoices:</strong</h5><hr>
                                <?php 
                                    if(isset($viewcustomerinvoices) && count($viewcustomerinvoices) > 0){
                                        for($i = 0; $i < count($viewcustomerinvoices); $i++){
                                ?>
                                <a href="invoicedtl.php?invoiceno=<?php if(isset($viewcustomerinvoices[$i]['invoiceno'])) echo $viewcustomerinvoices[$i]['invoiceno']; ?>"> 
                                    <div class="col-lg-4 mt-4 pt-2 pt-sm-0">
                                        <div class="d-flex features feature-primary key-feature align-items-center p-3 rounded shadow mt-4">
                                            <i class="mdi mdi-book-open"></i>
                                            <div class="flex-1 content ms-3">
                                                <h4 class="title mb-0"><?php if(isset($viewcustomerinvoices[$i]['invoiceno'])) echo $viewcustomerinvoices[$i]['invoiceno']; ?></h4><br>
                                                <i class="mdi mdi-currency-ngn"></i><?php if(isset($viewcustomerinvoices[$i]['total'])) echo number_format($viewcustomerinvoices[$i]['total'],2); ?><br>
                                                <p class="text-muted h4 me-2"><?php if(isset($viewcustomerinvoices[$i]['entrydate'])) echo $viewcustomerinvoices[$i]['entrydate']; ?></a></p>
                                                    <?php if(isset($viewcustomerinvoices[$i]['status']) && ($viewcustomerinvoices[$i]['status']) ==1){echo "<small class='text-success h4 me-2'>Payment Confirmed</small>";} else {echo "<small class='text-danger h4 me-2'>Payment Not Confirmed</small>";} ?>    
                                            </div>
                                        </div>
                                    </div></a>  <!--end col-->  
                                <?php
                                        }
                                    }
                                ?>  
                            </div>
                        </div>
            
            
                        <!-- end row -->


                        <!-- ============================================================== -->
                        <!-- End Right content here -->
                        <!-- ============================================================== -->                     
                    
                    </div><!--end layout-->
                </div><!--end container-->
                <?php rep_footer(); ?>        

            </main>
    <?php 
        }
            }
    ?>
    </body>

</html>