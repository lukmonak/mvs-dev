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
        if(isset($_SESSION['valid_user'],$_SESSION['usertypeid'])) checkUsertype($conn,$_SESSION['valid_user'],1); 
            if(!checkUsertype($conn,$_SESSION['valid_user'],1)){
                if(is_file("../inc/permission.php")) include_once("../inc/permission.php");
            }
else {
    if(is_file("../methods/functions.php")) include_once("../methods/functions.php");
    if(is_file("../inc/template_header_footer.php")) include_once("../inc/template_header_footer.php");
    admin_header('Monkem Varieties Store:: Admin Dashboard');
    $sales = getTotalMSales($conn);
    $orders = getNumberofOrders($conn);
    $stock = getItemsinStock($conn);
    $users = getUsers($conn);
    $a = confirmationrateA($conn);
    $b = confirmationrateB($conn);
    if(isset($_REQUEST['invoiceno'])) $viewinvoicedetails = getInvoiceDetails($conn,$_REQUEST['invoiceno']);
    if(isset($_REQUEST['invoiceno'])) $viewdeliverydetails = getDevliveryDetails($conn,$_REQUEST['invoiceno']);


?>
    <link href="tableasset/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

    <body>
        <div class="page-wrapper landrick-theme toggled">
            <?php     if(is_file("../inc/admin-navbar.php")) include_once("../inc/admin-navbar.php"); ?>
            <!-- sidebar-wrapper  -->

            <!-- Start Page Content -->
            <main class="page-content bg-light">           
                <?php if(is_file("../inc/topheader.php")) include_once("../inc/topheader.php"); ?>
                <div class="container-fluid">
                    <div class="layout-specing">
                        <div class="row">
                            <div class="col-xl-12 mt-4">
                                <div class="d-flex justify-content-between p-4 bg-white shadow rounded-top">
                                    <h4 class="fw-bold mb-0">Order Details List</h4>
                                </div>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th class="text-center">SN</th>
                                            <th class="text-center">Product Image</th>
                                            <th class="text-center">Product</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Price</th>
                                            <th class="text-center">Amount</th>
                                            <th class="text-center">Remark</th>
                                        </tr>
                                        </thead>
                                        <tfoot>
                                        <tr>
                                            <th class="text-center">SN</th>
                                            <th class="text-center">Product Image</th>
                                            <th class="text-center">Product</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Price</th>
                                            <th class="text-center">Amount</th>
                                            <th class="text-center">Remark</th>
                                        </tr>
                                        </tfoot>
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
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file("assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = "assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file($viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = $viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file("assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = "assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else {
                                                        $picurl = "assets/images/shop/product/logo-icon.png";	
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
                                </div>
                            </div><!--end col-->  
                        </div>
                        <div class="row">
                            <div class="col-xl-12 mt-4">
                                <div class="d-flex justify-content-between p-4 bg-white shadow rounded-top">
                                    <h4 class="fw-bold mb-0">Additional Message</h4>
                                </div>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-sm-12"> 
                                <?php if(isset($viewinvoicedetails[0]['comments'])){ ?>
                                <div class="card-box table-responsive table-responsive bg-white shadow rounded">
                                    <table id="datatable-buttons" class="table table-striped table-bordered table mb-0 table-center">
                                        <thead>
                                        <tr>
                                            <th class="text-center">Additional Information</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td colspan="4"> <?php if(isset($viewinvoicedetails[0]['comments'])) echo $viewinvoicedetails[0]['comments']; ?></td>
                                        </tr>
                                        <?php
                                            }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--end col-->  
                        </div><!-- end row -->
                        <div class="row">
                            <div class="col-xl-12 mt-4">
                                <div class="d-flex justify-content-between p-4 bg-white shadow rounded-top">
                                    <h4 class="fw-bold mb-0">Shipping Details</h4>
                                </div>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-sm-12">
                                <?php if(isset($viewinvoicedetails[0]['deliveryfee']) && $viewinvoicedetails[0]['deliveryfee']==0){ ?>
                                <div class="col-md-4 mt-4 pt-2 pt-sm-0">
                                    <div class="d-flex features feature-primary key-feature align-items-center p-3 rounded shadow mt-4">
                                        <i class="mdi mdi-book-open"></i>
                                        <div class="flex-1 content ms-3"><h4>Shipping Fee:</h4>
                                            <h6 class="title mb-0"> <i class="mdi mdi-currency-ngn"></i>
                                                <?php 
                                                    echo number_format($viewinvoicedetails[0]['deliveryfee'],2).'<br><br>'.$viewinvoicedetails[0]['location'];
                                                ?>
                                            </h6>
                                        </div>
                                    </div>
                                </div><!--end col-->  
                                <?php 
                                    }else if(isset($viewinvoicedetails[0]['deliveryfee']) && $viewinvoicedetails[0]['deliveryfee'] > 0){ 
                                ?>
                                <div class="card-box table-responsive table-responsive bg-white shadow rounded">
                                    <table id="datatable-buttons" class="table table-striped table-bordered table mb-0 table-center">
                                        <thead>
                                        <tr>
                                            <th class="text-center">Receipient's Name</th>
                                            <th class="text-center">Phone Number</th>
                                            <th class="text-center">Location</th>
                                            <th class="text-center">Address</th>
                                            <th class="text-center">Nearest Bus Stop</th>
                                            <th class="text-center">State</th>
                                            <th class="text-center">Fee</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                if(isset($viewdeliverydetails) && count($viewdeliverydetails) > 0){
                                                    for($i=0; $i < count ($viewdeliverydetails); $i++){
                                            ?>
                                            <tr>
                                                <td colspan="4"> <?php if(isset($viewdeliverydetails[$i]['comments'])) echo $viewdeliverydetails[$i]['comments']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><?php if(isset($viewdeliverydetails[$i]['receipientname'])) echo $viewdeliverydetails[$i]['receipientname']; ?></td>
                                                <td class="text-center"><?php if(isset($viewdeliverydetails[$i]['receipientphone'])) echo $viewdeliverydetails[$i]['receipientphone']; ?></td>
                                                <td class="text-left"><?php if(isset($viewdeliverydetails[$i]['location'])) echo $viewdeliverydetails[$i]['location']; ?></td>
                                                <td class="text-left"><?php if(isset($viewdeliverydetails[$i]['receipientaddress'])) echo $viewdeliverydetails[$i]['receipientaddress']; ?></td> 
                                                <td><?php if(isset($viewdeliverydetails[$i]['receipientnearestbs'])) echo $viewdeliverydetails[$i]['receipientnearestbs']; ?></td>                                          
                                                <td><?php if(isset($viewdeliverydetails[$i]['name'])) echo $viewdeliverydetails[$i]['name']; ?></td>                                          
                                                <td><?php if(isset($viewinvoicedetails[$i]['deliveryfee'])) echo '<i class="mdi mdi-currency-ngn"></i>'.number_format($viewinvoicedetails[0]['deliveryfee'],2); ?></td>                                        
                                            </tr>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                        </tbody>
                                    </table>
                                </div>
                                    <?php } ?>
                            </div><!--end col-->  
                        </div><!-- end row -->
                        <!-- ============================================================== -->
                        <!-- End Right content here -->
                        <!-- ============================================================== -->                     
                    </div><!--end layout-->
                </div><!--end container-->
                <?php admin_footer(); ?>        
            </main>
    <?php 
        }
            }
    ?>
    </body>

</html>