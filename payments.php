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
        template_header('Payment Report Page');
        $productcategory = getProductCategory($conn);
        $viewproducts = getAllProduct($conn);
        $viewrecentproducts = getRecentProduct($conn);
        if(isset($_SESSION['valid_user']))  $viewpaymenthistory = getPaymentHistory($conn,$_SESSION['valid_user']); 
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

                    <div class="col-lg-9 col-12">
                        <div class="progress-box">
                            <!-- <h6 class="title text-muted">Order Progress</h6> -->
                            <div class="progress">
                                <div class="progress-bar position-relative bg-primary" style="width:100%;">
                                <!-- <div class="progress-value d-block text-muted h6">75%</div> -->
                                </div>
                            </div>
                        </div>

                                    <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->


                        <div class="row">
							<div class="col-xs-12">
								<div class="page-title-box">
                                    <h4 class="page-title">Payments Report Page </h4>
                                    <div class="clearfix"></div>
                                </div>
							</div>
						</div>
                        <!-- end row -->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Payment Evidence</th>
                                            <th>Invoice Number</th>
                                            <th>Delivery Fee</th>
                                            <th>Goods Amount</th>
                                            <th>Transaction Date</th>
                                            <th>Confirmation Status</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                            if(isset($viewpaymenthistory) && count($viewpaymenthistory) > 0){
                                                for($i=0; $i < count ($viewpaymenthistory); $i++){
                                        ?>
                                        <tr>
                                            <td class="text-center"><?php if(isset($viewpaymenthistory)) echo $i+1; ?></td>
                                            <td>
                                                <?php
                                                    if(isset($viewpaymenthistory,$viewpaymenthistory[$i],$viewpaymenthistory[$i]['peurl']) && is_file($viewpaymenthistory[$i]['peurl'])) {
                                                        $picurl = $viewpaymenthistory[$i]['peurl'];
                                                    }
                                                    else if(isset($viewpaymenthistory,$viewpaymenthistory[$i],$viewpaymenthistory[$i]['peurl']) && is_file($viewpaymenthistory[$i]['peurl'])) {
                                                        $picurl = $viewpaymenthistory[$i]['peurl'];
                                                    }
                                                    else if(isset($viewpaymenthistory,$viewpaymenthistory[$i],$viewpaymenthistory[$i]['peurl']) && is_file($viewpaymenthistory[$i]['peurl'])) {
                                                        $picurl = $viewpaymenthistory[$i]['peurl'];
                                                    }
                                                    else if(isset($viewpaymenthistory,$viewpaymenthistory[$i],$viewpaymenthistory[$i]['peurl']) && is_file($viewpaymenthistory[$i]['peurl'])) {
                                                        $picurl = $viewpaymenthistory[$i]['peurl'];
                                                    }
                                                    else {
                                                        $picurl = "uploads/logo-icon.png";	
                                                    }
                                                ?>
                                                <a href="<?php if(isset($picurl)) echo $picurl;  ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="payment_evidence" width="100"></a>
                                            </td>
                                            <td><?php if(isset($viewpaymenthistory[$i]['invoiceno'])) echo $viewpaymenthistory[$i]['invoiceno']; ?></td>
                                            <td class="text-center"><?php if(isset($viewpaymenthistory[$i]['deliveryfee'])) echo $viewpaymenthistory[$i]['deliveryfee']; ?></td>
                                            <td class="text-right"><?php if(isset($viewpaymenthistory[$i]['amount'])) echo number_format($viewpaymenthistory[$i]['amount']); ?></td>
                                            <td class="text-right"><?php if(isset($viewpaymenthistory[$i]['entrydate'])) echo $viewpaymenthistory[$i]['entrydate']; ?></td> 
                                            <td class="text-center">
                                                <?php if(isset($viewpaymenthistory[$i]['status']) && $viewpaymenthistory[$i]['status']==1){
                                                ?>
                                                <div class="badge bg-soft-success rounded px-3 py-1">
                                                    Payment Confirmed
                                                </div>
                                                <?php
                                                    } 
                                                ?> 
                                            </td>   
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                     
                      
                        <!-- end row -->


            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->                     
                    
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