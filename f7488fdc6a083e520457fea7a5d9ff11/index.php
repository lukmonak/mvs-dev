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
    $viewallunconfirmedinvoices = getUnconfirmedInvoices($conn,'0');
    if(isset($_GET['invoiceno'])) $confirm = updatePaymentstatus($conn,$_GET['invoiceno']);

    $a = confirmationrateA($conn);
    $b = confirmationrateB($conn);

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
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Welcome back, <?php echo $_SESSION['firstname'] ?>!</h6>
                                <h5 class="mb-0">Dashboard</h5>
                            </div>
                        </div>
                    
                        <div class="row row-cols-xl-5 row-cols-md-2 row-cols-1">
                            <div class="col mt-4">
                                <a href="#!" class="features feature-primary d-flex justify-content-between align-items-center bg-white rounded shadow p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon text-center rounded-pill">
                                            <i class="uil uil-user-circle fs-4 mb-0"></i>
                                        </div>
                                        <div class="flex-1 ms-3">
                                            <h6 class="mb-0 text-muted">Visitor</h6>
                                            <p class="fs-5 text-dark fw-bold mb-0"><span class="counter-value" data-target="">--</span></p>
                                        </div>
                                    </div>
                                </a>
                            </div><!--end col-->
                            
                            <div class="col mt-4">
                                <a href="#!" class="features feature-primary d-flex justify-content-between align-items-center bg-white rounded shadow p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon text-center rounded-pill">
                                        <i class="mdi mdi-currency-ngn pull-right text-dark"></i>
                                        </div>
                                        <div class="flex-1 ms-3">
                                            <h6 class="text-pink text-uppercase mm-0 m-t-10">Revenue</h6>
                                            <p class="fs-5 text-dark fw-bold mb-0"><span data-plugin="counterup"><?php if(isset($sales)) echo number_format(($sales),2);?></span></p>
                                        </div>
                                    </div>
                                </a>
                            </div><!--end col-->
                            
                            <div class="col mt-4">
                                <a href="#!" class="features feature-primary d-flex justify-content-between align-items-center bg-white rounded shadow p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon text-center rounded-pill">
                                            <i class="uil uil-shopping-bag fs-4 mb-0"></i>
                                        </div>
                                        <div class="flex-1 ms-3">
                                            <h6 class="mb-0 text-muted">Orders</h6>
                                            <p class="fs-5 text-dark fw-bold mb-0"><span data-plugin="counterup"><?php if(isset($orders)) echo $orders; ?></span></p>
                                        </div>
                                    </div>
                                </a>
                            </div><!--end col-->
                            <div class="col mt-4">
                                <a href="#!" class="features feature-primary d-flex justify-content-between align-items-center bg-white rounded shadow p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon text-center rounded-pill">
                                            <i class="uil uil-store fs-4 mb-0"></i>
                                        </div>
                                        <div class="flex-1 ms-3">
                                            <h6 class="mb-0 text-muted">Stock</h6>
                                            <p class="fs-5 text-dark fw-bold mb-0"><span data-plugin="counterup"><?php if(isset($stock)) echo $stock; ?></span></p>
                                        </div>
                                    </div>
                                </a>
                            </div><!--end col-->
                            
                            <div class="col mt-4">
                                <a href="#!" class="features feature-primary d-flex justify-content-between align-items-center bg-white rounded shadow p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon text-center rounded-pill">
                                            <i class="uil uil-users-alt fs-4 mb-0"></i>
                                        </div>
                                        <div class="flex-1 ms-3">
                                            <h6 class="mb-0 text-muted">Users</h6>
                                            <p class="fs-5 text-dark fw-bold mb-0"><span data-plugin="counterup"><?php if(isset($users)) echo $users; ?></span></p>
                                        </div>
                                    </div>
                                </a>
                            </div><!--end col-->
                        </div><!--end row-->

                        <div class="row">
                            <div class="col-xl-12 mt-4">
                                <div class="progress-box  p-4 bg-white">
                                    <h6 class="title text-success">Payment confirmation Progress</h6>
                                    <div class="progress">
                                        <div class="progress-bar position-relative bg-primary" style="width:<?php if(isset($a,$b)) echo ($a/$b)*100; ?>%;">
                                        <div class="progress-value d-block text-muted h6"><?php if(isset($a,$b)) echo ($a/$b)*100; ?>%</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between p-4 bg-white shadow rounded-top">
                                    <h4 class="fw-bold mb-0">New Order List</h4>
                                </div>

                                <?php 
                                    if(isset($confirm) && $confirm==true){
                                ?>
                                <script>
                                    alert('You have successully confirm this payment');
                            window.location.href='index.php';
                                </script>
                                <?php                                            
                                    }
                                    else  if(isset($confirm) && $confirm==false){
                                ?>
                                
                                <script>
                                    alert('Unable to confirm this payment');
                                        window.location.href='index.php';
                                </script>
                                <?php
                                    }
                                ?>
                                <div class="card-box table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Invoice No</th>
                                            <th>Customer</th>
                                            <th>Phone No</th>
                                            <th>Amount</th>
                                            <th>Generate(Date)</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                if(isset($viewallunconfirmedinvoices) && count($viewallunconfirmedinvoices) > 0){
                                                    for($i=0; $i < count($viewallunconfirmedinvoices); $i++){
                                            ?>
                                        <tr>
                                            <td class="text-center">
                                                <?php if(isset($viewallunconfirmedinvoices)) echo $i+1; ?>
                                            </td>
                                            <td> 
                                                <?php if(isset($viewallunconfirmedinvoices[$i]['invoiceno'])) echo $viewallunconfirmedinvoices[$i]['invoiceno']; ?> 
                                            </td>
                                            <td class="p-3">
                                            <?php 
                                                if(isset($viewallunconfirmedinvoices,$viewallunconfirmedinvoices[$i],$viewallunconfirmedinvoices[$i]['passporturl']) && is_file($viewallunconfirmedinvoices[$i]['passporturl'])) {
                                                    $picurl = $viewallunconfirmedinvoices[$i]['passporturl'];
                                                }
                                                else if(isset($viewallunconfirmedinvoices,$viewallunconfirmedinvoices[$i],$viewallunconfirmedinvoices[$i]['passporturl']) && is_file("../images/user/".$viewallunconfirmedinvoices[$i]['passporturl'])) {
                                                    $picurl = "../images/user/".$viewallunconfirmedinvoices[$i]['passporturl'];
                                                }
                                                else if(isset($viewallunconfirmedinvoices,$viewallunconfirmedinvoices[$i],$viewallunconfirmedinvoices[$i]['passporturl']) && is_file($viewallunconfirmedinvoices[$i]['passporturl'])) {
                                                    $picurl = $viewallunconfirmedinvoices[$i]['passporturl'];
                                                }
                                                else if(isset($viewallunconfirmedinvoices,$viewallunconfirmedinvoices[$i],$viewallunconfirmedinvoices[$i]['passporturl']) && is_file("../images/users/".$viewallunconfirmedinvoices[$i]['passporturl'])) {
                                                    $picurl = "../images/users/".$viewallunconfirmedinvoices[$i]['passporturl'];
                                                }
                                                else {
                                                    $picurl = "../images/users/logo-icon.png";	
                                                }        
                                                
                                            ?>
                                                <a href="profile.php" class="text-dark">
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="avatar avatar-ex-small rounded-circle shadow" alt="">
                                                        <span class="ms-2"><?php if(isset($viewallunconfirmedinvoices[$i]['name'])) echo $viewallunconfirmedinvoices[$i]['name']; ?> </span>
                                                    </div>
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallunconfirmedinvoices[$i]['phoneno'])) echo $viewallunconfirmedinvoices[$i]['phoneno']; ?> 
                                            </td>
                                            <td class="text-right">
                                                <?php if(isset($viewallunconfirmedinvoices[$i]['amount'])) echo number_format($viewallunconfirmedinvoices[$i]['amount'],2); ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallunconfirmedinvoices[$i]['entrydate'])) echo $viewallunconfirmedinvoices[$i]['entrydate']; ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallunconfirmedinvoices[$i]['status'])){
                                                ?>
                                                <div class="badge bg-soft-success rounded px-3 py-1">
                                                    Paid
                                                </div>
                                                <?php
                                                    } 
                                                ?> 
                                            </td>
                                            <td class="text-center">
                                                <a href="index.php?invoiceno=<?php if(isset($viewallunconfirmedinvoices[$i]['invoiceno'])) echo $viewallunconfirmedinvoices[$i]['invoiceno']; ?>"class="btn btn-sm btn-primary">Confirm Payment</button>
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