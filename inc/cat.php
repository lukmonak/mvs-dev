<?php
    if(is_file("../methods/functions.php")) include_once("../methods/functions.php");
    $productcategory = getProductCategory($conn);
?>
<div class="container mt-100 mt-60 slideInUp" data-aos="fade-up" data-aos-duration="1400">
    <div class="row mt-4">
        <div class="col-12">
            <h5 class="mb-0">Categories</h5>
        </div><!--end col-->
    </div><!--end row-->
    <div class="row">
        <?php 
            if(isset($productcategory) && count($productcategory) > 0) {
                for($i = 0; $i < count($productcategory); $i++){
                    // print_r($productcategory);        
        ?>
        <div class="col-lg-2 col-md-4  col-6 mt-4" data-aos="fade-right" data-aos-duration="2400" data-aos-easing=ease-in-sine>
            <a class="card explore-feature border-0 rounded text-center bg-white" href="shop-grids.php?catid=<?php echo $productcategory[$i]['catid']; ?>">
                <div class="card-body bg-light">
                    <?php
                        if(isset($productcategory,$productcategory[$i],$productcategory[$i]['imgurl']) && is_file($productcategory[$i]['imgurl'])) {
                            $picurl = $productcategory[$i]['imgurl'];
                        }
                        else if(isset($productcategory,$productcategory[$i],$productcategory[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/categories/".$productcategory[$i]['imgurl'])) {
                            $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/categories/".$productcategory[$i]['imgurl'];
                        }
                        else if(isset($productcategory,$productcategory[$i],$productcategory[$i]['imgurl']) && is_file($productcategory[$i]['imgurl'])) {
                            $picurl = $productcategory[$i]['imgurl'];
                        }
                        else if(isset($productcategory,$productcategory[$i],$productcategory[$i]['imgurl']) && is_file("f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/categories/".$productcategory[$i]['imgurl'])) {
                            $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/categories/".$productcategory[$i]['imgurl'];
                        }
                        else {
                            $picurl = "f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/categories/logo-icon.png";	
                        }
                    ?>    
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
</div><!--end container-->