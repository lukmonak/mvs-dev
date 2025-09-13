<?php
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    template_header('Monkem Varieties Store:: All Products');
    $productcategory = getProductCategory($conn);

    if(isset($_REQUEST['catid'])){
        $categoryname = getCatName($conn,$_REQUEST['catid']);
    }
    else  $categoryname = "ALL AVAILABLE PRODUCTS";

    if(isset($_REQUEST['catid'])){
        $countproduct = numberofproductcat($conn,$_REQUEST['catid']);
    } 
    else $countproduct = numberofproduct($conn);

    if(isset($_REQUEST['catid'])){
        $viewproducts = getRelatedProducts($conn,$_REQUEST['catid']);
    } 
    else $viewproducts = getAllProduct($conn);

    $viewproductdetails = getProductDetails($conn,$_REQUEST['id']);

    // print_r($viewproductdetails);

?>

<body>
    <!-- Navbar STart -->
    <?php if(isset($_SESSION['login']) && (is_file("inc/navbar.php"))) include_once("inc/navbar.php"); else navbar();?>
    <!-- Navbar End -->
    <!-- Hero Start -->
    <section class="bg-half-170 bg-light d-table w-100">
        <div class="container">
            <div class="row mt-5 justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="pages-heading">
                        <h4 class="title mb-0"> <?php if(isset($categoryname)) echo $categoryname; ?></h4>
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div> <!--end container-->
    </section><!--end section-->
    <!-- Hero End -->

    <!-- Start Products -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-12">
                    <div class="card border-0 sidebar sticky-bar">
                        <div class="card-body p-0">
                            <!-- SEARCH -->
                            <div class="widget">
                                <form role="search" method="get">
                                    <div class="input-group mb-3 border rounded">
                                        <input type="text" id="s" name="s" class="form-control border-0" placeholder="Search Keywords...">
                                        <button type="submit" class="input-group-text bg-white border-0" id="searchsubmit"><i class="uil uil-search"></i></button>
                                    </div>
                                </form>
                            </div>
                            <!-- SEARCH -->

                            <!-- Categories -->
                            <div class="widget mt-4 pt-2">
                                <h5 class="widget-title">Categories</h5>
                                <ul class="list-unstyled mt-4 mb-0 blog-categories">
                                    <li><a href="shop-grids.php?">All Products</a></li>
                                    <?php 
                                        if(isset($productcategory) && count($productcategory) > 0) {
                                            for($i = 0; $i < count($productcategory); $i++){
                                    ?>                                    
                                    <li><a href="shop-grids.php?catid=<?php echo $productcategory[$i]['catid']; ?>"><?php  if(isset($productcategory[$i]['catname'])) echo $productcategory[$i]['catname'];  ?></a></li>
                                    <?php 
                                            } 
                                        }
                                    ?>
                                </ul>
                            </div>
                            <!-- Categories -->
                        </div>
                    </div>
                </div><!--end col-->

                <div class="col-lg-9 col-md-8 col-12 mt-5 pt-2 mt-sm-0 pt-sm-0">
                    <div class="row align-items-center">
                        <div class="col-lg-8 col-md-7">
                            <div class="section-title">
                                <h5 id = "count" class="mb-0"><?php if(isset($countproduct)) echo $countproduct; ?> results</h5>
                            </div>
                        </div><!--end col-->

                        <div class="col-lg-4 col-md-5 mt-4 mt-sm-0 pt-2 pt-sm-0">
                            <div class="d-flex justify-content-md-between align-items-center">
                                <div class="form custom-form">
                                    <div class="mb-0">
                                        <select class="form-select form-control" aria-label="Default select example" id="Sortbylist-job">
                                            <option selected>Sort by latest</option>
                                            <option>Sort by popularity</option>
                                            <option>Sort by rating</option>
                                            <option>Sort by price: low to high</option>
                                            <option>Sort by price: high to low</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mx-2">
                                    <a href="shop-grids.html" class="h5 text-muted"><i class="uil uil-apps"></i></a>
                                </div>

                                <div>
                                    <a href="shop-lists.html" class="h5 text-muted"><i class="uil uil-list-ul"></i></a>
                                </div>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->

                    <div class="row">
                        <?php 
                            if(isset($viewproducts) && count($viewproducts) > 0) {
                                for($i = 0; $i < count($viewproducts); $i++){
                        ?>
                        <div class="col-lg-3 col-md-4 col-6 mt-4 pt-2">
                            <div class="card shop-list border-0 position-relative">
                                <ul class="label list-unstyled mb-0">
                                    <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-success">Featured</a></li>
                                </ul>
                                <div class="shop-image position-relative overflow-hidden rounded shadow">
                                    <?php
                                        if(isset($viewproducts[$i]['imgurl']) && is_file($viewproducts[$i]['imgurl'])) {
                                            $picurl = $viewproducts[$i]['imgurl'];
                                        } else {
                                            $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/logo-icon.png";	
                                        }
                                    ?>
                                    <a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="40" width="40" class="img-fluid" alt=""></a>
                                    <a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>" class="overlay-work">
                                        <img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="">
                                    </a>
                                    <ul class="list-unstyled shop-icons">
                                        <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                        <li class="mt-2"><a href="#" data-bs-toggle="modal" data-bs-target="#productview" onclick="setProductViewModal('<?php echo $viewproducts[$i]['productid']; ?>', '<?php echo htmlspecialchars($viewproducts[$i]['name']); ?>', '<?php echo htmlspecialchars($viewproducts[$i]['description']); ?>', '<?php echo $picurl; ?>', '<?php echo number_format($viewproducts[$i]['sellprice'], 2); ?>')" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                        <li class="mt-2"><a href="shopcart.php" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                    </ul>
                                </div>
                                <div class="card-body content pt-4 p-2">
                                    <a id="name" href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($viewproducts[$i]['name'],$viewproducts[$i]['brand'])) echo $viewproducts[$i]['brand'].' '.$viewproducts[$i]['name']; ?></a>
                                    <div class="d-flex justify-content-between mt-1">
                                        <h6 class="text-dark small fst-italic mb-0 mt-1">
                                            <?php 
                                                if(isset($_SESSION['customercategoryid'],$viewproducts[$i]['sellprice'],$viewproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewproducts[$i]['dropshippingprice'])>0) {
                                                    echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['dropshippingprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2).'</del>'; 
                                                } else if(isset($viewproducts[$i]['sellprice'])) {
                                                    echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2); 
                                                }
                                            ?>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div><!--end col-->
                        <?php 
                                } 
                            }
                        ?>
                    </div><!--end row-->
                </div><!--end col-->
            </div><!--end row-->
        </div><!--end container-->
    </section><!--end section-->
    <!-- End Products -->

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
                            <img id="modalProductImage" src="" class="img-fluid" alt="Product Image">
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
    <?php if(is_file("inc/footer.php")) include_once("inc/footer.php"); ?>
    <!-- Footer End -->
    <!-- Back to top -->
    <a href="#" onclick="topFunction()" id="back-to-top" class="back-to-top rounded-pill"><i data-feather="arrow-up" class="icons"></i></a>
    <!-- Back to top -->
    <!-- Javascript -->
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/feather-icons/feather.min.js"></script>
    <script src="assets/libs/swiper/swiper-bundle.min.js"></script>
    <script src="assets/js/plugins.init.js"></script>
    <script src="assets/js/app.js"></script>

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
