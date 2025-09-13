<?php
    if(isset($_SESSION['valid_user'])) $viewcustomerdetails = getUserdetails($conn,$_SESSION['valid_user']);
?>
<!-- App css -->
<link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="assets/css/components.css" rel="stylesheet" type="text/css" />
<link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
<link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
<link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
<link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="plugins/switchery/switchery.min.css">
<section class="bg-profile d-table w-100 bg-primary" style="background: url('images/account/bg.png') center center;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="card public-profile border-0 rounded shadow bg-white" style="z-index: 1;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="tiny-single-item">
                                <?php
                                    if(isset($viewcustomerdetails,$viewcustomerdetails[0],$viewcustomerdetails[0]['passporturl']) && is_file($viewcustomerdetails[0]['passporturl'])) {
                                        $picurl = $viewcustomerdetails[0]['passporturl'];
                                    }
                                    else if(isset($viewcustomerdetails,$viewcustomerdetails[0],$viewcustomerdetails[0]['passporturl']) && is_file("uploads/".$viewcustomerdetails[0]['passporturl'])) {
                                        $picurl = "uploads/".$viewcustomerdetails[0]['passporturl'];
                                    }
                                    else if(isset($viewcustomerdetails,$viewcustomerdetails[0],$viewcustomerdetails[0]['passporturl']) && is_file($viewcustomerdetails[0]['passporturl'])) {
                                        $picurl = $viewcustomerdetails[0]['passporturl'];
                                    }
                                    else if(isset($viewcustomerdetails,$viewcustomerdetails[0],$viewcustomerdetails[0]['passporturl']) && is_file("uploads/".$viewcustomerdetails[0]['passporturl'])) {
                                        $picurl = "uploads/".$viewcustomerdetails[0]['passporturl'];
                                    }
                                    else {
                                        $picurl = "uploads/logo-icon.png";	
                                    }
                                ?>
                                    
                            </div>
                        </div><!--end col-->
                            <div class="col-lg-2 col-md-3 text-md-start text-center">
                            <img src="<?php if(isset($picurl)) echo $picurl; ?>" class="avatar avatar-large rounded-circle shadow d-block mx-auto" alt="">
                            </div><!--end col-->

                            <div class="col-lg-10 col-md-9">
                                <div class="row align-items-end">
                                    <div class="col-md-7 text-md-start text-center mt-4 mt-sm-0">
                                        <h4 class="title mb-0 text-primary"><?php if(isset($viewcustomerdetails[0]['firstname'],$viewcustomerdetails[0]['surname'])) echo $viewcustomerdetails[0]['surname'].' '.$viewcustomerdetails[0]['firstname'].' '.$viewcustomerdetails[0]['mname']; ?></h4>
                                        <small class="text-muted h4 me-2"><?php if(isset($viewcustomerdetails[0]['customercategory'])) echo $viewcustomerdetails[0]['customercategory']; ?> Account</small><br><br>
                                        <small class="text-muted h4 me-2">Unique ID: <?php if(isset($viewcustomerdetails[0]['customernumber'])) echo $viewcustomerdetails[0]['customernumber']; ?></small>
                                    </div><!--end col-->
                                    <div class="col-md-5 text-md-end text-center">
                                        <ul class="list-unstyled social-icon social mb-0 mt-4">
                                            <li class="list-inline-item"><a href="index.php" class="rounded" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Home"><i class="mdi mdi-home"></i></a></li>
                                            <li class="list-inline-item"><a href="profile.php" class="rounded" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Profile"><i class="uil uil-user align-middle"></i></a></li>
                                            <li class="list-inline-item"><a href="invoices.php" class="rounded" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Invoices"><i class="mdi mdi-history"></i></a></li>
                                            <li class="list-inline-item"><a href="order.php" class="rounded" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Order History"><i class="glyphicon glyphicon-shopping-cart "></i></a></li>                                                 
                                            <li class="list-inline-item"><a href="payments.php" class="rounded" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Payments"><i class="mdi mdi-currency-ngn"></i></a></li>
                                            <li class="list-inline-item"><a href="messages.php" class="rounded" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Messages"><i class="glyphicon glyphicon-envelope"></i></a></li>
                                            <li class="list-inline-item"><a href="account-setting.php" class="rounded" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Settings"><i class="uil uil-cog align-middle"></i></a></li>
                                        </ul><!--end icon-->
                                    </div><!--end col-->
                                </div><!--end row-->
                            </div><!--end col-->
                        </div><!--end row-->
                    </div>
                </div>
            </div><!--end col-->
        </div><!--end row-->
    </div><!--ed container-->
</section><!--end section-->



        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>
        <script src="plugins/switchery/switchery.min.js"></script>