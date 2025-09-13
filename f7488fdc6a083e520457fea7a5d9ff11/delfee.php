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
    if(isset($_SESSION['valid_user'])) $viewCustomerCategory = getCustomerCategory($conn);

    if(isset($_POST['submit']) && (!empty($_POST))){
        unset($_POST['submit']);
        $adddel = addDataGeneral($conn,$_POST,'deliveryfee'); 
    }

    if(isset($_SESSION['valid_user']))  $viewdeliveryfee = getDeleiveryFees($conn);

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
                                    <h4 class="fw-bold mb-0">Locations and Delivery Fees </h4>
                                </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">

                                    <?php 
                                            if(isset($adddel) && ($adddel)===true) {
                                        ?>
                                        <script>
                                            alert('Delivery location and fees have been added to the database successfully');
                                            window.history(-1);
                                        </script>
                                        <?php                                            
                                            }
                                            else if(isset($adddel) && ($adddel)===false){
                                    ?>
                                        <script>
                                            alert('Unable to set delivery fee and location, please try again later');
                                            window.history(-1);
                                        </script>
                                    <?php 
                                        } 
                                    ?>
                                <div class="col-lg-6">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <a href="#" data-toggle="modal" data-target="#add-category" class="btn btn-lg btn-danger btn-block waves-effect m-t-20 waves-light">
                                                    <i class="fa fa-plus"></i> Set Deiivery Fee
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
                                            <th>Location</th>
                                            <th>Amount</th>
                                            <th>Added by</th>
                                            <th>Added On</th>
                                            <th>Modified By</th>
                                            <th>Modified On</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                if(isset($viewdeliveryfee) && count($viewdeliveryfee) > 0){
                                                    for($i=0; $i < count($viewdeliveryfee); $i++){
                                            ?>
                                        <tr>
                                            <td class="text-center">
                                                <?php if(isset($viewdeliveryfee)) echo $i+1; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewdeliveryfee[$i]['location'])) echo $viewdeliveryfee[$i]['location']; ?> 
                                            </td>
                                            <td class="p-3">

                                                <div class="d-flex align-items-center">
                                                    <span class="ms-2"><?php if(isset($viewdeliveryfee[$i]['amount'])) echo $viewdeliveryfee[$i]['amount']; ?> </span>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewdeliveryfee[$i]['entryby'])) echo $viewdeliveryfee[$i]['entryby']; ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewdeliveryfee[$i]['entrydate'])) echo $viewdeliveryfee[$i]['entrydate']; ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewdeliveryfee[$i]['modifyby'])) echo $viewdeliveryfee[$i]['modifyby']; ?> 
                                            </td>
                                            <td class="text-center">
                                                <?php if(isset($viewdeliveryfee[$i]['modifydate'])) echo $viewdeliveryfee[$i]['modifydate']; ?> 
                                            </td>
                                            <td class="text-center">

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
                                                        <label class="control-label">Location</label>
                                                        <input name="location" class="form-control input-text" type="text" value="<?php if(isset($_POST['location'])) echo $_POST['location']; ?>">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="control-label">Amount</label>
                                                        <input name="amount" class="form-control input-text" type="text" value="<?php if(isset($_POST['amount'])) echo $_POST['amount']; ?>">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                                    <button type="submit" name="submit" value="submit" class="btn btn-danger waves-effect waves-light save-category">Add Delivery Location</button>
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