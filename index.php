<?php
    session_start();
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    if(is_file("counter.php")) include_once("counter.php");
    template_header('Monkem Varieties Store:: Official Websiste');
    $productcategory = getProductCategory($conn);
    $viewproducts = getAllProduct($conn);
    $viewrecentproducts = getRecentProduct($conn);

    // Pagination setup
        $productsPerPage = 48; // Number of products per page
        $totalProducts = count($viewproducts);
        $totalPages = ceil($totalProducts / $productsPerPage);
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $startIndex = ($currentPage - 1) * $productsPerPage;
        $paginatedProducts = array_slice($viewproducts, $startIndex, $productsPerPage);
        
        if (isset($_POST['search'])) {
            $searchTerm = $_POST['search_term'];  
            $paginatedProducts = array_slice(searchProduct($conn,$searchTerm), $startIndex, $productsPerPage);
        } 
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
                        <h6 class="btn btn-primary mb-0"><a href="shop-grids.php" class="text-white">Click to view products by categories</a></h6>
                    </div><!--end col-->
                    <!-- SEARCH --><br><br><br>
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
                            if(isset($paginatedProducts) && count($paginatedProducts) > 0) {
                                for($i = 0; $i < count($paginatedProducts); $i++){
                                    // print_r($paginatedProducts);        
                        ?>
                        <!-- <div class="col mt-4">
                            <div class="card shop-list border-0 overflow-hidden rounded shadow"> -->

                        <div class="col-lg-2 col-md-6 col-6 mt-4 pt-2" data-aos="fade-up" data-aos-duration="1000">
                            <div class="card shop-list border-0 position-relative">
                                <ul class="label list-unstyled mb-0">
                                    <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-primary">New</a></li>
                                    <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-success">Featured</a></li>
                                    <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-warning">Sale</a></li>
                                </ul>
                                <div class="shop-image position-relative overflow-hidden" data-aos="fade-up" data-aos-duration="2000">
                                    <?php
                                        if(isset($paginatedProducts,$paginatedProducts[$i],$paginatedProducts[$i]['imgurl']) && is_file($paginatedProducts[$i]['imgurl'])) {
                                            $picurl = $paginatedProducts[$i]['imgurl'];
                                        }
                                        else if(isset($paginatedProducts,$paginatedProducts[$i],$paginatedProducts[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$paginatedProducts[$i]['imgurl'])) {
                                            $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$paginatedProducts[$i]['imgurl'];
                                        }
                                        else if(isset($paginatedProducts,$paginatedProducts[$i],$paginatedProducts[$i]['imgurl']) && is_file($paginatedProducts[$i]['imgurl'])) {
                                            $picurl = $paginatedProducts[$i]['imgurl'];
                                        }
                                        else if(isset($paginatedProducts,$paginatedProducts[$i],$paginatedProducts[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$paginatedProducts[$i]['imgurl'])) {
                                            $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/".$paginatedProducts[$i]['imgurl'];
                                        }
                                        else {
                                            $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                        }
                                    ?>
                                    <a href="proddetails.php?sid=<?php echo $paginatedProducts[$i]['catid']; ?>&id=<?php echo $paginatedProducts[$i]['productid']; ?>">
                                        <img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="100%" class="img-fluid" alt=""></a>
                                    <a href="proddetails.php?sid=<?php echo $paginatedProducts[$i]['catid']; ?>&id=<?php echo $paginatedProducts[$i]['productid']; ?>" class="overlay-work">
                                        <img src="src="<?php if(isset($picurl)) echo $picurl;  ?>"  height="100%" class="img-fluid" alt="">
                                    </a>
                                    <ul class="list-unstyled shop-icons"><br>
                                        <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                        <li class="mt-2"><a href="#" data-bs-toggle="modal" data-bs-target="#productview" onclick="setProductViewModal('<?php echo $paginatedProducts[$i]['productid']; ?>', '<?php echo htmlspecialchars($paginatedProducts[$i]['name']); ?>', '<?php echo htmlspecialchars($paginatedProducts[$i]['description']); ?>', '<?php echo $picurl; ?>', '<?php  if(isset($_SESSION['customercategoryid'],$paginatedProducts[$i]['sellprice'],$paginatedProducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($paginatedProducts[$i]['dropshippingprice'])>0) echo htmlspecialchars(number_format($paginatedProducts[$i]['dropshippingprice'],2)); else if(isset($paginatedProducts[$i]['sellprice'],$paginatedProducts[$i]['newprice']) && ($paginatedProducts[$i]['newprice'])>0) echo htmlspecialchars(number_format($paginatedProducts[$i]['newprice'],2)); else echo htmlspecialchars(number_format($paginatedProducts[$i]['sellprice'],2));?>')" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                        <form method="post" class="form" id="frm" action="shopcart.php">
                                            <input type="hidden" name="productid[]" value="<?php echo  $paginatedProducts[$i]['productid']; ?>">
                                            <!-- <input type="hidden" name="qty[]" value="1">                             -->
                                            <input type="hidden" name="name[]" value="<?php if(isset($paginatedProducts[$i]['name']))  echo $paginatedProducts[$i]['name'];?> ">                            
                                            <input type="hidden" name="brand[]" value="<?php if(isset($paginatedProducts[$i]['brand']))  echo $paginatedProducts[$i]['brand'];?> ">    

                                            <input type="hidden" name="img[]" value="<?php if(isset($paginatedProducts[$i]['imgurl']))  echo $paginatedProducts[$i]['imgurl'];?>">                            
                                            
                                            <input type="hidden" name="price[]" value="<?php  if(isset($_SESSION['customercategoryid'],$paginatedProducts[$i]['sellprice'],$paginatedProducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($paginatedProducts[$i]['dropshippingprice'])>0) echo $paginatedProducts[$i]['dropshippingprice'];
                                                        
                                            else if(isset($paginatedProducts[$i]['sellprice'],$paginatedProducts[$i]['newprice']) && ($paginatedProducts[$i]['newprice'])>0) echo $paginatedProducts[$i]['newprice']; else echo $paginatedProducts[$i]['sellprice'];?>">                                                            
                                                <input min="1" ]name="qty[]" value="1" type="hidden" class="btn btn-icon btn-soft-primary qty-btn qty">
                                        <?php 
                                            if(isset($paginatedProducts[$i]['avail']) && $paginatedProducts[$i]['avail']==0){ 
                                                echo "<button type='submit' name='add-to-cart' class='btn btn-icon btn-pills btn-soft-primary'><i data-feather='shopping-cart' class='icons'></i> <li class='mt-2'></button>";
                                            }
                                            else{
                                                echo "__";
                                            }
                                        ?>
                                        </i></li>
                                        </form>                                        
                                    </ul>
                                </div>

                                <div class="card-body content p-3 border-top">
                                    <a href="proddetails.php?sid=<?php echo $paginatedProducts[$i]['catid']; ?>&id=<?php echo $paginatedProducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($paginatedProducts[$i]['name'],$paginatedProducts[$i]['brand'])) echo $paginatedProducts[$i]['brand'].' '.$paginatedProducts[$i]['name']; ?></a>
                                    <?php 
                                        if(isset($paginatedProducts[$i]['avail']) && $paginatedProducts[$i]['avail']==0){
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
                                          if(isset($_SESSION['customercategoryid'],$paginatedProducts[$i]['sellprice'],$paginatedProducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($paginatedProducts[$i]['dropshippingprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($paginatedProducts[$i]['dropshippingprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($paginatedProducts[$i]['sellprice'],2).'</del>'; 
                                        
                                        else if(isset($paginatedProducts[$i]['sellprice'],$paginatedProducts[$i]['newprice']) && ($paginatedProducts[$i]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($paginatedProducts[$i]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($paginatedProducts[$i]['sellprice'],2).'</del>'; 
                                        else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($paginatedProducts[$i]['sellprice'],2);?></h6>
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
                            else echo "Sorry, no recent update";
                        ?>
                    </div><!--end row-->
                </div><!--end row-->
            </div><!--end container-->
            <!-- End Most Viewed Product -->

            <!-- Start CTA -->
            <div class="container-fluid mt-100 mt-60">
                <div class="rounded py-5" style="background: url('images/shop/cta.jpg') fixed;">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title">
                                    <h2 class="fw-bold title-white mb-4">Clearance Sale upto 30%</h2><br>
                                    <p class="para-desc para-white text-muted mb-0">Check our clearance sales page.</p><br>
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
                        <h5 class="mb-0">Latest Products</h5>
                    </div><!--end col-->
                </div><!--end row-->

                <div class="row row-cols-xl-6 row-cols-lg-3 row-cols-md-2 row-cols-1" data-aos="fade-left" data-aos-duration="2000">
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
                                    <li class="mt-2"><a href="#" data-bs-toggle="modal" data-bs-target="#productview" onclick="setProductViewModal('<?php echo $viewrecentproducts[$i]['productid']; ?>', '<?php echo htmlspecialchars($viewrecentproducts[$i]['name']); ?>', '<?php echo htmlspecialchars($viewrecentproducts[$i]['description']); ?>', '<?php echo $picurl; ?>', '<?php  if(isset($_SESSION['customercategoryid'],$viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewrecentproducts[$i]['dropshippingprice'])>0) echo htmlspecialchars(number_format($viewrecentproducts[$i]['dropshippingprice'],2)); else if(isset($viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['newprice']) && ($viewrecentproducts[$i]['newprice'])>0) echo htmlspecialchars(number_format($viewrecentproducts[$i]['newprice'],2)); else echo htmlspecialchars(number_format($viewrecentproducts[$i]['sellprice'],2));?>')" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                    <form method="post" class="form" id="frm" action="shopcart.php">
                                        <input type="hidden" name="productid[]" value="<?php echo  $viewrecentproducts[$i]['productid']; ?>">
                                        <!-- <input type="hidden" name="qty[]" value="1">                             -->
                                        <input type="hidden" name="name[]" value="<?php if(isset($viewrecentproducts[$i]['name']))  echo $viewrecentproducts[$i]['name'];?> ">                            
                                        <input type="hidden" name="brand[]" value="<?php if(isset($viewrecentproducts[$i]['brand']))  echo $viewrecentproducts[$i]['brand'];?> ">    

                                        <input type="hidden" name="img[]" value="<?php if(isset($viewrecentproducts[$i]['imgurl']))  echo $viewrecentproducts[$i]['imgurl'];?>">                            
                                        
                                        <input type="hidden" name="price[]" value="<?php  if(isset($_SESSION['customercategoryid'],$viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewrecentproducts[$i]['dropshippingprice'])>0) echo $viewrecentproducts[$i]['dropshippingprice'];
                                                    
                                                    else if(isset($viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['newprice']) && ($viewrecentproducts[$i]['newprice'])>0) echo $viewrecentproducts[$i]['newprice']; else echo $viewrecentproducts[$i]['sellprice'];?>">                                                            
                                                        <input min="1" name="qty[]" value="1" type="hidden" class="btn btn-icon btn-soft-primary qty-btn qty">
                                                    
                                        <button type="submit" name="add-to-cart" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="shopping-cart" class="icons"></i> <li class="mt-2"></button></i></li>
                                    </form>                                        
                                </ul>
                            </div>
                            <div class="card-body content p-3 border-top">
                                <a href="proddetails.php?sid=<?php echo $viewrecentproducts[$i]['catid']; ?>&id=<?php echo $viewrecentproducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($viewrecentproducts[$i]['name'],$viewrecentproducts[$i]['brand'])) echo $viewrecentproducts[$i]['brand'].' '.$viewrecentproducts[$i]['name'];?></a>
                                <div class="d-flex justify-content-between mt-1">
                                    <h6 class="text-dark small fst-italic mb-0 mt-1">
                                        <?php 
                                            if(isset($_SESSION['customercategoryid'],$viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewrecentproducts[$i]['dropshippingprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['dropshippingprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['sellprice'],2).'</del>'; 
                                            
                                            else if(isset($viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['newprice']) && ($viewrecentproducts[$i]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['sellprice'],2).'</del>'; 
                                            else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['sellprice'],2);
                                        ?>
                                    </h6>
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
                            <!-- Pagination Links -->
                            <div class="row">
                    <div class="col-12 mt-4 pt-2">
                        <ul class="pagination justify-content-center mb-0">
                            <?php if ($currentPage > 1) { ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                </li>
                            <?php } ?>
                            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                                <li class="page-item <?php echo $i == $currentPage ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php } ?>
                            <?php if ($currentPage < $totalPages) { ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            <!-- End Recent -->
        </section><!--end section-->
        <!-- End -->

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
    <!-- Footer Start -->

    <?php
        template_footer();
    ?>
    <!-- Footer End -->
    <script>
        function setProductViewModal(productId, productName, productDescription, productImage, productPrice) {
            document.getElementById('modalProductName').innerText = productName;
            document.getElementById('modalProductDescription').innerText = productDescription;
            document.getElementById('modalProductImage').src = productImage;
            document.getElementById('modalProductPrice').innerText = '₦' + productPrice;
        }
    </script>
        
    </body>
</html>