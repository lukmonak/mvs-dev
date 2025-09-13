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
    if(isset($_SESSION['valid_user'])) $vieworderhistory=getOrderHistory($conn,$_SESSION['valid_user']); 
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
                        <div class="d-flex justify-content-between p-4 bg-white shadow rounded-top">
                            <h4 class="fw-bold mb-0">Your Order History</h4>
                        </div>
                    <div class="row">
                        <?php
                            if(isset($vieworderhistory) && count($vieworderhistory) > 0){
                                for($i = 0; $i < count($vieworderhistory); $i++){
                            if(isset($i) && ($i+1)%2 > 0){
                        ?>
                        <div class="col-lg-6 col-12 mb-4 pb-2">
                            <div class="card blog blog-primary rounded border-0 shadow overflow-hidden">
                                <div class="row align-items-center g-0">
                                    <div class="col-md-6">
                                        <?php       
                                            if(isset($vieworderhistory,$vieworderhistory[$i],$vieworderhistory[$i]['imgurl']) && is_file($vieworderhistory[$i]['imgurl'])) {
                                                $picurl = $vieworderhistory[$i]['imgurl'];
                                            }
                                            else if(isset($vieworderhistory,$vieworderhistory[$i],$vieworderhistory[$i]['imgurl']) && is_file("../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$vieworderhistory[$i]['imgurl'])) {
                                                $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$vieworderhistory[$i]['imgurl'];
                                            }
                                            else if(isset($vieworderhistory,$vieworderhistory[$i],$vieworderhistory[$i]['imgurl']) && is_file($vieworderhistory[$i]['imgurl'])) {
                                                $picurl = $vieworderhistory[$i]['imgurl'];
                                            }
                                            else if(isset($vieworderhistory,$vieworderhistory[$i],$vieworderhistory[$i]['imgurl']) && is_file("../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$vieworderhistory[$i]['imgurl'])) {
                                                $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$vieworderhistory[$i]['imgurl'];
                                            }
                                            else {
                                                $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                            }
                                        ?>
                                        <a href="<?php if(isset($picurl)) echo $picurl;  ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="product_image" width="100%"></a>                                
                                        <div class="overlay bg-dark"></div>
                                        <div class="author">
                                            <h4 class="text-light date">&nbsp; &nbsp;&nbsp;Invoice Number:<br><?php if(isset($vieworderhistory[$i]['invoiceno'])) echo "&nbsp;&nbsp;&nbsp;".$vieworderhistory[$i]['invoiceno'] ?></h4>
                                        </div>
                                    </div><!--end col-->
                                    <div class="col-md-6">
                                        <div class="card-body content"> 
                                            <h6><a href="javascript:void(0)" class="card-title title text-dark"><?php if(isset($vieworderhistory[$i]['product'])) echo $vieworderhistory[$i]['product'] ?></a></h6>
                                            <p class="text-muted mb-0">Delivered to <?php if(isset($vieworderhistory[$i]['receipientaddress'])) echo $vieworderhistory[$i]['receipientaddress']; ?></p>
                                            <div class="post-meta d-flex justify-content-between mt-3">
                                                <ul class="list-unstyled mb-0">
                                                    <li class="list-inline-item me-2 mb-0"><i class="glyphicon glyphicon-shopping-cart"></i> Quantity Bought:  <?php if(isset($vieworderhistory[$i]['qty'])) echo $vieworderhistory[$i]['qty'] ?></li><br>
                                                    <li class="list-inline-item me-2 mb-0"><i class="uil uil-currency-ngn-alt"></i>Price:  <?php if(isset($vieworderhistory[$i]['price'])) echo number_format($vieworderhistory[$i]['price'],2) ?></li><br>
                                                    <li class="list-inline-item me-2 mb-0"><i class="uil uil-calendar-alt"></i>Amount Paid:  <?php if(isset($vieworderhistory[$i]['amount'])) echo number_format($vieworderhistory[$i]['amount'],2) ?></li><br><br>
                                                    <li class="list-inline-item me-2 mb-0"><i class="uil uil-heart me-1"></i>Date:<?php if(isset($vieworderhistory[$i]['entrydate'])) echo $vieworderhistory[$i]['entrydate'] ?></li>
                                                </ul>
                                                <h4><?php echo $i+1;  ?></h4>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                </div> <!--end row-->
                            </div><!--end blog post-->
                        </div><!--end col-->
                        <?php
                            }else{
                        ?>
                        <div class="col-lg-6 col-12 mb-4 pb-2">
                            <div class="card blog blog-primary rounded border-0 shadow overflow-hidden">
                                <div class="row align-items-center g-0">
                                    <div class="col-md-6 order-2 order-md-1">
                                        <div class="card-body content">
                                            <h6><a href="javascript:void(0)" class="card-title title text-dark"><?php if(isset($vieworderhistory[$i]['product'])) echo $vieworderhistory[$i]['product'] ?></a></h6>
                                            <p class="text-muted mb-0">Delivered to <?php if(isset($vieworderhistory[$i]['receipientaddress'])) echo $vieworderhistory[$i]['receipientaddress']; ?></p>
                                            <div class="post-meta d-flex justify-content-between mt-3">
                                                <ul class="list-unstyled mb-0">
                                                    <li class="list-inline-item me-2 mb-0"><i class="uil uil-user"></i> Quantity Bought:  <?php if(isset($vieworderhistory[$i]['qty'])) echo $vieworderhistory[$i]['qty'] ?></li><br>
                                                    <li class="list-inline-item me-2 mb-0"><i class="uil uil-currency-ngn-alt"></i>Price:  <?php if(isset($vieworderhistory[$i]['price'])) echo $vieworderhistory[$i]['price'] ?></li><br>
                                                    <li class="list-inline-item me-2 mb-0"><i class="uil uil-calendar-alt"></i>Amount Paid:  <?php if(isset($vieworderhistory[$i]['amount'])) echo $vieworderhistory[$i]['amount'] ?></li><br><br>
                                                    <li class="list-inline-item me-2 mb-0"><i class="uil uil-heart me-1"></i>Date:<?php if(isset($vieworderhistory[$i]['entrydate'])) echo $vieworderhistory[$i]['entrydate'] ?></li>
                                                </ul>
                                                <h4><?php echo $i+1;  ?></h4>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                    
                                    <div class="col-md-6 order-1 order-md-2">
                                        <?php
                                            if(isset($vieworderhistory,$vieworderhistory[$i],$vieworderhistory[$i]['imgurl']) && is_file($vieworderhistory[$i]['imgurl'])) {
                                                $picurl = $vieworderhistory[$i]['imgurl'];
                                            }
                                            else if(isset($vieworderhistory,$vieworderhistory[$i],$vieworderhistory[$i]['imgurl']) && is_file("../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$vieworderhistory[$i]['imgurl'])) {
                                                $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$vieworderhistory[$i]['imgurl'];
                                            }
                                            else if(isset($vieworderhistory,$vieworderhistory[$i],$vieworderhistory[$i]['imgurl']) && is_file($vieworderhistory[$i]['imgurl'])) {
                                                $picurl = $vieworderhistory[$i]['imgurl'];
                                            }
                                            else if(isset($vieworderhistory,$vieworderhistory[$i],$vieworderhistory[$i]['imgurl']) && is_file("../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$vieworderhistory[$i]['imgurl'])) {
                                                $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$vieworderhistory[$i]['imgurl'];
                                            }
                                            else {
                                                $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                            }
                                        ?>
                                        <a href="<?php if(isset($picurl)) echo $picurl;  ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="product_image" width="100%"></a> 
                                        <div class="overlay bg-dark"></div>
                                        <div class="author">
                                            <h4 class="text-light date">Invoice Number:<br><?php if(isset($vieworderhistory[$i]['invoiceno'])) echo $vieworderhistory[$i]['invoiceno'] ?></h4>
                                        </div>
                                    </div><!--end col-->
                                </div> <!--end row-->
                            </div><!--end blog post-->
                        </div><!--end col-->
                        <?php
                            }
                                }
                            }

                        ?>
                    </div><!--end row-->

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