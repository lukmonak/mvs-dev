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

    if (isset($_POST['search'])) {
        $searchTerm = $_POST['search_term'];  
        $viewproducts = searchProduct($conn,$searchTerm);
        $countproduct = "";
    } 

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
                                <form role="search" method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                                    <div class="input-group mb-3 border rounded">
                                        <input type="text" id="search_term" name="search_term" class="form-control border-0" placeholder="Search Keywords...">
                                        <button type="submit" name="search" class="input-group-text bg-white border-0" id="searchsubmit"><i class="uil uil-search"></i></button>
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
                                                // print_r($productcategory);        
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
                                            // print_r($viewproducts);        
                                ?>
                            <div class="col-lg-3 col-md-4 col-6 mt-4 pt-2">
                                <div class="card shop-list border-0 position-relative">
                                    <ul class="label list-unstyled mb-0">
                                        <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-success">Featured</a></li>
                                    </ul>
                                    <div class="shop-image position-relative overflow-hidden rounded shadow">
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
                                        <a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="100%" class="img-fluid" alt=""></a>
                                        <a href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>" class="overlay-work">
                                            <img src="src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="">
                                        </a>
                                        <ul class="list-unstyled shop-icons">
                                            <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" data-bs-toggle="modal" data-bs-target="#productview" onclick="setProductViewModal('<?php echo $viewproducts[$i]['productid']; ?>', '<?php echo htmlspecialchars($viewproducts[$i]['name']); ?>', '<?php echo htmlspecialchars($viewproducts[$i]['description']); ?>', '<?php echo $picurl; ?>', '<?php  if(isset($_SESSION['customercategoryid'],$viewproducts[$i]['sellprice'],$viewproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewproducts[$i]['dropshippingprice'])>0) echo htmlspecialchars(number_format($viewproducts[$i]['dropshippingprice'],2)); else if(isset($viewproducts[$i]['sellprice'],$viewproducts[$i]['newprice']) && ($viewproducts[$i]['newprice'])>0) echo htmlspecialchars(number_format($viewproducts[$i]['newprice'],2)); else echo htmlspecialchars(number_format($viewproducts[$i]['sellprice'],2));?>')" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                            <form method="post" class="form" id="frm" action="shopcart.php">
                                                <input type="hidden" name="productid[]" value="<?php echo  $viewproducts[$i]['productid']; ?>">
                                                <!-- <input type="hidden" name="qty[]" value="1">                             -->
                                                <input type="hidden" name="name[]" value="<?php if(isset($viewproducts[$i]['name']))  echo $viewproducts[$i]['name'];?> ">                            
                                                <input type="hidden" name="brand[]" value="<?php if(isset($viewproducts[$i]['brand']))  echo $viewproducts[$i]['brand'];?> ">    

                                                <input type="hidden" name="img[]" value="<?php if(isset($viewproducts[$i]['imgurl']))  echo $viewproducts[$i]['imgurl'];?>">                            
                                                
                                                <input type="hidden" name="price[]" value="<?php  if(isset($_SESSION['customercategoryid'],$viewproducts[$i]['sellprice'],$viewproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewproducts[$i]['dropshippingprice'])>0) echo $viewproducts[$i]['dropshippingprice'];
                                                            
                                                            else if(isset($viewproducts[$i]['sellprice'],$viewproducts[$i]['newprice']) && ($viewproducts[$i]['newprice'])>0) echo $viewproducts[$i]['newprice']; else echo $viewproducts[$i]['sellprice'];?>">                                                            
                                                            <input min="1" name="qty[]" value="1" type="hidden" class="btn btn-icon btn-soft-primary qty-btn qty">
                                            <?php 
                                                if(isset($viewproducts[$i]['avail']) && $viewproducts[$i]['avail'] > 0){ echo "<button type='submit' name='add-to-cart' class='btn btn-icon btn-pills btn-soft-primary'><i data-feather='shopping-cart' class='icons'></i> <li class='mt-2'></button>";}
                                                else{
                                                    echo "__";
                                                }
                                            ?>
                                        </i></li>
                                            </form>                                        
                                        </ul>
                                    </div>
                                    <div class="card-body content pt-4 p-2">
                                        <a id="name" href="proddetails.php?sid=<?php echo $viewproducts[$i]['catid']; ?>&id=<?php echo $viewproducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($viewproducts[$i]['name'],$viewproducts[$i]['brand'])) echo $viewproducts[$i]['brand'].' '.$viewproducts[$i]['name']; ?></a>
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
                                            <h6 class="text-dark small fst-italic mb-0 mt-1">
                                                <?php 
                                                    if(isset($_SESSION['customercategoryid'],$viewproducts[$i]['sellprice'],$viewproducts[$i]['dropshippingprice']) && ($_SESSION['customercategoryid']==2) && ($viewproducts[$i]['dropshippingprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['dropshippingprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2).'</del>'; 
                                                    
                                                    else if(isset($viewproducts[$i]['sellprice'],$viewproducts[$i]['newprice']) && ($viewproducts[$i]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2).'</del>'; 
                                                    else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2);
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
                            <!-- PAGINATION START -->
                            <div class="col-12 mt-4 pt-2">
                                <!-- <ul class="pagination justify-content-center mb-0">
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" aria-label="Previous"><i class="mdi mdi-arrow-left"></i> Prev</a></li>
                                    <li class="page-item active"><a class="page-link" href="javascript:void(0)">1</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)">2</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)">3</a></li>
                                    <li class="page-item"><a class="page-link" href="javascript:void(0)" aria-label="Next">Next <i class="mdi mdi-arrow-right"></i></a></li>
                                </ul> -->
                            </div><!--end col-->
                            <!-- PAGINATION END -->
                        </div><!--end row-->
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End Products -->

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

        <!-- Wishlist Popup Start -->
        <div class="modal fade" id="wishlist" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content rounded shadow-lg border-0 overflow-hidden">
                    <div class="modal-body py-5">
                        <div class="text-center">
                            <div class="icon d-flex align-items-center justify-content-center bg-soft-danger rounded-circle mx-auto" style="height: 95px; width:95px;">
                                <h1 class="mb-0"><i class="uil uil-heart-break align-middle"></i></h1>
                            </div>
                            <div class="mt-4">
                                <h4>Your wishlist is empty.</h4>
                                <p class="text-muted">Create your first wishlist request...</p>
                                <div class="mt-4">
                                    <a href="javascript:void(0)" class="btn btn-outline-primary">+ Create new wishlist</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Wishlist Popup End -->
  
        <!-- Offcanvas Start -->
        <div class="offcanvas bg-white offcanvas-top" tabindex="-1" id="offcanvasTop">
            <div class="offcanvas-body d-flex align-items-center align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="text-center">
                                <h4>Search now.....</h4>
                                <div class="subcribe-form mt-4">
                                    <form>
                                        <div class="mb-0">
                                            <input type="text" id="help" name="name" class="border bg-white rounded-pill" required="" placeholder="Search">
                                            <button type="submit" class="btn btn-pills btn-primary">Search</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end container-->
            </div>
        </div>
        <!-- Offcanvas End -->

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