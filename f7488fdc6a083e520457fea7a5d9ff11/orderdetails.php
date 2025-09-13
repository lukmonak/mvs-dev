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
    if(isset($_SESSION['valid_user'])) $sales = getTotalMSales($conn);
    if(isset($_SESSION['valid_user'])) $orders = getNumberofOrders($conn);
    if(isset($_SESSION['valid_user'])) $stock = getItemsinStock($conn);
    if(isset($_SESSION['valid_user'])) $users = getUsers($conn);
    if(isset($_SESSION['valid_user'])) $viewcustomerdetails = getUnconfirmedInvoices($conn);
    if(isset($_SESSION['valid_user'], $_GET['invoiceno'])) $confirm = updatePaymentstatus($conn,$_GET['invoiceno']);
    if(isset($_SESSION['valid_user'])) $viewallcustomerdetails = getAllUserdetails($conn);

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
                                    <h4 class="fw-bold mb-0">Users List</h4>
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
                                            <th>Customer No</th>
                                            <th>Name</th>
                                            <th>Phone No</th>
                                            <th>Registration Date</th>
                                            <th>Account Type</th>
                                            <th>user Type</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                if(isset($viewallcustomerdetails) && count($viewallcustomerdetails) > 0){
                                                    for($i=0; $i < count($viewallcustomerdetails); $i++){
                                            ?>
                                        <tr>
                                            <td class="text-center">
                                                <?php if(isset($viewallcustomerdetails)) echo $i+1; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallcustomerdetails[$i]['customernumber'])) echo $viewallcustomerdetails[$i]['customernumber']; ?> 
                                            </td>
                                            <td class="p-3">
                                            <?php 
                                                if(isset($viewallcustomerdetails,$viewallcustomerdetails[$i],$viewallcustomerdetails[$i]['passporturl']) && is_file($viewallcustomerdetails[$i]['passporturl'])) {
                                                    $picurl = $viewallcustomerdetails[$i]['passporturl'];
                                                }
                                                else if(isset($viewallcustomerdetails,$viewallcustomerdetails[$i],$viewallcustomerdetails[$i]['passporturl']) && is_file("../images/user/".$viewallcustomerdetails[$i]['passporturl'])) {
                                                    $picurl = "../images/user/".$viewallcustomerdetails[$i]['passporturl'];
                                                }
                                                else if(isset($viewallcustomerdetails,$viewallcustomerdetails[$i],$viewallcustomerdetails[$i]['passporturl']) && is_file($viewallcustomerdetails[$i]['passporturl'])) {
                                                    $picurl = $viewallcustomerdetails[$i]['passporturl'];
                                                }
                                                else if(isset($viewallcustomerdetails,$viewallcustomerdetails[$i],$viewallcustomerdetails[$i]['passporturl']) && is_file("../images/users/".$viewallcustomerdetails[$i]['passporturl'])) {
                                                    $picurl = "../images/users/".$viewallcustomerdetails[$i]['passporturl'];
                                                }
                                                else {
                                                    $picurl = "../images/users/logo-icon.png";	
                                                }        
                                                
                                            ?>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="avatar avatar-ex-small rounded-circle shadow" alt="">
                                                    <span class="ms-2"><?php if(isset($viewallcustomerdetails[$i]['name'])) echo $viewallcustomerdetails[$i]['name']; ?> </span>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallcustomerdetails[$i]['phoneno'])) echo $viewallcustomerdetails[$i]['phoneno']; ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallcustomerdetails[$i]['entrydate'])) echo $viewallcustomerdetails[$i]['entrydate']; ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallcustomerdetails[$i]['customercategory'])) echo $viewallcustomerdetails[$i]['customercategory']; ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewallcustomerdetails[$i]['title'])){
                                                ?>
                                                <div class="badge bg-soft-success rounded px-3 py-1">
                                                    <?php if(isset($viewallcustomerdetails[$i]['title'])) echo $viewallcustomerdetails[$i]['title']; ?> 
                                                </div>
                                                <?php
                                                    } 
                                                ?> 
                                            </td>
                                            <td class="text-center">
                                                <a href="profile.php" class="btn btn-sm btn-primary">View Profile</a>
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