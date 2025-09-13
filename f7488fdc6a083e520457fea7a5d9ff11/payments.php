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
        if(isset($_SESSION['valid_user'],$_SESSION['usertypeid'])) $check = checkUsertype($conn,$_SESSION['valid_user'],1); 
            if(!$check){
                if(is_file("../inc/permission.php")) include_once("../inc/permission.php");
            }
else {
        if(is_file("../methods/functions.php")) include_once("../methods/functions.php");
        if(is_file("../inc/template_header_footer.php")) include_once("../inc/template_header_footer.php");
        admin_header('Monkem Varieties Store:: Official Websiste');
        $productcategory = getProductCategory($conn);
        $viewproducts = getAllProduct($conn);
        $viewrecentproducts = getRecentProduct($conn);
        if(isset($_SESSION['valid_user']))  $viewallpaymenthistory = getAllPaymentHistory($conn); 
?>
    <link href="tableasset/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

    <body>
        <div class="page-wrapper landrick-theme toggled">
            <?php     if(is_file("../inc/admin-navbar.php")) include_once("../inc/admin-navbar.php"); ?>
            <!-- sidebar-wrapper -->
            <!-- Start Page Content -->
            <main class="page-content bg-light">
                <?php     if(is_file("../inc/topheader.php")) include_once("../inc/topheader.php"); ?>
                <div class="container-fluid">
                    <div class="layout-specing">
                        <div class="d-md-flex justify-content-between">
                            <div>
                                <nav aria-label="breadcrumb" class="d-inline-block mt-1">
                                    <ul class="breadcrumb breadcrumb-muted bg-transparent rounded mb-0 p-0">
                                        <li class="breadcrumb-item text-capitalize"><a href="index.html">Monkem</a></li>
                                        <li class="breadcrumb-item text-capitalize active" aria-current="page">Stocks</li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between p-4 bg-white shadow rounded-top">
                            <h4 class="fw-bold mb-0">Available Stocks List</h4>
                        </div>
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
                                    if(isset($viewallpaymenthistory) && count($viewallpaymenthistory) > 0){
                                        for($i=0; $i < count ($viewallpaymenthistory); $i++){
                                ?>
                                <tr>
                                    <td class="text-center"><?php if(isset($viewallpaymenthistory)) echo $i+1; ?></td>
                                    <td>
                                        <?php
                                            if(isset($viewallpaymenthistory,$viewallpaymenthistory[$i],$viewallpaymenthistory[$i]['peurl']) && is_file($viewallpaymenthistory[$i]['peurl'])) {
                                                $picurl = $viewallpaymenthistory[$i]['peurl'];
                                            }
                                            else if(isset($viewallpaymenthistory,$viewallpaymenthistory[$i],$viewallpaymenthistory[$i]['peurl']) && is_file("../".$viewallpaymenthistory[$i]['peurl'])) {
                                                $picurl = "../".$viewallpaymenthistory[$i]['peurl'];
                                            }
                                            else if(isset($viewallpaymenthistory,$viewallpaymenthistory[$i],$viewallpaymenthistory[$i]['peurl']) && is_file($viewallpaymenthistory[$i]['peurl'])) {
                                                $picurl = $viewallpaymenthistory[$i]['peurl'];
                                            }
                                            else if(isset($viewallpaymenthistory,$viewallpaymenthistory[$i],$viewallpaymenthistory[$i]['peurl']) && is_file("../".$viewallpaymenthistory[$i]['peurl'])) {
                                                $picurl = "../".$viewallpaymenthistory[$i]['peurl'];
                                            }
                                            else {
                                                $picurl = "../logo-icon.png";	
                                            }
                                        ?>
                                        <a href="<?php if(isset($picurl)) echo $picurl;  ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="payment_evidence" width="100"></a>
                                    </td>
                                    <td class="text-center"><?php if(isset($viewallpaymenthistory[$i]['invoiceno'])) echo $viewallpaymenthistory[$i]['invoiceno']; ?></td>
                                    <td class="text-right"><?php if(isset($viewallpaymenthistory[$i]['deliveryfee'])) echo '<i class="mdi mdi-currency-ngn"></i>'.number_format($viewallpaymenthistory[$i]['deliveryfee'],2); ?></td>
                                    <td class="text-right"><?php if(isset($viewallpaymenthistory[$i]['amount'])) echo '<i class="mdi mdi-currency-ngn"></i>'.number_format($viewallpaymenthistory[$i]['amount'],2); ?></td>
                                    <td class="text-center"><?php if(isset($viewallpaymenthistory[$i]['entrydate'])) echo $viewallpaymenthistory[$i]['entrydate']; ?></td> 
                                    <td class="text-center">
                                        <?php if(isset($viewallpaymenthistory[$i]['status']) && $viewallpaymenthistory[$i]['status']==1){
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
                 <?php         admin_footer(); ?>

                </div>
            </main>
            <!--End page-content" -->
        </div>
        <!-- page-wrapper -->
    <?php 
            } 
        } 
    ?>

    </body>
</html>