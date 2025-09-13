<?php
    session_start();
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    if(is_file("inc/counter.php")) include_once("inc/counter.php");
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    template_header('Monkem Varieties Store:: Official Websiste');
    $productcategory = getProductCategory($conn);
    $viewproducts = getAllProduct($conn);
    $viewrecentproducts = getRecentProduct($conn);
    if (isset($_POST['search'])) {
        $searchTerm = $_POST['search_term'];  
        $viewproducts = searchProduct($conn,$searchTerm);
    } else {$viewproducts = getAllProduct($conn);}
?>
    <body>
       
        <!-- Navbar STart -->
        <?php navbar(); ?>
        <!-- Navbar End -->

        <!-- Hero Start -->
            <?php     if(is_file("inc/slider.php")) include_once("inc/slider.php"); ?>
        <!-- Hero End -->

            <!-- Start Categories -->
                <?php     if(is_file("inc/cat.php")) include_once("inc/cat.php"); ?>
            <!-- Start Categories -->

        <!-- Start -->
        <section class="section">
            <!-- Start Most Viewed Products -->
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h5 class="btn btn-primary mb-0"><a href="shop-grids.php" class="text-white">Click to view products by categories</a></h5>
                    </div><!--end col-->
                    <!-- SEARCH --><br><br><br><br>
                    <div class="widget col-lg-4">
                        <form role="search" method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                            <div class="input-group mb-3 border rounded">
                                <input type="text" id="search_term" name="search_term" class="form-control border-0" placeholder="Search Keywords...">
                                <button type="submit" name="search" class="input-group-text bg-white border-0" id="searchsubmit"><i class="uil uil-search"></i></button>
                            </div>
                        </form>
                    </div>
                    <!-- SEARCH -->
                </div><!--end row-->
                    <div class="row">
                        <?php 
                            if(isset($viewproducts) && count($viewproducts) > 0) {
                                for($i = 0; $i < count($viewproducts); $i++){
                                    // print_r($viewproducts);        
                        ?>
                        <div class="col-lg-3 col-md-4 col-12 mt-4 pt-2" data-aos="fade-up" data-aos-duration="1000">
                            <div class="card shop-list border-0 position-relative">
                                <ul class="label list-unstyled mb-0">
                                    <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-primary">New</a></li>
                                    <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-success">Featured</a></li>
                                    <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-warning">Sale</a></li>
                                </ul>
                                <div class="shop-image position-relative overflow-hidden" data-aos="fade-up" data-aos-duration="2000">
                                <?php
                                    if(isset($viewproducts,$viewproducts[$i],$viewproducts[$i]['imgurl']) && is_file($viewproducts[$i]['imgurl'])) {
                                        $picurl = $viewproducts[$i]['imgurl'];
                                    }
                                    else if(isset($viewproducts,$viewproducts[$i],$viewproducts[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewproducts[$i]['imgurl'])) {
                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewproducts[$i]['imgurl'];
                                    }
                                    else if(isset($viewproducts,$viewproducts[$i],$viewproducts[$i]['imgurl']) && is_file($viewproducts[$i]['imgurl'])) {
                                        $picurl = $viewproducts[$i]['imgurl'];
                                    }
                                    else if(isset($viewproducts,$viewproducts[$i],$viewproducts[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewproducts[$i]['imgurl'])) {
                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewproducts[$i]['imgurl'];
                                    }
                                    else {
                                        $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                    }
                                ?>
                                    <a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>">
                                        <img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="100%" class="img-fluid" alt=""></a>
                                    <a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>" class="overlay-work">
                                        <img src="src="<?php if(isset($picurl)) echo $picurl;  ?>"  height="100%" class="img-fluid" alt="">
                                    </a>
                                    <ul class="list-unstyled shop-icons">
                                        <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                        <li class="mt-2"><a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                        <li class="mt-2"><a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                    </ul>
                                </div>
                                <div class="card-body content p-3 border-top">
                                    <a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($viewproducts[$i]['name'],$viewproducts[$i]['brand'])) echo $viewproducts[$i]['brand'].' '.$viewproducts[$i]['name']; ?></a>
                                    <?php 
                                        if(isset($viewproducts[$i]['avail']) && $viewproducts[$i]['avail']==0){
                                    ?>
                                      <br><br>
                                            <div class="overlay-work">
                                                <div class="py-2 bg-soft-dark rounded-bottom out-stock">
                                                    <h6 class="mb-0 text-center">Out of stock</h6>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                        else{
                                    ?>
                                    <div class="d-flex justify-content-between mt-1">
                                        <h6 class="text-dark small fst-italic mb-0 mt-1"><?php 
                                          if(isset($_SESSION['customercategoryid'],$viewproducts[$i]['sellprice'],$viewproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewproducts[$i]['dropshippingprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['dropshippingprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2).'</del>'; 
                                        
                                       else if(isset($viewproducts[$i]['sellprice'],$viewproducts[$i]['newprice']) && ($viewproducts[$i]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2).'</del>'; 
                                        else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2);?></h6>
                                        <ul class="list-unstyled text-warning mb-0">
                                            <!-- <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li> -->
                                        </ul>
                                    </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                        </div><!--end col-->
                        <?php
                                }
                            }
                        ?>
                    </div><!--end row-->
                </div><!--end row-->
            </div><!--end container-->
            <!-- End Most Viewed Product -->

            <!-- Start Popular -->
            <div class="container mt-100 mt-60">
                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-0">Popular Products</h5>
                    </div><!--end col-->
                </div><!--end row-->

                <!-- <div class="row"> -->
                    <!-- <div class="col-lg-3 col-md-6 col-12 mt-4 pt-2">
                        <div class="card shop-list border-0 position-relative">
                            <ul class="label list-unstyled mb-0">
                                <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-info">Popular</a></li>
                            </ul>
                            <div class="shop-image position-relative overflow-hidden rounded shadow">
                                <a href="shop-product-detail.html"><img src="images/shop/product/s9.jpg" class="img-fluid" alt=""></a>
                                <a href="shop-product-detail.html" class="overlay-work">
                                    <img src="images/shop/product/s-9.jpg" class="img-fluid" alt="">
                                </a>
                                <ul class="list-unstyled shop-icons">
                                    <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#productview" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="shop-cart.html" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                </ul>
                            </div>
                            <div class="card-body content pt-4 p-2">
                                <a href="shop-product-detail.html" class="text-dark product-name h6">Coffee Cup / Mug</a>
                                <div class="d-flex justify-content-between mt-1">
                                    <h6 class="text-dark small fst-italic mb-0 mt-1">$16.00 <del class="text-danger ms-2">$21.00</del> </h6>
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
                    </div>end col -->
                    
                    <!-- <div class="col-lg-3 col-md-6 col-12 mt-4 pt-2">
                        <div class="card shop-list border-0 position-relative">
                            <ul class="label list-unstyled mb-0">
                                <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-info">Popular</a></li>
                            </ul>
                            <div class="shop-image position-relative overflow-hidden rounded shadow">
                                <a href="shop-product-detail.html"><img src="images/shop/product/s10.jpg" class="img-fluid" alt=""></a>
                                <a href="shop-product-detail.html" class="overlay-work">
                                    <img src="images/shop/product/s-10.jpg" class="img-fluid" alt="">
                                </a>
                                <ul class="list-unstyled shop-icons">
                                    <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#productview" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="shop-cart.html" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                </ul>
                            </div>
                            <div class="card-body content pt-4 p-2">
                                <a href="shop-product-detail.html" class="text-dark product-name h6">Sunglasses</a>
                                <div class="d-flex justify-content-between mt-1">
                                    <h6 class="text-dark small fst-italic mb-0 mt-1">$21.00 <del class="text-danger ms-2">$25.00</del> </h6>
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
                    </div>end col -->
                    
                    <!-- <div class="col-lg-3 col-md-6 col-12 mt-4 pt-2">
                        <div class="card shop-list border-0 position-relative">
                            <ul class="label list-unstyled mb-0">
                                <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-info">Popular</a></li>
                            </ul>
                            <div class="shop-image position-relative overflow-hidden rounded shadow">
                                <a href="shop-product-detail.html"><img src="images/shop/product/s11.jpg" class="img-fluid" alt=""></a>
                                <a href="shop-product-detail.html" class="overlay-work">
                                    <img src="images/shop/product/s-11.jpg" class="img-fluid" alt="">
                                </a>
                                <ul class="list-unstyled shop-icons">
                                    <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#productview" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="shop-cart.html" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                </ul>
                            </div>
                            <div class="card-body content pt-4 p-2">
                                <a href="shop-product-detail.html" class="text-dark product-name h6">Loafer Shoes</a>
                                <div class="d-flex justify-content-between mt-1">
                                    <h6 class="text-dark small fst-italic mb-0 mt-1">$5.00 <span class="text-success ms-1">30% off</span> </h6>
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
                    </div>end col -->
                    
                    <!-- <div class="col-lg-3 col-md-6 col-12 mt-4 pt-2">
                        <div class="card shop-list border-0 position-relative">
                            <ul class="label list-unstyled mb-0">
                                <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-info">Popular</a></li>
                            </ul>
                            <div class="shop-image position-relative overflow-hidden rounded shadow">
                                <a href="shop-product-detail.html"><img src="images/shop/product/s12.jpg" class="img-fluid" alt=""></a>
                                <a href="shop-product-detail.html" class="overlay-work">
                                    <img src="images/shop/product/s-12.jpg" class="img-fluid" alt="">
                                </a>
                                <ul class="list-unstyled shop-icons">
                                    <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#productview" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="shop-cart.html" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                </ul>
                            </div>
                            <div class="card-body content pt-4 p-2">
                                <a href="shop-product-detail.html" class="text-dark product-name h6">T-Shirts</a>
                                <div class="d-flex justify-content-between mt-1">
                                    <h6 class="text-dark small fst-italic mb-0 mt-1">$18.00 <del class="text-danger ms-2">$22.00</del> </h6>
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
                    </div>end col -->
                <!-- </div>end row -->
            </div><!--end container-->
            <!-- End Popular -->

            <!-- Start CTA -->
            <div class="container-fluid mt-100 mt-60" data-aos="fade-up" data-aos-duration="1000">
                <div class="rounded py-5" style="background: url('images/shop/cta.jpg') fixed;">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title">
                                    <h2 class="fw-bold title-white mb-4">Clearance Sale upto 30%</h2>
                                    <p class="para-desc para-white text-muted mb-0">Visit our clearance sales page.</p>
                                    <div class="mt-4">
                                        <a href="javascript:void(0)" class="btn btn-primary">Shop Now</a>
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </div><!--end container-->
                </div>
            </div><!--end container-->
            <!-- End CTA -->

            <!-- Start Recent -->
            <div class="container mt-100 mt-60">
                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-0">Recent Products</h5>
                    </div><!--end col-->
                </div><!--end row-->

                <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-2 row-cols-1" data-aos="fade-left" data-aos-duration="2000">
                    <?php 
                        if(isset($viewrecentproducts) && count($viewrecentproducts) > 0) {
                            for($i = 0; $i < count($viewrecentproducts); $i++){
                                // print_r($viewrecentproducts);        
                    ?>
                    <div class="col mt-4">
                        <div class="card shop-list border-0 overflow-hidden rounded">
                            <ul class="label list-unstyled mb-0">
                                <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-primary">New</a></li>
                                <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-success">Featured</a></li>
                                <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-warning">Sale</a></li>
                            </ul>
                            <div class="shop-image position-relative overflow-hidden">
                            <?php
                                if(isset($viewrecentproducts,$viewrecentproducts[$i],$viewrecentproducts[$i]['imgurl']) && is_file($viewrecentproducts[$i]['imgurl'])) {
                                    $picurl = $viewrecentproducts[$i]['imgurl'];
                                }
                                else if(isset($viewrecentproducts,$viewrecentproducts[$i],$viewrecentproducts[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewrecentproducts[$i]['imgurl'])) {
                                    $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewrecentproducts[$i]['imgurl'];
                                }
                                else if(isset($viewrecentproducts,$viewrecentproducts[$i],$viewrecentproducts[$i]['imgurl']) && is_file($viewrecentproducts[$i]['imgurl'])) {
                                    $picurl = $viewrecentproducts[$i]['imgurl'];
                                }
                                else if(isset($viewrecentproducts,$viewrecentproducts[$i],$viewrecentproducts[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewrecentproducts[$i]['imgurl'])) {
                                    $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$viewrecentproducts[$i]['imgurl'];
                                }
                                else {
                                    $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                }
                            ?>
                                <a href="proddetails.php?sid=<?php echo $viewrecentproducts[$i]['catid']; ?>&id=<?php echo $viewrecentproducts[$i]['productid']; ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="100%" class="img-fluid" alt=""></a>
                                <a href="proddetails.php?sid=<?php echo $viewrecentproducts[$i]['catid']; ?>&id=<?php echo $viewrecentproducts[$i]['productid']; ?>" class="overlay-work">
                                    <img src="src="<?php if(isset($picurl)) echo $picurl;  ?>"  height="100%" class="img-fluid" alt="">
                                </a>
                                <ul class="list-unstyled shop-icons">
                                    <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                        <li class="mt-2"><a href="#" data-bs-toggle="modal" data-bs-target="#productview" onclick="setProductViewModal('<?php echo $viewproducts[$i]['productid']; ?>', '<?php echo htmlspecialchars($viewproducts[$i]['name']); ?>', '<?php echo htmlspecialchars($viewproducts[$i]['description']); ?>', '<?php echo $picurl; ?>', '<?php echo number_format($viewproducts[$i]['sellprice'], 2); ?>')" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                    <li class="mt-2"><a href="proddetails.php?sid=<?php echo $viewrecentproducts[$i]['catid']; ?>&id=<?php echo $viewrecentproducts[$i]['productid']; ?>" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                </ul>
                            </div>
                            <div class="card-body content p-3 border-top">
                                    <a href="proddetails.php?sid=<?php echo $viewrecentproducts[$i]['catid']; ?>&id=<?php echo $viewrecentproducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($viewrecentproducts[$i]['name'],$viewrecentproducts[$i]['brand'])) echo $viewrecentproducts[$i]['brand'].' '.$viewrecentproducts[$i]['name']; ?></a>
                                    <div class="d-flex justify-content-between mt-1">
                                        <h6 class="text-dark small fst-italic mb-0 mt-1"><?php 
                                          if(isset($_SESSION['customercategoryid'],$viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewrecentproducts[$i]['dropshippingprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['dropshippingprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['sellprice'],2).'</del>'; 
                                       else if(isset($viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['newprice']) && ($viewrecentproducts[$i]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['sellprice'],2).'</del>'; 
                                        else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['sellprice'],2);?></h6>
                                        <ul class="list-unstyled text-warning mb-0">
                                            <!-- <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li> -->
                                        </ul>
                                    </div>
                                </div>
                        </div>
                    </div><!--end col-->
                    <?php
                            }
                        }
                    ?>
                </div><!--end row-->                    
            </div><!--end container-->
            <!-- End Recent -->
        </section><!--end section-->
        <!-- End -->

    <script>
        function setProductViewModal(productId, productName, productDescription, productImage, productPrice) {
            document.getElementById('modalProductName').innerText = productName;
            document.getElementById('modalProductDescription').innerText = productDescription;
            document.getElementById('modalProductImage').src = productImage;
            document.getElementById('modalProductPrice').innerText = '₦' + productPrice;
        }
    </script>

    <!-- Footer Start -->
    <?php
        template_footer();
    ?>
    <!-- Footer End -->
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
                                <img id="modalProductImage" src="" class="img-fluid" alt="Product Image" width="150px" height="150px">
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
        
    </body>
</html>