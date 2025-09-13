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
        if(isset($_SESSION['valid_user']))  $viewpaymenthistory = getPaymentHistory($conn,$_SESSION['valid_user']); 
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
							<div class="col-xs-12">
								<div class="page-title-box bg-white">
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
                                                    else if(isset($viewpaymenthistory,$viewpaymenthistory[$i],$viewpaymenthistory[$i]['peurl']) && is_file("../".$viewpaymenthistory[$i]['peurl'])) {
                                                        $picurl = "../".$viewpaymenthistory[$i]['peurl'];
                                                    }
                                                    else if(isset($viewpaymenthistory,$viewpaymenthistory[$i],$viewpaymenthistory[$i]['peurl']) && is_file($viewpaymenthistory[$i]['peurl'])) {
                                                        $picurl = $viewpaymenthistory[$i]['peurl'];
                                                    }
                                                    else if(isset($viewpaymenthistory,$viewpaymenthistory[$i],$viewpaymenthistory[$i]['peurl']) && is_file("../".$viewpaymenthistory[$i]['peurl'])) {
                                                        $picurl = "../".$viewpaymenthistory[$i]['peurl'];
                                                    }
                                                    else {
                                                        $picurl = "../logo-icon.png";	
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