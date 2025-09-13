<?php
    if(is_file("../methods/functions.php")) include_once("../methods/functions.php");
    if(is_file("../inc/template_header_footer.php")) include_once("../inc/template_header_footer.php");
    admin_header('Monkem Varieties Store:: Official Websiste');

    if(isset($_POST['upload'])) $add = addNewProductandCategory($conn,$_POST,'productcategory');

    $productcategory = getProductCategory($conn);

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
                                        <li class="breadcrumb-item text-capitalize active" aria-current="page">Categories</li>
                                    </ul>
                                </nav>
                            </div>

                            <div class="mt-4 mt-sm-0">
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-product">Add New Category</a>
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
                    </div>
                </div><!--end container-->

                <?php //admin_footer(); ?>        
                <!-- End -->
            </main>
            <!--End page-content" -->
        </div>
        <!-- page-wrapper -->

        <!-- Start Modal -->
        <div class="modal fade" id="add-product" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-bottom p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Add Product Category</h5>
                        <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i class="uil uil-times fs-4 text-dark"></i></button>
                    </div>

                    <div class="modal-body p-3 pt-4">
                        <div class="row">
                            <div class="col-md-12">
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
                                    <div class="d-grid me-md-4">
                                    <p class="text-muted">Upload the category image here.</p>
                                    <div class="preview-box d-block justify-content-center rounded shadow overflow-hidden bg-light p-1"></div>
                                    <input type="file" id="input-file" name="imgurl" accept="image/*" onchange={handleChange()} hidden required="required"/>
                                    <label class="btn-upload btn btn-primary mt-4" for="input-file">Select Image</label>
                                </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                                <input name="catname" id="catname" type="text" class="form-control" placeholder="Category Name :" required="required">
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-lg-12 text-end">
                                            <button type="submit" name="upload" value="imgurl" class="btn btn-primary">Add Category</button>
                                        </div><!--end col-->
                                    </div>
                                </form>
                            </div><!--end col-->
                        </div><!--end row-->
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
                                        <li class="breadcrumb-item text-capitalize active" aria-current="page">Categories</li>
                                    </ul>
                                </nav>
                            </div>

                            <div class="mt-4 mt-sm-0">
                                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-product">Add New Category</a>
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
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-bottom p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Add Product Category</h5>
                        <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i class="uil uil-times fs-4 text-dark"></i></button>
                    </div>

                    <div class="modal-body p-3 pt-4">
                        <div class="row">
                            <div class="col-md-12">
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
                                    <div class="d-grid me-md-4">
                                    <p class="text-muted">Upload the category image here.</p>
                                    <div class="preview-box d-block justify-content-center rounded shadow overflow-hidden bg-light p-1"></div>
                                    <input type="file" id="input-file" name="imgurl" accept="image/*" onchange={handleChange()} hidden required="required"/>
                                    <label class="btn-upload btn btn-primary mt-4" for="input-file">Select Image</label>
                                </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                                <input name="catname" id="catname" type="text" class="form-control" placeholder="Category Name :" required="required">
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-lg-12 text-end">
                                            <button type="submit" name="upload" value="imgurl" class="btn btn-primary">Add Category</button>
                                        </div><!--end col-->
                                    </div>
                                </form>
                            </div><!--end col-->
                        </div><!--end row-->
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