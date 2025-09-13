<?php
    @session_start();
    if(is_file("../methods/checkType.php")) include_once("../methods/checkType.php");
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
        if(isset($_SESSION['valid_user'],$_SESSION['usertypeid'])) checkUsertype($conn,$_SESSION['valid_user'],2); 
            if(!checkUsertype($conn,$_SESSION['valid_user'],2)){
                if(is_file("../inc/permission.php")) include_once("../inc/permission.php");
            }
    else {
        if(is_file("../methods/functions.php")) include_once("../methods/functions.php");
        if(is_file("../inc/template_header_footer.php")) include_once("../inc/template_header_footer.php");
        template_header('Invoice Number: '.$_REQUEST['invoiceno'].' Report Page');
        $productcategory = getProductCategory($conn);
        $viewproducts = getAllProduct($conn);
        $viewrecentproducts = getRecentProduct($conn);
        if(isset($_REQUEST['invoiceno'])) $viewinvoicedetails = getInvoiceDetails($conn,$_REQUEST['invoiceno']);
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
                            <h6 class="title text-muted">Order Progress</h6>
                            <div class="progress">
                                <div class="progress-bar position-relative bg-primary" style="width:75%;">
                                <div class="progress-value d-block text-muted h6">75%</div>
                                </div>
                            </div>
                        </div>

                                    <!-- ============================================================== -->
                            <!-- Start right Content here -->
                            <!-- ============================================================== -->


                        <div class="row">
							<div class="col-xs-12">
								<div class="page-title-box">
                                    <h4 class="page-title">Invoice Number: <?php if(isset($_REQUEST['invoiceno'])) echo $_REQUEST['invoiceno']; ?> Report Page </h4>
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
                                            <th>Product Image</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Amount</th>
                                            <th>Remark</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                            if(isset($viewinvoicedetails) && count($viewinvoicedetails) > 0){
                                                for($i=0; $i < count ($viewinvoicedetails); $i++){
                                        ?>
                                        <tr>
                                            <td class="text-center"><?php if(isset($viewinvoicedetails)) echo $i+1; ?></td>
                                            <td>
                                                <?php
                                                    if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file($viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = $viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file($viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = $viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else {
                                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                                    }
                                                ?>
                                                <a href="<?php if(isset($picurl)) echo $picurl;  ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="product_image" width="100"></a>
                                            </td>
                                            <td><?php if(isset($viewinvoicedetails[$i]['product'])) echo $viewinvoicedetails[$i]['product']; ?></td>
                                            <td class="text-center"><?php if(isset($viewinvoicedetails[$i]['qty'])) echo $viewinvoicedetails[$i]['qty']; ?></td>
                                            <td class="text-right"><?php if(isset($viewinvoicedetails[$i]['price'])) echo $viewinvoicedetails[$i]['price']; ?></td>
                                            <td class="text-right"><?php if(isset($viewinvoicedetails[$i]['amount'])) echo number_format($viewinvoicedetails[$i]['amount'],2); ?></td> 
                                            <td><?php if(isset($viewinvoicedetails[$i]['remark'])) echo $viewinvoicedetails[$i]['remark']; ?></td>                                          
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>

                                        </tbody>
                                    </table>

                                    <div class="col-md-4 mt-4 pt-2 pt-sm-0">
                                <div class="d-flex features feature-primary key-feature align-items-center p-3 rounded shadow mt-4">
                                    <i class="mdi mdi-book-open"></i>
                                    <div class="flex-1 content ms-3"><h4>Delivery Fee:</h4>
                                        <h6 class="title mb-0"> <i class="mdi mdi-currency-ngn"></i><?php if(isset($viewinvoicedetails[0]['deliveryfee']) && $viewinvoicedetails[0]['deliveryfee']==0){
                                            echo number_format($viewinvoicedetails[0]['deliveryfee'],2).'<br><br>'.$viewinvoicedetails[0]['location'];} else{ echo number_format($viewinvoicedetails[0]['deliveryfee'],2);?></h6>
                                        <p class="text-muted h6 me-2"><a href="deldetails.php?invoiceno=<?php if(isset($_REQUEST['invoiceno'])) echo $_REQUEST['invoiceno']; ?>"><button class="btn btn-primary"> Click to view recepieent details</button></a></p><?php } ?>
                                    </div>
                                </div>
                            </div><!--end col-->  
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