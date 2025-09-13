<?php
    session_start();
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    $productcategory = getProductCategory($conn);
    if(isset($_REQUEST['id'])) $viewproductdetails = getProductDetails($conn,$_REQUEST['id']);
    if(isset($_REQUEST['sid'])) $viewrelatedproducts = getRelatedProducts($conn,$_REQUEST['sid']);
    template_header('Monkem Varieties Store:: '.$viewproductdetails[0]['brand'].' '.$viewproductdetails[0]['name']);
?>

    <body>
        <!-- Loader -->
        <!-- <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div> -->
        <!-- Loader -->
        
        <!-- Navbar STart -->
            <?php if(isset($_SESSION['login']) && (is_file("inc/navbar.php"))) include_once("inc/navbar.php"); else navbar();?>
        <!-- Navbar End -->
        
        <!-- Hero Start -->
        <section class="bg-half-170 bg-light d-table w-100">
            <div class="container">
                <div class="row mt-5 justify-content-center">
                    <div class="col-lg-12 text-center">
                        <div class="pages-heading">
                            <h4 class="title mb-0"> <?php if(isset($viewproductdetails[0]['brand'],$viewproductdetails[0]['name']))  echo $viewproductdetails[0]['brand'].' '.$viewproductdetails[0]['name'];?> </h4>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
                
                <div class="position-breadcrumb">
                    <nav aria-label="breadcrumb" class="d-inline-block">
                        <ul class="breadcrumb bg-white rounded shadow mb-0 px-4 py-2">
                            <li class="breadcrumb-item"><a href="index.php">Monkem Varieties Store</a></li>
                            <li class="breadcrumb-item"><a href="shop-grids.php">Shop</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Product Details</li>
                        </ul>
                    </nav>
                </div>
            </div> <!--end container-->
        </section><!--end section-->
        <div class="position-relative">
            <div class="shape overflow-hidden text-white">
                <svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
                </svg>
            </div>
        </div>
        <!-- Hero End -->
            <section class="section pb-0">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <div class="tiny-single-item">
                                <?php
                                    if(isset($viewproductdetails,$viewproductdetails[0],$viewproductdetails[0]['imgurl']) && is_file($viewproductdetails[0]['imgurl'])) {
                                        $picurl = $viewproductdetails[0]['imgurl'];
                                    }
                                    else if(isset($viewproductdetails,$viewproductdetails[0],$viewproductdetails[0]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewproductdetails[0]['imgurl'])) {
                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewproductdetails[0]['imgurl'];
                                    }
                                    else if(isset($viewproductdetails,$viewproductdetails[0],$viewproductdetails[0]['imgurl']) && is_file($viewproductdetails[0]['imgurl'])) {
                                        $picurl = $viewproductdetails[0]['imgurl'];
                                    }
                                    else if(isset($viewproductdetails,$viewproductdetails[0],$viewproductdetails[0]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewproductdetails[0]['imgurl'])) {
                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewproductdetails[0]['imgurl'];
                                    }
                                    else {
                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                    }
                                ?>
                                <a href="proddetails.php?sid=<?php echo $viewproductdetails[0]['catid']; ?>&id=<?php echo $viewproductdetails[0]['productid']; ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt=""></a>
                                    
                            </div>
                        </div><!--end col-->
                            <div class="col-md-7 mt-4 mt-sm-0 pt-2 pt-sm-0">
                                <div class="section-title ms-md-4">
                                    <h4 class="title"><?php if(isset($viewproductdetails[0]['brand'],$viewproductdetails[0]['name']))  echo $viewproductdetails[0]['brand'].' '.$viewproductdetails[0]['name'];?></h4>
                                    <h5 class="text-muted"><?php  if(isset($_SESSION['customercategoryid'],$viewproductdetails[0]['sellprice'],$viewproductdetails[0]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewproductdetails[0]['dropshippingprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproductdetails[0]['dropshippingprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproductdetails[0]['sellprice'],2).'</del>'; 
                                                
                                    else if(isset($viewproductdetails[0]['sellprice'],$viewproductdetails[0]['newprice']) && ($viewproductdetails[0]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproductdetails[0]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproductdetails[0]['sellprice'],2).'</del>'; 
                                    else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproductdetails[0]['sellprice'],2);?></h5>
                                    <ul class="list-unstyled text-warning h5 mb-0">
                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                    </ul>
                                    
                                    <h5 class="mt-4 py-2">Overview :</h5>
                                    <p class="text-muted"><?php if(isset($viewproductdetails[0]['overview']))  echo $viewproductdetails[0]['overview'];?>.</p>            

                                    </div><!--end row-->
                                    <form method="post" class="form" id="frm" action="shopcart.php">
                                        <input type="hidden" name="productid[]" value="<?php echo  $viewproductdetails[0]['productid']; ?>">
                                        <!-- <input type="hidden" name="qty[]" value="1">                             -->
                                        <input type="hidden" name="name[]" value="<?php if(isset($viewproductdetails[0]['name']))  echo $viewproductdetails[0]['name'];?> ">                            
                                        <input type="hidden" name="brand[]" value="<?php if(isset($viewproductdetails[0]['brand']))  echo $viewproductdetails[0]['brand'];?> ">    

                                        <input type="hidden" name="img[]" value="<?php if(isset($viewproductdetails[0]['imgurl']))  echo $viewproductdetails[0]['imgurl'];?>">                            
                                        
                                        <input type="hidden" name="price[]" value="<?php  if(isset($_SESSION['customercategoryid'],$viewproductdetails[0]['sellprice'],$viewproductdetails[0]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewproductdetails[0]['dropshippingprice'])>0) echo $viewproductdetails[0]['dropshippingprice'];
                                                    
                                                    else if(isset($viewproductdetails[0]['sellprice'],$viewproductdetails[0]['newprice']) && ($viewproductdetails[0]['newprice'])>0) echo $viewproductdetails[0]['newprice']; else echo $viewproductdetails[0]['sellprice'];?>">
                                        <?php 
                                            if(isset($viewproductdetails[0]['avail']) && $viewproductdetails[0]['avail']==0){ 
                                                echo "<div class='py-2 bg-soft-dark rounded-bottom out-stock'>
                                                        <h6 class='mb-0 text-center'>Out of stock</h6></div>";
                                            }
                                            else{
                                        ?>
                                        <div class="row mt-4">
                                            <br><br><br>
                                            <div class="col-lg-6 col-12 mt-4 mt-lg-0">
                                                <div class="d-flex shop-list align-items-center">
                                                    <h6 class="mb-0">Quantity:</h6>
                                                    <div class="qty-icons ms-3">
                                                    <button type="button" onclick="updateQuantity(this, -1)" class="btn btn-icon btn-soft-primary minus">-</button>
                                                        <input min="1" name="qty[]" value="<?php echo isset($_POST['qty']) ? $_POST['qty'] : '1'; ?>" type="number" class="btn btn-icon btn-soft-primary qty-btn qty">
                                                    <button type="button" onclick="updateQuantity(this, 1)" class="btn btn-icon btn-soft-primary plus">+</button>
                                                    </div>
                                                </div>
                                            </div><!--end col-->
                                        </div>
                                            <a href="shop-grids.php" class="btn btn-primary">Shop Now</a> <button type="submit" name="add-to-cart" class="btn btn-soft-primary ms-2"><i data-feather="shopping-cart" class="icons"></i> Add to Cart</button>
                                        <?php
                                            }
                                        ?>
                                    </form>
                                    <div class="mt-4 pt-2">
                                        <!-- <a href="shopcart.php?sid=<?php echo $viewproductdetails[0]['catid']; ?>&id=<?php echo $viewproductdetails[0]['productid']; ?>&product=<?php if(isset($viewproductdetails[0]['name']))  echo $viewproductdetails[0]['name'];?>&brand=<?php if(isset($viewproductdetails[0]['brand']))  echo $viewproductdetails[0]['brand'];?>&price=<?php if(isset($viewproductdetails[0]['sellprice'],$viewproductdetails[0]['newprice']) && ($viewproductdetails[0]['newprice'])>0) echo $viewproductdetails[0]['newprice']; else echo $viewproductdetails[0]['sellprice'];?>" class="btn btn-soft-primary ms-2">Add to Cart</a> -->
                                    </div>
                                    <!-- AddToAny BEGIN -->
                                        <div class="a2a_kit a2a_kit_size_32 a2a_default_style">
                                        <a class="a2a_dd" href="https://www.addtoany.com/share"></a>
                                        <a class="a2a_button_telegram"></a>
                                        <a class="a2a_button_whatsapp"></a>
                                        <a class="a2a_button_twitter"></a>
                                        <a class="a2a_button_x"></a>
                                        <a class="a2a_button_facebook"></a>
                                        <a class="a2a_button_linkedin"></a>
                                        <a class="a2a_button_copy_link"></a>
                                        <a class="a2a_button_pinterest"></a>
                                        </div>
                                        <script async src="https://static.addtoany.com/menu/page.js"></script>
                                    <!-- AddToAny END -->
                                </div>
                            </div><!--end col-->
                    </div><!--end row-->
                </div><!--end container-->
                <div class="container mt-100 mt-60">
                    <div class="row">
                        <div class="col-12">
                            <ul class="nav nav-pills shadow flex-column flex-sm-row d-md-inline-flex mb-0 p-1 bg-white rounded position-relative overflow-hidden" id="pills-tab" role="tablist">
                                <li class="nav-item m-1">
                                    <a class="nav-link py-2 px-5 active rounded" id="description-data" data-bs-toggle="pill" href="#description" role="tab" aria-controls="description" aria-selected="false">
                                        <div class="text-center">
                                            <h6 class="mb-0">Description</h6>
                                        </div>
                                    </a><!--end nav link-->
                                </li><!--end nav item-->
                                
                                <li class="nav-item m-1">
                                    <a class="nav-link py-2 px-5 rounded" id="additional-info" data-bs-toggle="pill" href="#additional" role="tab" aria-controls="additional" aria-selected="false">
                                        <div class="text-center">
                                            <h6 class="mb-0">Additional Information</h6>
                                        </div>
                                    </a><!--end nav link-->
                                </li><!--end nav item-->

                                <li class="nav-item m-1">
                                    <a class="nav-link py-2 px-5 rounded" id="review-comments" data-bs-toggle="pill" href="#review" role="tab" aria-controls="review" aria-selected="false">
                                        <div class="text-center">
                                            <h6 class="mb-0">Review</h6>
                                        </div>
                                    </a><!--end nav link-->
                                </li><!--end nav item-->
                            </ul>
                            
                            <div class="tab-content mt-5" id="pills-tabContent">
                                <div class="card border-0 tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-data">
                                    <p class="text-muted mb-0">
                                        <?php if(isset($viewproductdetails[0]['description']))  echo $viewproductdetails[0]['description'];?>.
                                    </p>
                                </div>
                                <div class="card border-0 tab-pane fade show active" id="additional" role="tabpanel" aria-labelledby="description-info">
                                    <p class="text-muted mb-0">
                                        <?php if(isset($viewproductdetails[0]['additionalinfo']))  echo $viewproductdetails[0]['additionalinfo'];?>.
                                    </p>
                                </div>
                                <div class="card border-0 tab-pane fade" id="review" role="tabpanel" aria-labelledby="review-comments">
                                    <div class="row">
                                        <div class="col-lg-6 mt-4 mt-lg-0 pt-2 pt-lg-0">
                                            <form class="ms-lg-4">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h5>Add your review:</h5>
                                                    </div>
                                                    <div class="col-md-12 mt-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Your Review:</label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="message-circle" class="fea icon-sm icons"></i>
                                                                <textarea id="message" placeholder="Your Comment" rows="5" name="message" class="form-control ps-5" required=""></textarea>
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->
                
                                                    <div class="col-lg-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Name <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="user" class="fea icon-sm icons"></i>
                                                                <input id="name" name="name" type="text" placeholder="Name" class="form-control ps-5" required="">
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->
                
                                                    <div class="col-lg-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Your Email <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="mail" class="fea icon-sm icons"></i>
                                                                <input id="email" type="email" placeholder="Email" name="email" class="form-control ps-5" required="">
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->
                
                                                    <div class="col-md-12">
                                                        <div class="send d-grid">
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </div>
                                                    </div><!--end col-->
                                                </div><!--end row-->
                                            </form><!--end form-->
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!--end container-->

                <div class="container mt-100 mt-60">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-0">Related Products</h5>
                        </div><!--end col-->

                        <div class="col-12 mt-4">
                            <div class="tiny-four-item">
                                <?php 
                                    if(isset($viewrelatedproducts) && count($viewrelatedproducts) > 0) {
                                        for($i = 0; $i < count($viewrelatedproducts); $i++){
                                            // print_r($viewrelatedproducts);        
                                ?>
                                <div class="tiny-slide">
                                    <div class="card shop-list border-0 position-relative m-2">
                                        <ul class="label list-unstyled mb-0">
                                            <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-danger">Hot</a></li>
                                        </ul>
                                        <div class="shop-image position-relative overflow-hidden rounded shadow">
                                            <?php
                                                if(isset($viewrelatedproducts,$viewrelatedproducts[$i],$viewrelatedproducts[$i]['imgurl']) && is_file($viewrelatedproducts[$i]['imgurl'])) {
                                                    $picurl = $viewrelatedproducts[$i]['imgurl'];
                                                }
                                                else if(isset($viewrelatedproducts,$viewrelatedproducts[$i],$viewrelatedproducts[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewrelatedproducts[$i]['imgurl'])) {
                                                    $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewrelatedproducts[$i]['imgurl'];
                                                }
                                                else if(isset($viewrelatedproducts,$viewrelatedproducts[$i],$viewrelatedproducts[$i]['imgurl']) && is_file($viewrelatedproducts[$i]['imgurl'])) {
                                                    $picurl = $viewrelatedproducts[$i]['imgurl'];
                                                }
                                                else if(isset($viewrelatedproducts,$viewrelatedproducts[$i],$viewrelatedproducts[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewrelatedproducts[$i]['imgurl'])) {
                                                    $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewrelatedproducts[$i]['imgurl'];
                                                }
                                                else {
                                                    $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                                }
                                            ?>
                                            <a href="proddetails.php?sid=<?php echo $viewrelatedproducts[$i]['catid']; ?>&id=<?php echo $viewrelatedproducts[$i]['productid']; ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="100%" class="img-fluid" alt=""></a>
                                            <a href="proddetails.php?sid=<?php echo $viewrelatedproducts[$i]['catid']; ?>&id=<?php echo $viewrelatedproducts[$i]['productid']; ?>" class="overlay-work">
                                                <img src="src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="">
                                            </a>
                                            <ul class="list-unstyled shop-icons">
                                                <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                <li class="mt-2"><a href="#" data-bs-toggle="modal" data-bs-target="#productview" onclick="setProductViewModal('<?php echo $viewrelatedproducts[$i]['productid']; ?>', '<?php echo htmlspecialchars($viewrelatedproducts[$i]['name']); ?>', '<?php echo htmlspecialchars($viewrelatedproducts[$i]['description']); ?>', '<?php echo $picurl; ?>', '<?php  if(isset($_SESSION['customercategoryid'],$viewrelatedproducts[$i]['sellprice'],$viewrelatedproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewrelatedproducts[$i]['dropshippingprice'])>0) echo htmlspecialchars(number_format($viewrelatedproducts[$i]['dropshippingprice'],2)); else if(isset($viewrelatedproducts[$i]['sellprice'],$viewrelatedproducts[$i]['newprice']) && ($viewrelatedproducts[$i]['newprice'])>0) echo htmlspecialchars(number_format($viewrelatedproducts[$i]['newprice'],2)); else echo htmlspecialchars(number_format($viewrelatedproducts[$i]['sellprice'],2));?>')" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                <form method="post" class="form" id="frm" action="shopcart.php">
                                                    <input type="hidden" name="productid[]" value="<?php echo  $viewrelatedproducts[$i]['productid']; ?>">
                                                    <!-- <input type="hidden" name="qty[]" value="1">                             -->
                                                    <input type="hidden" name="name[]" value="<?php if(isset($viewrelatedproducts[$i]['name']))  echo $viewrelatedproducts[$i]['name'];?> ">                            
                                                    <input type="hidden" name="brand[]" value="<?php if(isset($viewrelatedproducts[$i]['brand']))  echo $viewrelatedproducts[$i]['brand'];?> ">    

                                                    <input type="hidden" name="img[]" value="<?php if(isset($viewrelatedproducts[$i]['imgurl']))  echo $viewrelatedproducts[$i]['imgurl'];?>">                            
                                                    
                                                    <input type="hidden" name="price[]" value="<?php  if(isset($_SESSION['customercategoryid'],$viewrelatedproducts[$i]['sellprice'],$viewrelatedproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewrelatedproducts[$i]['dropshippingprice'])>0) echo $viewrelatedproducts[$i]['dropshippingprice'];
                                                                
                                                                else if(isset($viewrelatedproducts[$i]['sellprice'],$viewrelatedproducts[$i]['newprice']) && ($viewrelatedproducts[$i]['newprice'])>0) echo $viewrelatedproducts[$i]['newprice']; else echo $viewrelatedproducts[$i]['sellprice'];?>">                                                            
                                                                    <input min="1" name="qty[]" value="1" type="hidden" class="btn btn-icon btn-soft-primary qty-btn qty">
                                                                
                                            <?php 
                                                if(isset($viewrelatedproducts[$i]['avail']) && $viewrelatedproducts[$i]['avail'] > 0){ echo "<button type='submit' name='add-to-cart' class='btn btn-icon btn-pills btn-soft-primary'><i data-feather='shopping-cart' class='icons'></i> <li class='mt-2'></button>";}
                                                else{
                                                    echo "__";
                                                }
                                            ?>
                                                    </i></li>
                                                </form>                                        
                                            </ul>
                                        </div>
                                        <div class="card-body content pt-4 p-2">
                                            <a href="proddetails.php?sid=<?php echo $viewrelatedproducts[$i]['catid']; ?>&id=<?php echo $viewrelatedproducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($viewrelatedproducts[$i]['name'],$viewrelatedproducts[$i]['brand'])) echo $viewrelatedproducts[$i]['brand'].' '.$viewrelatedproducts[$i]['name']; ?></a>
                                            <div class="d-flex justify-content-between mt-1">
                                                <?php 
                                                    if(isset($viewrelatedproducts[$i]['avail']) && $viewrelatedproducts[$i]['avail']==0){
                                                ?>
                                                <br><br>                                                                <h6 class="out-stock mb-0 text-center">Out of stock</h6>
                                                           
                                                <?php
                                                    }
                                                    else{
                                                ?>
                                                <h6 class="text-dark small fst-italic mb-0 mt-1">
                                                    <?php 
                                                        if(isset($_SESSION['customercategoryid'],$viewrelatedproducts[$i]['sellprice'],$viewrelatedproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewrelatedproducts[$i]['dropshippingprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrelatedproducts[$i]['dropshippingprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrelatedproducts[$i]['sellprice'],2).'</del>'; 
                                                        
                                                        else if(isset($viewrelatedproducts[$i]['sellprice'],$viewrelatedproducts[$i]['newprice']) && ($viewrelatedproducts[$i]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrelatedproducts[$i]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrelatedproducts[$i]['sellprice'],2).'</del>'; 
                                                        else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrelatedproducts[$i]['sellprice'],2);
                                                    ?>
                                                </h6>
                                                <?php
                                                    }
                                                ?>
                                                <ul class="list-unstyled text-warning mb-0">
                                                    <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                        }
                                    }
                                ?>                            
                            </div>
                        </div><!--end col-->
                        <div class="d-flex align-items-center justify-content-between">
                            <a href="proddetails.php" class="text-dark align-items-center">
                                <span class="pro-icons"></span>
                            </a>

                            <a href="index.php" class="btn btn-lg btn-pills btn-icon btn-soft-primary"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home icons"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></a>
                            
                            <a href="proddetails.php" class="text-dark align-items-center">
                                <span class="pro-icons"></span>
                            </a>
                        </div>
                    </div><!--end row-->
                </div><!--end container-->

                <div class="container-fluid mt-100 mt-60 px-0">
                    <div class="py-5 bg-light">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-12">

                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end container-->
                    </div><!--end div-->
                </div>
            </section><!--end section-->
        <!-- Footer Start -->
        <?php
            template_footer();
        ?>
        <!-- Footer End -->

        <!-- Back to top -->
        <a href="#" onclick="topFunction()" id="back-to-top" class="back-to-top fs-5"><i data-feather="arrow-up" class="fea icon-sm icons align-middle"></i></a>
        <!-- Back to top -->

        <!-- Style switcher -->
        <div id="style-switcher" class="bg-light border p-3 pt-2 pb-2" onclick="toggleSwitcher()">
            <div>
                <h6 class="title text-center">Select Your Color</h6>
                <ul class="pattern">
                    <li class="list-inline-item">
                        <a class="color1" href="javascript: void(0);" onclick="setColor('default')"></a>
                    </li>
                    <li class="list-inline-item">
                        <a class="color2" href="javascript: void(0);" onclick="setColor('green')"></a>
                    </li>
                    <li class="list-inline-item">
                        <a class="color3" href="javascript: void(0);" onclick="setColor('purple')"></a>
                    </li>
                    <li class="list-inline-item">
                        <a class="color4" href="javascript: void(0);" onclick="setColor('red')"></a>
                    </li>
                    <li class="list-inline-item">
                        <a class="color5" href="javascript: void(0);" onclick="setColor('skyblue')"></a>
                    </li>
                    <li class="list-inline-item">
                        <a class="color6" href="javascript: void(0);" onclick="setColor('skobleoff')"></a>
                    </li>
                    <li class="list-inline-item">
                        <a class="color7" href="javascript: void(0);" onclick="setColor('cyan')"></a>
                    </li>
                    <li class="list-inline-item">
                        <a class="color8" href="javascript: void(0);" onclick="setColor('slateblue')"></a>
                    </li>
                    <li class="list-inline-item">
                        <a class="color9" href="javascript: void(0);" onclick="setColor('yellow')"></a>
                    </li>
                </ul>

                <h6 class="title text-center pt-3 mb-0 border-top">Theme Option</h6>
                <ul class="text-center list-unstyled">
                    <li class="d-grid"><a href="javascript:void(0)" class="btn btn-sm btn-block btn-primary rtl-version t-rtl-light mt-2" onclick="setTheme('style-rtl')">RTL</a></li>
                    <li class="d-grid"><a href="javascript:void(0)" class="btn btn-sm btn-block btn-primary ltr-version t-ltr-light mt-2" onclick="setTheme('style')">LTR</a></li>
                    <li class="d-grid"><a href="javascript:void(0)" class="btn btn-sm btn-block btn-primary dark-rtl-version t-rtl-dark mt-2" onclick="setTheme('style-dark-rtl')">RTL</a></li>
                    <li class="d-grid"><a href="javascript:void(0)" class="btn btn-sm btn-block btn-primary dark-ltr-version t-ltr-dark mt-2" onclick="setTheme('style-dark')">LTR</a></li>
                    <li class="d-grid"><a href="javascript:void(0)" class="btn btn-sm btn-block btn-dark dark-version t-dark mt-2" onclick="setTheme('style-dark')">Dark</a></li>
                    <li class="d-grid"><a href="javascript:void(0)" class="btn btn-sm btn-block btn-dark light-version t-light mt-2" onclick="setTheme('style')">Light</a></li>
                </ul>

                <h6 class="title text-center pt-3 mb-0 border-top">Admin</h6>
                <ul class="text-center list-unstyled mb-0">
                    <li><a href="../dashboard/index.html" target="_blank" class="btn btn-sm btn-block btn-success mt-2">Admin Dashboard</a></li>
                </ul>
            </div>
            <div class="bottom">
                <a href="javascript: void(0);" class="settings bg-white title-bg-dark shadow d-block"><i class="mdi mdi-cog ms-1 mdi-24px position-absolute mdi-spin text-primary"></i></a>
            </div>
        </div>
        <!-- end Style switcher -->
    <!-- Product View Modal -->
    <div class="modal fade" id="productview" tabindex="-1" aria-labelledby="productviewLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productviewLabel">Product Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img id="modalProductImage" src="" class="img-fluid" alt="Product Image" width="100%" height="100%">
                        </div>
                        <div class="col-md-6">
                            <h5 id="modalProductName"></h5>
                            <p id="modalProductDescription"></p>
                            <h6>Price: <span id="modalProductPrice"></span></h6>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Product View Modal -->
        <script>
            function updateQuantity(button, step) {
                var input = button.parentNode.querySelector('input[type=number]');
                var currentValue = parseInt(input.value);
                if (!isNaN(currentValue)) {
                    input.value = Math.max(0, currentValue + step);
                }
            }

        function setProductViewModal(productId, productName, productDescription, productImage, productPrice) {
            document.getElementById('modalProductName').innerText = productName;
            document.getElementById('modalProductDescription').innerText = productDescription;
            document.getElementById('modalProductImage').src = productImage;
            document.getElementById('modalProductPrice').innerText = '₦' + productPrice;
        }
    </script>
    </body>
</html>