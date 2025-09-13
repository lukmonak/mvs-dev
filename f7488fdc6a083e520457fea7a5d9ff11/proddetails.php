<?php
    session_start();
    if(is_file("../methods/functions.php")) include_once("../methods/functions.php");
    if(is_file("../inc/template_header_footer.php")) include_once("../inc/template_header_footer.php");
    admin_header('Monkem Varieties Store:: Official Websiste');

    // if(isset($_POST['upload'])) $add = addNewProductandCategory($conn,$_POST,'product');
    $viewproductdetails = getProductDetails($conn,$_REQUEST['id']);
    // print_r($viewproductdetails);
?>
    

    <body>
        <div class="page-wrapper landrick-theme toggled">
            <?php     if(is_file("../inc/admin-navbar.php")) include_once("../inc/admin-navbar.php"); ?>
            <!-- sidebar-wrapper -->

            <!-- Start Page Content -->
            <main class="page-content bg-light">
                <?php     if(is_file("../inc/topheader.php")) include_once("../inc/topheader.php"); ?>
                <div class="container-fluid">
                    <div class="layout-specing">
                        <div class="d-md-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?php if(isset($viewproductdetails[0]['brand'],$viewproductdetails[0]['name']))  echo $viewproductdetails[0]['brand'].' '.$viewproductdetails[0]['name'];?> </h5>

                            <nav aria-label="breadcrumb" class="d-inline-block mt-2 mt-sm-0">
                                <ul class="breadcrumb bg-transparent rounded mb-0 p-0">
                                    <li class="breadcrumb-item text-capitalize"><a href="index.html">Monkem</a></li>
                                    <li class="breadcrumb-item text-capitalize"><a href="#">Shop</a></li>
                                    <li class="breadcrumb-item text-capitalize active" aria-current="page"><?php if(isset($viewproductdetails[0]['name']))  echo $viewproductdetails[0]['name'];?> </li>
                                </ul>
                            </nav>
                        </div>
                    
                        <div class="card border-0 rounded p-4 shadow mt-4">
                            <div class="row align-items-center">
                                <div class="col-lg-4 col-md-5">
                                    <div class="tiny-single-item">
                                        <?php
                                            if(isset($viewproductdetails,$viewproductdetails[0],$viewproductdetails[0]['imgurl']) && is_file($viewproductdetails[0]['imgurl'])) {
                                                $picurl = $viewproductdetails[0]['imgurl'];
                                            }
                                            else if(isset($viewproductdetails,$viewproductdetails[0],$viewproductdetails[0]['imgurl']) && is_file("assets/images/shop/product/".$viewproductdetails[0]['imgurl'])) {
                                                $picurl = "assets/images/shop/product/".$viewproductdetails[0]['imgurl'];
                                            }
                                            else if(isset($viewproductdetails,$viewproductdetails[0],$viewproductdetails[0]['imgurl']) && is_file($viewproductdetails[0]['imgurl'])) {
                                                $picurl = $viewproductdetails[0]['imgurl'];
                                            }
                                            else if(isset($viewproductdetails,$viewproductdetails[0],$viewproductdetails[0]['imgurl']) && is_file("assets/images/shop/product/".$viewproductdetails[0]['imgurl'])) {
                                                $picurl = "assets/images/shop/product/".$viewproductdetails[0]['imgurl'];
                                            }
                                            else {
                                                $picurl = "assets/images/shop/product/logo-icon.png";	
                                            }
                                        ?>
                                        <a href="proddetails.php?id=<?php echo $viewproductdetails[0]['productid']; ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="100%" class="img-fluid" alt=""></a>
                                            
                                        <div class="tiny-slide"><img ssrc="src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid rounded" alt=""></div>
                                        <div class="tiny-slide"><img src="assets/images/shop/product/single-3.jpg" class="img-fluid rounded" alt=""></div>
                                        <div class="tiny-slide"><img src="assets/images/shop/product/single-4.jpg" class="img-fluid rounded" alt=""></div>
                                        <div class="tiny-slide"><img ssrc="src="<?php if(isset($picurl)) echo $picurl;  ?>"  height="100%" class="img-fluid rounded" alt=""></div>
                                        <div class="tiny-slide"><img src="assets/images/shop/product/single-6.jpg" class="img-fluid rounded" alt=""></div>
                                    </div>
                                </div><!--end col-->
            
                                <div class="col-lg-8 col-md-7 mt-4 mt-sm-0">
                                    <div class="section-title ms-md-4">
                                        <h5><?php if(isset($viewproductdetails[0]['brand'],$viewproductdetails[0]['name']))  echo $viewproductdetails[0]['brand'].' '.$viewproductdetails[0]['name'];?></h5>
                                        <div class="d-md-flex justify-content-between align-items-center">
                                            <h6 class="text-muted mb-0"><?php   if(isset($viewproductdetails[0]['sellprice'],$viewproductdetails[0]['newprice']) && ($viewproductdetails[0]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproductdetails[0]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproductdetails[0]['sellprice'],2).'</del>'; 
                                           else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproductdetails[0]['sellprice'],2);?></h6>
                                            
                                            <ul class="list-unstyled text-warning h6 mb-0 mt-2 mt-sm-0">
                                                <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            </ul>
                                        </div>
                                        
                                        <h5 class="mt-4">Overview :</h5>
                                        <p class="text-muted"><?php if(isset($viewproductdetails[0]['overview']))  echo $viewproductdetails[0]['overview'];?>.</p>            
                                        <div class="row mt-4">
                                        <br><br><br>
                                            <div class="col-lg-6 col-12 mt-4 mt-lg-0">
                                                <div class="d-flex shop-list align-items-center">
                                                    <h6 class="mb-0">Quantity:</h6>
                                                    <div class="qty-icons ms-3">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-icon btn-soft-primary minus">-</button>
                                                        <input min="0" name="quantity" value="0" type="number" class="btn btn-icon btn-soft-primary qty-btn quantity">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-icon btn-soft-primary plus">+</button>
                                                    </div>
                                                </div>
                                            </div><!--end col-->
                                        </div><!--end row-->
            
                                        <div class="mt-4">
                                            <a href="shop.php" class="btn btn-primary">Shop Now</a>
                                            <a href="shop-cart.html" class="btn btn-soft-primary ms-2">Add to Cart</a>
                                        </div>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div>

                        <div class="row">
                            <div class="col-12 mt-4">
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
                                
                                <div class="tab-content mt-4" id="pills-tabContent">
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
       
                                    <div class="card border-0 tab-pane fade p-4 rounded shadow" id="review" role="tabpanel" aria-labelledby="review-comments">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <ul class="media-list list-unstyled mb-0">
                                                    <li>
                                                        <div class="d-flex justify-content-between">
                                                            <div class="d-flex align-items-center">
                                                                <a class="pe-3" href="#">
                                                                    <img src="assets/images/client/01.jpg" class="img-fluid avatar avatar-md-sm rounded-circle shadow" alt="img">
                                                                </a>
                                                                <div class="flex-1 commentor-detail">
                                                                    <h6 class="mb-0"><a href="javascript:void(0)" class="text-dark media-heading">Lorenzo Peterson</a></h6>
                                                                    <small class="text-muted">15th August, 2019 at 01:25 pm</small>
                                                                </div>
                                                            </div>
                                                            <ul class="list-unstyled mb-0">
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                            </ul>
                                                        </div>
                                                        <div class="mt-3">
                                                            <p class="text-muted fst-italic p-3 bg-light rounded">" Awesome product "</p>
                                                        </div>
                                                    </li>
                    
                                                    <li class="mt-4">
                                                        <div class="d-flex justify-content-between">
                                                            <div class="d-flex align-items-center">
                                                                <a class="pe-3" href="#">
                                                                    <img src="assets/images/client/02.jpg" class="img-fluid avatar avatar-md-sm rounded-circle shadow" alt="img">
                                                                </a>
                                                                <div class="flex-1 commentor-detail">
                                                                    <h6 class="mb-0"><a href="javascript:void(0)" class="media-heading text-dark">Tammy Camacho</a></h6>
                                                                    <small class="text-muted">15th August, 2019 at 05:44 pm</small>
                                                                </div>
                                                            </div>
                                                            <ul class="list-unstyled mb-0">
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                            </ul>
                                                        </div>
                                                        <div class="mt-3">
                                                            <p class="text-muted fst-italic p-3 bg-light rounded mb-0">" Good "</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div><!--end col-->
        
                                            <div class="col-lg-6 mt-4 mt-lg-0 pt-2 pt-lg-0">
                                                <form class="ms-lg-4">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <h5>Add your review:</h5>
                                                        </div>
                                                        <div class="col-12 mt-4">
                                                            <h6 class="small fw-bold">Your Rating:</h6>
                                                            <a href="javascript:void(0)" class="d-inline-block me-3">
                                                                <ul class="list-unstyled mb-0 small">
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                </ul>
                                                            </a>
        
                                                            <a href="javascript:void(0)" class="d-inline-block me-3">
                                                                <ul class="list-unstyled mb-0 small">
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                </ul>
                                                            </a>
        
                                                            <a href="javascript:void(0)" class="d-inline-block me-3">
                                                                <ul class="list-unstyled mb-0 small">
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                </ul>
                                                            </a>
        
                                                            <a href="javascript:void(0)" class="d-inline-block me-3">
                                                                <ul class="list-unstyled mb-0 small">
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star-outline text-warning"></i></li>
                                                                </ul>
                                                            </a>
        
                                                            <a href="javascript:void(0)" class="d-inline-block">
                                                                <ul class="list-unstyled mb-0 small">
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                    <li class="list-inline-item"><i class="mdi mdi-star text-warning"></i></li>
                                                                </ul>
                                                            </a>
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
                    </div>
                </div><!--end container-->

                <!-- Footer Start -->
                    <?php admin_footer(); ?>        
                <!-- End -->
            </main>
            <!--End page-content" -->
        </div>
        <!-- page-wrapper -->        
    </body>

</html>