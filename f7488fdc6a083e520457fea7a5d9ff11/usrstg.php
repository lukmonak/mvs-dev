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
    if(isset($_SESSION['valid_user'], $_GET['invoiceno'])) $confirm = updatePaymentstatus($conn,$_GET['invoiceno']);
    if(isset($_SESSION['valid_user'])) $viewusertype = getUserType($conn);
    if(isset($_SESSION['valid_user'])) $viewCustomerCategory = getCustomerCategory($conn);
    if(isset($_POST['update']) && (!empty($_POST))){
        unset($_POST['update']);
        $updatecustomercategory = updateCustomerCategory($conn,$_POST['customercategoryid'],$_POST['userid']);
    }

    if(isset($_POST['submit']) && (!empty($_POST))){
        unset($_POST['submit']);
        $updateusertype = updateUserType($conn,$_POST['usertypeid'],$_POST['userid']);
    }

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
                                    <h4 class="fw-bold mb-0">Users Account Settings</h4>
                                </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">

                                    <?php 
                                            if(isset($updateusertype) && ($updateusertype)===true) {
                                        ?>
                                        <script>
                                            alert('The customer priveledge has been set successfully');
                                            window.history(-1);
                                        </script>
                                        <?php                                            
                                            }
                                            else if(isset($updateusertype) && ($updateusertype)===false){
                                    ?>
                                        <script>
                                            alert('Unable to set customer's account type, please try again later');
                                            window.history(-1);
                                        </script>
                                    <?php 
                                        } 
                                        if(isset($updatecustomercategory) && ($updatecustomercategory)===true) {
                                    ?>
                                            <script>
                                                alert('Customer's category been set successfully');
                                                window.history(-1);
                                            </script>
                                            <?php                                            
                                                }
                                                else if(isset($updatecustomercategory) && ($updatecustomercategory)===false){
                                            ?>
                                            <script>
                                                alert('Unable to update the customer's category, please try again later');
                                                window.history(-1);
                                            </script>
                                    <?php } ?>
                                <div class="col-lg-6">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <a href="#" data-toggle="modal" data-target="#add-category" class="btn btn-lg btn-danger btn-block waves-effect m-t-20 waves-light">
                                                    <i class="fa fa-plus"></i> Set Account Type
                                                </a>
                                            </div>
                                        </div><br>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <a href="#" data-toggle="modal" data-target="#add-position" class="btn btn-lg btn-danger btn-block waves-effect m-t-20 waves-light">
                                                    <i class="fa fa-plus"></i> Set Account Category
                                                </a>
                                            </div>
                                        </div><br>
                                    </div>
                                </div>
                                                                       

                                <div class="card-box table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Customer No</th>
                                            <th>Name</th>
                                            <th>Phone No</th>
                                            <th>E-Mail</th>
                                            <th>Account Type</th>
                                            <th>user Type</th>
                                            <th>Registration Date</th>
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
                                                <?php if(isset($viewallcustomerdetails[$i]['email'])) echo $viewallcustomerdetails[$i]['email']; ?> 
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
                                                <?php if(isset($viewallcustomerdetails[$i]['entrydate'])) echo $viewallcustomerdetails[$i]['entrydate']; ?> 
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
                        <div class="row">
                            <!-- Modal Add Category -->
                            <div class="modal fade none-border" id="add-category">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title">Set Account Type for a Customer</h4>
                                        </div>
                                        <div class="modal-body p-20">
                                            <form method="post" class="form" id="frm" action="<?php echo $_SERVER['REQUEST_URI']; ?>">
                                                <div class="row">                                              
                                                    <div class="col-md-12">
                                                        <label class="control-label">Customer Name</label>
                                                        <select name="userid" class="form-control select2" >
                                                        <option value="" selected>Search a Customer from the database</option>
                                                        <?php 
                                                            if(isset($viewallcustomerdetails) && count($viewallcustomerdetails) > 0) {
                                                                for($i = 0; $i < count($viewallcustomerdetails); $i++){
                                                                    echo "<option value='".$viewallcustomerdetails[$i]['userid']."'>".$viewallcustomerdetails[$i]['name'].' ['.$viewallcustomerdetails[$i]['customernumber']."]</option>";   
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                    </div><br>
                                                    <div class="col-md-12">
                                                        <label class="control-label">Customer Priveledge</label>
                                                        <select name="usertypeid" class="form-control select2">
                                                            <option value="" selected>Select a usertype</option>
                                                            <?php 
                                                                if(isset($viewusertype) && count($viewusertype) > 0) {
                                                                    for($i = 0; $i < count($viewusertype); $i++){
                                                                        echo "<option value='".$viewusertype[$i]['usertypeid']."'>".$viewusertype[$i]['title']."</option>";   
                                                                    }
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                                    <button type="submit" name="submit" value="submit" class="btn btn-danger waves-effect waves-light save-category">Set Account Type</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END MODAL -->
                            <!-- Modal Set Customer Category -->
                            <div class="modal fade none-border" id="add-position"">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title">Set Customer Category</h4>
                                        </div>
                                        <div class="modal-body p-20">
                                            <form method="post" class="form" id="frm" action="<?php echo $_SERVER['REQUEST_URI']; ?>">
                                                <div class="row">                                              
                                                    <div class="col-md-12">

                                                        <label class="control-label">Customer Name</label>
                                                        <select name="userid" class="form-control select2" >
                                                        <option value="" selected>Search a Customer from the database</option>
                                                        <?php 
                                                            if(isset($viewallcustomerdetails) && count($viewallcustomerdetails) > 0) {
                                                                for($i = 0; $i < count($viewallcustomerdetails); $i++){
                                                                    echo "<option value='".$viewallcustomerdetails[$i]['userid']."'>".$viewallcustomerdetails[$i]['name']." [".$viewallcustomerdetails[$i]['customernumber']."]</option>";   
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="control-label">Customer Category</label>
                                                        <select name="customercategoryid" class="form-control select2">
                                                            <option value="" selected>Select a Category</option>
                                                            <?php 
                                                                if(isset($viewCustomerCategory) && count($viewCustomerCategory) > 0) {
                                                                    for($i = 0; $i < count($viewCustomerCategory); $i++){
                                                                        echo "<option value='".$viewCustomerCategory[$i]['customercategoryid']."'>".$viewCustomerCategory[$i]['customercategory']."</option>";   
                                                                    }
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                                    <button type="submit" name="update" value="update" class="btn btn-danger waves-effect waves-light save-category">Update Category</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END MODAL -->
                        </div> <!-- end row -->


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