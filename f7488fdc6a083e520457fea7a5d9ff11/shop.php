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
    admin_header('Monkem Varieties Store:: Official Websiste');

    if(isset($_POST['upload'])) $add = addNewProductandCategory($conn,$_POST,'product');
    $productcategory = getProductCategory($conn);
    $viewproducts = getAllProduct($conn);
    $viewrecentproducts = getRecentProduct($conn);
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
                        <div class="d-md-flex justify-content-between">
                            <div>
                                <h5 class="mb-0">Shop</h5>

                                <nav aria-label="breadcrumb" class="d-inline-block mt-1">
                                    <ul class="breadcrumb breadcrumb-muted bg-transparent rounded mb-0 p-0">
                                        <li class="breadcrumb-item text-capitalize"><a href="index.html">Monkem</a></li>
                                        <li class="breadcrumb-item text-capitalize active" aria-current="page">Shop</li>
                                    </ul>
                                </nav>
                            </div>

                            <div class="mt-4 mt-sm-0">
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-product">Add Product</a>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-0">Product Categories</h5>
                            </div><!--end col-->
                        </div><!--end row-->
                        <div class="row">
                            <?php 
                                if(isset($productcategory) && count($productcategory) > 0) {
                                    for($i = 0; $i < count($productcategory); $i++){
                                        // print_r($productcategory);        
                            ?>
                            <div class="col-lg-2 col-md-4 col-6 mt-4">
                                <a href="javascript:void(0)" class="card explore-feature border-0 rounded text-center bg-white">
                                    <div class="card-body">
                                    <?php
                                        if(isset($productcategory,$productcategory[$i],$productcategory[$i]['imgurl']) && is_file($productcategory[$i]['imgurl'])) {
                                            $picurl = $productcategory[$i]['imgurl'];
                                        }
                                        else if(isset($productcategory,$productcategory[$i],$productcategory[$i]['imgurl']) && is_file("assets/images/shop/categories/".$productcategory[$i]['imgurl'])) {
                                            $picurl = "assets/images/shop/categories/".$productcategory[$i]['imgurl'];
                                        }
                                        else if(isset($productcategory,$productcategory[$i],$productcategory[$i]['imgurl']) && is_file($productcategory[$i]['imgurl'])) {
                                            $picurl = $productcategory[$i]['imgurl'];
                                        }
                                        else if(isset($productcategory,$productcategory[$i],$productcategory[$i]['imgurl']) && is_file("assets/images/shop/categories/".$productcategory[$i]['imgurl'])) {
                                            $picurl = "assets/images/shop/categories/".$productcategory[$i]['imgurl'];
                                        }
                                        else {
                                            $picurl = "assets/images/shop/categories/logo-icon.png";	
                                        }
                                    ?>    
                                    <!-- <img src="assets/images/shop/categories/fashion.jpg" class="avatar avatar-small rounded-circle shadow-md" alt=""> -->
                                        <img src="<?php if(isset($picurl)) echo $picurl;  ?>" alt="user-img" class="avatar avatar-small rounded-circle shadow-md">
                                        <div class="content mt-3">
                                            <h6 class="mb-0 text-dark"> 
                                                <?php  if(isset($productcategory[$i]['catname'])) echo $productcategory[$i]['catname'];  ?>
                                            </h6>
                                        </div>
                                    </div>
                                </a>
                            </div><!--end col-->
                            <?php
                                    }
                                }
                            ?>
                        </div><!--end row-->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-0">Recent Products</h5>
                            </div><!--end col-->
                        </div><!--end row-->
                        <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-2 row-cols-1">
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
                                        else if(isset($viewrecentproducts,$viewrecentproducts[$i],$viewrecentproducts[$i]['imgurl']) && is_file("assets/images/shop/product/".$viewrecentproducts[$i]['imgurl'])) {
                                            $picurl = "assets/images/shop/product/".$viewrecentproducts[$i]['imgurl'];
                                        }
                                        else if(isset($viewrecentproducts,$viewrecentproducts[$i],$viewrecentproducts[$i]['imgurl']) && is_file($viewrecentproducts[$i]['imgurl'])) {
                                            $picurl = $viewrecentproducts[$i]['imgurl'];
                                        }
                                        else if(isset($viewrecentproducts,$viewrecentproducts[$i],$viewrecentproducts[$i]['imgurl']) && is_file("assets/images/shop/product/".$viewrecentproducts[$i]['imgurl'])) {
                                            $picurl = "assets/images/shop/product/".$viewrecentproducts[$i]['imgurl'];
                                        }
                                        else {
                                            $picurl = "assets/images/shop/product/logo-icon.png";	
                                        }
                                    ?>
                                        <a href="proddetails.php?id=<?php echo $viewproducts[$i]['productid']; ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="100%" class="img-fluid" alt=""></a>
                                        <a href="proddetails.php?id=<?php echo $viewproducts[$i]['productid']; ?>" class="overlay-work">
                                            <img src="src="<?php if(isset($picurl)) echo $picurl;  ?>"  height="100%" class="img-fluid" alt="">
                                        </a>
                                        <ul class="list-unstyled shop-icons">
                                            <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="proddetails.php?id=<?php echo $viewproducts[$i]['productid']; ?>" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="shop-cart.html" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content p-3 border-top">
                                        <a href="proddetails.php?id=<?php echo $viewproducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($viewrecentproducts[$i]['name'],$viewrecentproducts[$i]['brand'])) echo $viewrecentproducts[$i]['brand'].' '.$viewrecentproducts[$i]['name'];?></a>
                                        <div class="d-flex justify-content-between mt-1">
                                            <h6 class="text-dark small fst-italic mb-0 mt-1"><?php   if(isset($viewrecentproducts[$i]['sellprice'],$viewrecentproducts[$i]['newprice']) && ($viewrecentproducts[$i]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewrecentproducts[$i]['sellprice'],2).'</del>'; 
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
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-0">All Products</h5>
                            </div><!--end col-->
                        </div><!--end row-->
                    
                        <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-2 row-cols-1">
                            <?php 
                                if(isset($viewproducts) && count($viewproducts) > 0) {
                                    for($i = 0; $i < count($viewproducts); $i++){
                                        // print_r($viewproducts);        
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
                                        if(isset($viewproducts,$viewproducts[$i],$viewproducts[$i]['imgurl']) && is_file($viewproducts[$i]['imgurl'])) {
                                            $picurl = $viewproducts[$i]['imgurl'];
                                        }
                                        else if(isset($viewproducts,$viewproducts[$i],$viewproducts[$i]['imgurl']) && is_file("assets/images/shop/product/".$viewproducts[$i]['imgurl'])) {
                                            $picurl = "assets/images/shop/product/".$viewproducts[$i]['imgurl'];
                                        }
                                        else if(isset($viewproducts,$viewproducts[$i],$viewproducts[$i]['imgurl']) && is_file($viewproducts[$i]['imgurl'])) {
                                            $picurl = $viewproducts[$i]['imgurl'];
                                        }
                                        else if(isset($viewproducts,$viewproducts[$i],$viewproducts[$i]['imgurl']) && is_file("assets/images/shop/product/".$viewproducts[$i]['imgurl'])) {
                                            $picurl = "assets/images/shop/product/".$viewproducts[$i]['imgurl'];
                                        }
                                        else {
                                            $picurl = "assets/images/shop/product/logo-icon.png";	
                                        }
                                    ?>
                                        <a href="proddetails.php?id=<?php echo $viewproducts[$i]['productid']; ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" height="100%" class="img-fluid" alt=""></a>
                                        <a href="proddetails.php?id=<?php echo $viewproducts[$i]['productid']; ?>" class="overlay-work">
                                            <img src="src="<?php if(isset($picurl)) echo $picurl;  ?>"  height="100%" class="img-fluid" alt="">
                                        </a>
                                        <ul class="list-unstyled shop-icons">
                                            <li><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="proddetails.php?id=<?php echo $viewproducts[$i]['productid']; ?>" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="shop-cart.html" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content p-3 border-top">
                                        <a href="proddetails.php?id=<?php echo $viewproducts[$i]['productid']; ?>" class="text-dark product-name h6"><?php  if(isset($viewproducts[$i]['name'],$viewproducts[$i]['brand'])) echo $viewproducts[$i]['brand'].' '.$viewproducts[$i]['name'];?></a>
                                        <div class="d-flex justify-content-between mt-1">
                                            <h6 class="text-dark small fst-italic mb-0 mt-1"><?php   if(isset($viewproducts[$i]['sellprice'],$viewproducts[$i]['newprice']) && ($viewproducts[$i]['newprice'])>0) echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['newprice'],2).'<br><del class="text-danger ms-2">'.'<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2).'</del>'; 
                                           else echo '<i class="mdi mdi-currency-ngn pull-right text-dark"></i>'.number_format($viewproducts[$i]['sellprice'],2);?></h6>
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

                    </div>
                </div><!--end container-->

                <?php admin_footer(); ?>        
                <!-- End -->
            </main>
            <!--End page-content" -->
        </div>
        <!-- page-wrapper -->

        <!-- Start Modal -->
        <div class="modal fade" id="add-product" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-bottom p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Add New Product</h5>
                        <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i class="uil uil-times fs-4 text-dark"></i></button>
                    </div>

                    <div class="modal-body p-3 pt-4">
                        <?php    
                            if(isset($add) && $add===true){
                                echo "<script>alert('You have sucessfully added the Data to the Database?'); </script>";
                            }
                            else if(isset($add) && $add===false){
                                echo "<script> alert('Error in adding the data to the table'); </script> ";	
                            }
                            else if(isset($add) && $add==-1){
                                echo "<script> alert('We encounter error while uploading the image'); </script> ";	
                            }
                        ?>
                        <form class="form" id="frm" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>" enctype="multipart/form-data"  validate>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-grid me-md-4">
                                    <p class="text-muted">Upload the product image here, Please click "Select Image" Button.</p>
                                        <div class="preview-box d-block justify-content-center rounded shadow overflow-hidden bg-light p-1"></div>
                                        <input type="file" id="input-file" name="imgurl" accept="image/*" onchange={handleChange()} hidden required="required" />
                                        <label class="btn-upload btn btn-primary mt-4" for="input-file">Select Image</label>
                                    </div>
                                </div><!--end col-->

                                <div class="col-md-6 mt-4 mt-sm-0">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Product Category<span class="text-danger">*</span></label>
                                                <select id="catid" name="catid" class="form-control" data-toggle="tooltip" data-trigger="hover" data-placement="top" data-title="Priority">
                                                    <option value="" selected>Select an Option</option>
                                                    <?php 
                                                        if(isset($productcategory) && count($productcategory) > 0) {
                                                            for($i = 0; $i < count($productcategory); $i++){
                                                                echo "<option value='".$productcategory[$i]['catid']."'>".$productcategory[$i]['catname']."</option>";   
                                                            }
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                                <input name="name" id="name" type="text" class="form-control" placeholder="Title :">
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Brand<span class="text-danger">*</span></label>
                                                <input name="brand" id="brand" type="text" class="form-control" placeholder="Title :">
                                            </div>
                                        </div><!--end col-->

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                                <textarea name="description" id="description" class="form-control" placeholder="Write few words to describe this product:"></textarea>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Overview<span class="text-danger">*</span></label>
                                                <textarea name="overview" id="overview" row="5" col="15" class="form-control" placeholder="Give more detail about this product:"></textarea>
                                            </div>
                                        </div><!--end col-->

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Additional inforation<span class="text-danger">*</span></label>
                                                <textarea name="additionalinfo" id="additionalinfo" row="5" col="15" class="form-control" placeholder="Enter additional information about this product:"></textarea>
                                            </div>
                                        </div><!--end col-->

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Quantity:</label>
                                                <input type="number" name="qtysupplied" min="0" class="form-control" placeholder="Available Quantity" aria-label="quantity" aria-describedby="basic-addon1">
                                            </div>
                                        </div><!--end col-->

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"> Cost Price: </label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text border bg-transparent" id="basic-addon1">NGN</span>
                                                    <input type="number" name = "buyprice" min="0" class="form-control" placeholder="buyprice" aria-label="Cost Price" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"> Sell Price: </label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text border bg-transparent" id="basic-addon1">NGN</span>
                                                    <input type="number" name = "sellprice" min="0" class="form-control" placeholder="sellprice" aria-label="Sell Price" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"> Dropshiper Price: </label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text border bg-transparent" id="basic-addon1">NGN</span>
                                                    <input type="number" name ="dropshippingprice" min="0" class="form-control" placeholder="Dropshiper Price" aria-label="Cost Price" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-lg-12 text-end">
                                            <button type="submit" name="upload" value="imgurl" class="btn btn-primary">Add Product</button>
                                        </div><!--end col-->
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End modal -->
        <script>
            const handleChange = () => {
            const fileUploader = document.querySelector('#input-file');
                const getFile = fileUploader.files
                if (getFile.length !== 0) {
                    const uploadedFile = getFile[0];
                    readFile(uploadedFile);
                }
            }

            const readFile = (uploadedFile) => {
                if (uploadedFile) {
                    const reader = new FileReader();
                    reader.onload = () => {
                    const parent = document.querySelector('.preview-box');
                    parent.innerHTML = `<img width="100%" class="preview-content" src=${reader.result} />`;
                    };
                    
                    reader.readAsDataURL(uploadedFile);
                }
            };
        </script>
    </body>

</html>

<?php 
}
    }
?>