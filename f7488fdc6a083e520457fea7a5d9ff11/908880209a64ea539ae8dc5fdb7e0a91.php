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
        if(isset($_SESSION['valid_user'],$_SESSION['usertypeid'])) $check = checkUsertype($conn,$_SESSION['valid_user'],1); 
            if(!$check){
                if(is_file("../inc/permission.php")) include_once("../inc/permission.php");
            }
else {
    if(is_file("../methods/functions.php")) include_once("../methods/functions.php");
    if(is_file("../inc/template_header_footer.php")) include_once("../inc/template_header_footer.php");
    admin_header('Monkem Varieties Store:: Official Websiste');

    if(isset($_POST['upload'])) $add = addNewProductandCategory($conn,$_POST,'product');

    $viewallproducts = getAllProductDetails($conn);  
       

?>
       <!-- <link href="tableasset/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />  -->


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
                                <nav aria-label="breadcrumb" class="d-inline-block mt-1">
                                    <ul class="breadcrumb breadcrumb-muted bg-transparent rounded mb-0 p-0">
                                        <li class="breadcrumb-item text-capitalize"><a href="index.html">Monkem</a></li>
                                        <li class="breadcrumb-item text-capitalize active" aria-current="page">Stocks</li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between p-4 bg-white shadow rounded-top">
                            <h4 class="fw-bold mb-0">Available Stocks List</h4>
                        </div>
                        <div class="card-box table-responsive">
                            <div class="row">
                                <div class="col-sm-12">
                                        <div class="card-box table-responsive">
                                                <table id="datatable-buttons" class="table table-striped table-bordered">
                                                    <thead>
                                                    <tr>
                                                        <th>Action</th>
                                                        <th>Product Image</th>
                                                        <th>Category</th>
                                                        <th>Product</th>
                                                        <th>Prices</th>
                                                        <th>Qty Suppl.</th>
                                                        <th>Stock</th>
                                                        <th>Overview</th>
                                                        <th>Description</th>
                                                        <th>Additional Info</th>
                                                    </tr>
                                                    </thead>
                                                    <tfoot>
                                                    <tr>
                                                        <th>Action</th>
                                                        <th>Product Image</th>
                                                        <th>Category</th>
                                                        <th>Product</th>
                                                        <th>Prices</th>
                                                        <th>Qty Suppl.</th>
                                                        <th>Stock</th>
                                                        <th>Overview</th>
                                                        <th>Description</th>
                                                        <th>Additional Info</th>
                                                    </tr>
                                                    </tfoot>
                                                    <tbody>
                                                    <?php
                                                        if(isset($viewallproducts) && count($viewallproducts) > 0){
                                                            for($i=0; $i < count ($viewallproducts); $i++){
                                                    ?>
                                                    <tr>
                                                        <td class="text-center">                            
                                                            <?php 
                                                                if(isset($viewallproducts[$i]['productid'])) {
                                                                    echo "<a href='#' class='btn btn-primary waves-effect waves-light' data-bs-toggle='modal' data-bs-target='#add-product' onclick=\"document.getElementById('productid').value= '".$viewallproducts[$i]['productid']."';document.getElementById('imgurl').value= '".(isset($viewallproducts[$i]['imgurl']) ? $viewallproducts[$i]['imgurl'] : '')."'; document.getElementById('catid').value= '".(isset($viewallproducts[$i]['catid']) ? $viewallproducts[$i]['catid'] : '')."'; document.getElementById('name').value= '".(isset($viewallproducts[$i]['name']) ? $viewallproducts[$i]['name'] : '')."'; document.getElementById('brand').value= '".(isset($viewallproducts[$i]['brand']) ? $viewallproducts[$i]['brand'] : '')."';  document.getElementById('description').value= '".(isset($viewallproducts[$i]['description']) ? $viewallproducts[$i]['description'] : '')."'; document.getElementById('overview').value= '".(isset($viewallproducts[$i]['overview']) ? $viewallproducts[$i]['overview'] : '')."';  document.getElementById('additionalinfo').value= '".(isset($viewallproducts[$i]['additionalinfo']) ? $viewallproducts[$i]['additionalinfo'] : '')."'; document.getElementById('qtysupplied').value= '".(isset($viewallproducts[$i]['qtysupplied']) ? $viewallproducts[$i]['qtysupplied'] : '')."'; document.getElementById('buyprice').value= '".(isset($viewallproducts[$i]['buyprice']) ? $viewallproducts[$i]['buyprice'] : '')."'; document.getElementById('sellprice').value= '".(isset($viewallproducts[$i]['sellprice']) ? $viewallproducts[$i]['sellprice'] : '')."'; document.getElementById('dropshippingprice').value= '".(isset($viewallproducts[$i]['dropshippingprice']) ? $viewallproducts[$i]['dropshippingprice'] : '')."' \";  ' > ".((isset($viewallproducts[$i]['sellprice'],$viewallproducts[$i]['dropshippingprice'],$viewallproducts[$i]['productid']) && !empty($viewallproducts[$i]['sellprice'])) ? "Update" : "Set")." this  Product</a>"; 
                                                                }                                                            
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                if(isset($viewallproducts,$viewallproducts[$i],$viewallproducts[$i]['imgurl']) && is_file($viewallproducts[$i]['imgurl'])) {
                                                                    $picurl = $viewallproducts[$i]['imgurl'];
                                                                }
                                                                else if(isset($viewallproducts,$viewallproducts[$i],$viewallproducts[$i]['imgurl']) && is_file("assets/images/shop/product/".$viewallproducts[$i]['imgurl'])) {
                                                                    $picurl = "assets/images/shop/product/".$viewallproducts[$i]['imgurl'];
                                                                }
                                                                else if(isset($viewallproducts,$viewallproducts[$i],$viewallproducts[$i]['imgurl']) && is_file($viewallproducts[$i]['imgurl'])) {
                                                                    $picurl = $viewallproducts[$i]['imgurl'];
                                                                }
                                                                else if(isset($viewallproducts,$viewallproducts[$i],$viewallproducts[$i]['imgurl']) && is_file("assets/images/shop/product/".$viewallproducts[$i]['imgurl'])) {
                                                                    $picurl = "assets/images/shop/product/".$viewallproducts[$i]['imgurl'];
                                                                }
                                                                else {
                                                                    $picurl = "assets/images/shop/product/logo-icon.png";	
                                                                }
                                                            ?>
                                                            <a href="<?php if(isset($picurl)) echo $picurl;  ?>"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="img-fluid" alt="product_image" width="100"></a> <br>Product id: <?php if(isset($viewallproducts[$i]['productid'])) echo $viewallproducts[$i]['productid']; ?>
                                                        </td>
                                                        <td><?php if(isset($viewallproducts[$i]['catname'])) echo $viewallproducts[$i]['catname']; ?></td>
                                                        <td class="text-center"><?php if(isset($viewallproducts[$i]['name'],$viewallproducts[$i]['brand'])) echo $viewallproducts[$i]['name'].' - '.$viewallproducts[$i]['brand']; ?></td>
                                                        <td><?php if(isset($viewallproducts[$i]['buyprice'],$viewallproducts[$i]['sellprice'],$viewallproducts[$i]['dropshippingprice'])) echo '<br>Buy Price:<br><i class="mdi mdi-currency-ngn"></i>'.number_format($viewallproducts[$i]['buyprice'],2).'<br><br>Sell Price:<br> <i class="mdi mdi-currency-ngn"></i>'.number_format($viewallproducts[$i]['sellprice'],2).'<br><br>Dropshipping  Price:<br> <i class="mdi mdi-currency-ngn"></i>'.number_format($viewallproducts[$i]['dropshippingprice'],2).'<br><br>Promo  Price:<br> <i class="mdi mdi-currency-ngn"></i>'.number_format($viewallproducts[$i]['newprice'],2); ?></td> 
                                                        <td class="text-right"><?php if(isset($viewallproducts[$i]['qtysupplied'])) echo $viewallproducts[$i]['qtysupplied']; ?></td>                                          
                                                        <td><?php if(isset($viewallproducts[$i]['availability'])) echo $viewallproducts[$i]['availability']; ?></td> 
                                                        <td class="text-right"><?php if(isset($viewallproducts[$i]['overview'])) echo $viewallproducts[$i]['overview']; ?></td>
                                                        <td class="text-right"><?php if(isset($viewallproducts[$i]['description'])) echo $viewallproducts[$i]['description']; ?></td>
                                                        <td class="text-right"><?php if(isset($viewallproducts[$i]['additionalinfo'])) echo $viewallproducts[$i]['additionalinfo']; ?></td>                                         
                                                    </tr>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                    </tbody>
                                                </table>
                                        </div><!--end col-->  
                                </div>
                            </div>
                        </div>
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
                        <h5 class="modal-title" id="exampleModalLabel">Update This Product</h5>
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
                        <form class="form" id="frm" method="post" action="<?php echo $_SERVER['REQUEST_URI']?>" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-grid me-md-4">
                                    <p class="text-muted">Upload the product image here, Please click "Select Image" Button.</p>
                                        <div class="preview-box d-block justify-content-center rounded shadow overflow-hidden bg-light p-1"></div>
                                        <input type="file" id="imgurl" value="<?php if(isset($_REQUEST['imgurl'])) echo urldecode($_REQUEST['imgurl']); ?>" name="imgurl" accept="image/*" onchange={handleChange()} hidden required="required" />
                                        <label class="btn-upload btn btn-primary mt-4" for="input-file">Select Image</label>
                                    </div>
                                </div><!--end col-->

                                <div class="col-md-6 mt-4 mt-sm-0">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Product Category<span class="text-danger">*</span></label>
                                                <select id="catid" name="catid" class="form-control" data-toggle="tooltip" data-trigger="hover" data-placement="top" data-title="Priority">
                                                    <option value="<?php if(isset($_REQUEST['catid'])) echo urldecode($_REQUEST['catid']); ?>"  selected>Select an Option</option>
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
                                                <input name="name" value="<?php if(isset($_REQUEST['name'])) echo urldecode($_REQUEST['name']); ?>"  id="name" type="text" class="form-control" placeholder="Title :">
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Brand<span class="text-danger">*</span></label>
                                                <input name="brand" value="<?php if(isset($_REQUEST['brand'])) echo urldecode($_REQUEST['brand']); ?>"  id="brand" type="text" class="form-control" placeholder="Title :">
                                            </div>
                                        </div><!--end col-->
                                        <div class="form-group col-md-12">
                                            <div class="position-relative has-icon-left">
                                                <input type="text" name="productid" value="<?php if(isset($_REQUEST['catid'])) echo urldecode($_REQUEST['catid']); ?>" id="catid" class="form-control" readonly>
                                                <div class="form-control-position">
                                                    <i class="icon-briefcase4"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                                <textarea name="description" value="<?php if(isset($_REQUEST['description'])) echo urldecode($_REQUEST['description']); ?>"  id="description" class="form-control" placeholder="Write few words to describe this product:"></textarea>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Overview<span class="text-danger">*</span></label>
                                                <textarea name="overview" value="<?php if(isset($_REQUEST['overview'])) echo urldecode($_REQUEST['overview']); ?>" id="overview" row="5" col="15" class="form-control" placeholder="Give more detail about this product:"></textarea>
                                            </div>
                                        </div><!--end col-->

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Additional inforation<span class="text-danger">*</span></label>
                                                <textarea name="additionalinfo" value="<?php if(isset($_REQUEST['additionalinfo'])) echo urldecode($_REQUEST['additionalinfo']); ?>" id="additionalinfo" row="5" col="15" class="form-control" placeholder="Enter additional information about this product:"></textarea>
                                            </div>
                                        </div><!--end col-->

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Quantity:</label>
                                                <input type="number" value="<?php if(isset($_REQUEST['qtysupplied'])) echo urldecode($_REQUEST['qtysupplied']); ?>" id="qtysupplied" name="qtysupplied" min="0" class="form-control" placeholder="Available Quantity" aria-label="quantity" aria-describedby="basic-addon1">
                                            </div>
                                        </div><!--end col-->

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"> Cost Price: </label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text border bg-transparent" id="basic-addon1">NGN</span>
                                                    <input type="number" value="<?php if(isset($_REQUEST['buyprice'])) echo urldecode($_REQUEST['buyprice']); ?>" id = "buyprice" name = "buyprice" min="0" class="form-control" placeholder="buyprice" aria-label="Cost Price" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"> Sell Price: </label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text border bg-transparent" id="basic-addon1">NGN</span>
                                                    <input type="number" value="<?php if(isset($_REQUEST['sellprice'])) echo urldecode($_REQUEST['sellprice']); ?>" id = "sellprice" name = "sellprice" min="0" class="form-control" placeholder="sellprice" aria-label="Sell Price" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"> Dropshiper Price: </label>
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text border bg-transparent" id="basic-addon1">NGN</span>
                                                    <input type="number" value="<?php if(isset($_REQUEST['dropshippingprice'])) echo urldecode($_REQUEST['dropshippingprice']); ?>" id ="dropshippingprice" name ="dropshippingprice" min="0" class="form-control" placeholder="Dropshiper Price" aria-label="Cost Price" aria-describedby="basic-addon1">
                                                </div>
                                            </div>
                                        </div><!--end col-->
                                        <div class="col-lg-12 text-end">
                                            <button type="submit" name="update" value="updateproduct" class="btn btn-primary">Update Product</button>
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