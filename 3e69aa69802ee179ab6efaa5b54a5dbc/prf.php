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
    admin_header('Monkem Varieties Store:: Admin Dashboard');
    if(isset($_REQUEST['invoiceno'])) $viewinvoicedetails = getInvoiceDetails($conn,$_REQUEST['invoiceno']);
    if(isset($_REQUEST['invoiceno'])) $viewdeliverydetails = getDevliveryDetails($conn,$_REQUEST['invoiceno']);
    ?>
    <link href="tableasset/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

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
                            <div class="col-xl-12 mt-4">
                                <div class="d-flex justify-content-between p-4 bg-white shadow rounded-top">
                                    <h4 class="fw-bold mb-0">Order Details</h4>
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
                                            <th class="text-center">Remark</th>
                                        </tr>
                                        </thead>
                                        <tfoot>
                                        <tr>
                                            <th class="text-center">SN</th>
                                            <th class="text-center">Product Image</th>
                                            <th class="text-center">Product</th>
                                            <th class="text-center">Quantity</th>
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
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file("../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file($viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = $viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else if(isset($viewinvoicedetails,$viewinvoicedetails[$i],$viewinvoicedetails[$i]['imgurl']) && is_file("../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'])) {
                                                        $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewinvoicedetails[$i]['imgurl'];
                                                    }
                                                    else {
                                                        $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                                    }
                                                ?>
                                                <a href="<?php if(isset($picurl)) echo $picurl;  ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="product_image" width="100"></a>
                                            </td>
                                            <td><?php if(isset($viewinvoicedetails[$i]['product'])) echo $viewinvoicedetails[$i]['product']; ?></td>
                                            <td class="text-center"><?php if(isset($viewinvoicedetails[$i]['qty'])) echo $viewinvoicedetails[$i]['qty']; ?></td>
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
                                    <?php }else if(isset($viewinvoicedetails[0]['deliveryfee']) && $viewinvoicedetails[0]['deliveryfee'] > 0){ ?>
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
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                                if(isset($viewdeliverydetails) && count($viewdeliverydetails) > 0){
                                                    for($i=0; $i < count ($viewdeliverydetails); $i++){
                                            ?>
                                            <tr>
                                                <td><?php if(isset($viewdeliverydetails[$i]['receipientname'])) echo $viewdeliverydetails[$i]['receipientname']; ?></td>
                                                <td class="text-center"><?php if(isset($viewdeliverydetails[$i]['receipientphone'])) echo $viewdeliverydetails[$i]['receipientphone']; ?></td>
                                                <td class="text-left"><?php if(isset($viewdeliverydetails[$i]['location'])) echo $viewdeliverydetails[$i]['location']; ?></td>
                                                <td class="text-left"><?php if(isset($viewdeliverydetails[$i]['receipientaddress'])) echo $viewdeliverydetails[$i]['receipientaddress']; ?></td> 
                                                <td><?php if(isset($viewdeliverydetails[$i]['receipientnearestbs'])) echo $viewdeliverydetails[$i]['receipientnearestbs']; ?></td>                                          
                                                <td><?php if(isset($viewdeliverydetails[$i]['name'])) echo $viewdeliverydetails[$i]['name']; ?></td>                                          
                                            </tr>
                                            <?php
                                                    }
                                                }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div><!--end col-->  
                                    <?php } ?>
                                </div><!-- end col   -->
                        </div><!-- end row -->
                        <!-- end row -->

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