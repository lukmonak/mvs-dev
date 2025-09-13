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
    $users = getUsers($conn);
    $viewallunconfirmedinvoices = getUnconfirmedInvoices($conn,'1');
    $a = confirmationrateA($conn);
    $b = confirmationrateB($conn);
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
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Welcome back, <?php echo $_SESSION['firstname'] ?>!</h6>
                                <h5 class="mb-0">Dashboard</h5>
                            </div>
                        </div>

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
                                    <h4 class="fw-bold mb-0">Order List</h4>
                                </div>
                                <div class="card-box table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Invoice No</th>
                                            <th>Customer</th>
                                            <th>Phone No</th>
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
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="avatar avatar-ex-small rounded-circle shadow" alt="">
                                                    <span class="ms-2"><?php if(isset($viewallunconfirmedinvoices[$i]['name'])) echo $viewallunconfirmedinvoices[$i]['name']; ?> </span>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallunconfirmedinvoices[$i]['phoneno'])) echo $viewallunconfirmedinvoices[$i]['phoneno']; ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallunconfirmedinvoices[$i]['status']) && $viewallunconfirmedinvoices[$i]['status']==1){
                                                ?>
                                                <div class="badge bg-soft-success rounded px-3 py-1">
                                                    Payment Confirmed
                                                </div>
                                                <?php
                                                    } 
                                                ?> 
                                            </td>
                                            <td class="text-center">
                                                <a href="invoicesdtl.php?invoiceno=<?php if(isset($viewallunconfirmedinvoices[$i]['invoiceno'])) echo $viewallunconfirmedinvoices[$i]['invoiceno']; ?>" class="btn btn-sm btn-primary">Preview</button>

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
                <?php rep_footer(); ?>        

            </main>
    <?php 
        }
            }
    ?>
    </body>

</html>