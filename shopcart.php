<?php
    session_start();
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    template_header('Monkem Varieties Store:: Shopcat');
    $productcategory = getProductCategory($conn);

    $_SESSION['invoiceno'] = rand(100100,101000).'-'.date('dmy');
    // echo $_SESSION['customercategoryid'];
    // echo $_SESSION['valid_user'];
    // print_r($_POST['price']);

    if (isset($_GET['remove'])) {
        $productid = $_GET['id'];
    
        if (isset($_SESSION['cart'][$productid])) {
            unset($_SESSION['cart'][$productid]);
        }
    }

    if (isset($_POST['add-to-cart'])) {
        $productids = $_POST['productid'];
        $prices = $_POST['price'];
        $qtys = $_POST['qty'];
        $names = $_POST['name'];
        $brands = $_POST['brand'];
        $imgs = $_POST['img'];
    
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }
    
        foreach ($productids as $index => $productid) {
            $price = $prices[$index];
            $qty = $qtys[$index];
            $name = $names[$index];
            $brand = $brands[$index];
            $img = $imgs[$index];
    
            if (isset($_SESSION['cart'][$productid])) {
                $_SESSION['cart'][$productid]['qty'] += $qty;
            } else {
                $_SESSION['cart'][$productid] = array(
                    'id' => $productid,
                    'price' => $price,
                    'qty' => $qty,
                    'name' => $name,
                    'brand' => $brand,
                    'img' => $img
                );
            }
        }
    }


    if (isset($_POST['update-cart'])) {
        $productids = $_POST['productid'];
        $qtys = $_POST['qty'];
    
        foreach ($productids as $index => $productid) {
            $qty = $qtys[$index];
    
            if (isset($_SESSION['cart'][$productid])) {
                if ($qty > 0) {
                    $_SESSION['cart'][$productid]['qty'] = $qty;
                } else {
                    unset($_SESSION['cart'][$productid]);
                }
            }
        }
    }
 
    
    $cartsubtotal = 0;
    $cartdiscount = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productdata) {
            $cartsubtotal += $productdata['qty'] * $productdata['price'];
        }
        $cartdiscount = $cartsubtotal * 0.00; // Assuming discount calculation logic will be added
    }
    $carttotal = $cartsubtotal - $cartdiscount;
    $_SESSION['total'] = $carttotal ;

           
?>

    
    <body>
    <link href="plugins\select2\css\select2.css" rel="stylesheet" />
    <link href="plugins\select2\css\select2.min.css" rel="stylesheet" />        
        <!-- Navbar STart -->
        <?php navbar(); ?>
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
                            <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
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

        <!-- Start -->
        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive bg-white shadow rounded">
                        <form method="post" class="form" id="frm" action="<?php echo $_SERVER['PHP_SELF']?>">
                        <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart']) && !empty($_POST)){?>
                            <table class="table mb-0 table-center">
                                <thead>
                                    <tr>
                                        <th class="border-bottom py-3" style="min-width:20px "></th>
                                        <th class="border-bottom text-start py-3" style="min-width: 300px;">Product</th>
                                        <th class="border-bottom text-center py-3" style="min-width: 160px;">Price</th>
                                        <th class="border-bottom text-center py-3" style="min-width: 160px;">Qty</th>
                                        <th class="border-bottom text-end py-3 pe-4" style="min-width: 160px;">Total</th>
                                    </tr>
                                </thead>
                                <?php 

                                    foreach($_SESSION['cart'] as $productdata => $id){
                                ?>
                                <tbody>
                                    <tr class="shop-list">
                                        <td class="h6 text-center"><a href="" class="text-danger"><i class="uil uil-times"></i></a></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                            <img src="f7488fdc6a083e520457fea7a5d9ff11/assets/images/shop/product/<?php echo $id['img']; ?>" class="img-fluid avatar avatar-small rounded shadow" style="height:auto;" alt="">
                                            <h6 class="mb-0 ms-3"><?php echo $id['name'].' '.$id['brand']; ?></h6>
                                            </div>
                                        </td>
                                        <td class="text-center"><?php echo number_format($id['price']); ?></td>
                                        <td class="text-center qty-icons">
                                        <input name="productid[]" value="<?php echo $id['id']; ?>" type="hidden">
                                        <!-- <input min="0" name="qty[]" value="<?php echo $id['qty']; ?>" type="number"  -->
                                            <button type="button" onclick="updateQuantity(this, -1)" class="btn btn-icon btn-soft-primary minus">-</button>
                                            <input min="0" name="qty[]" value="<?php echo $id['qty']; ?>" type="number" class="btn btn-icon btn-soft-primary qty-btn quantity">
                                            <button type="button" onclick="updateQuantity(this, 1)" class="btn btn-icon btn-soft-primary plus">+</button>
                                        <td class="text-end fw-bold pe-4"><?php echo number_format(($id['price']*$id['qty']),2); ?></td>
                                    </tr>
                                    <?php 
                                        }
                                    }else {?>
                                    <p>Your cart is empty</p>
                                <?php }; ?>                                
                            </tbody>
                            </table>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
                <div class="row">
                    <div class="col-lg-8 col-md-6 mt-4 pt-2">
                        <a href="shop-grids.php" class="btn btn-primary">Shop More</a>
                        <button type="submit"  name="update-cart" class="btn btn-soft-primary ms-2">Update Cart</button>
                        <!-- <a href="?delete" class="btn btn-primary">Empty Cart</a> -->
                        </form>
                    </div>
                    <div class="col-lg-4 col-md-6 ms-auto mt-4 pt-2">
                        <div class="table-responsive bg-white rounded shadow">
                            <table class="table table-center table-padding mb-0">
                                <tbody>
                                    <tr>
                                        <td class="h6 ps-4 py-3">Subtotal</td>
                                        <td class="text-end fw-bold pe-4"><?php echo number_format($cartsubtotal,2); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="h6 ps-4 py-3">Discount</td>
                                        <td class="text-end fw-bold pe-4"><del><?php echo number_format($cartdiscount,2); ?></del></td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td class="h6 ps-4 py-3">Total</td>
                                        <td class="text-end fw-bold pe-4"><?php echo number_format($carttotal,2); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 pt-2 text-end">
                            <a href="checkout.php" class="btn btn-primary">Proceed to checkout</a>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->

        <script>
            function updateQuantity(button, step) {
                var input = button.parentNode.querySelector('input[type=number]');
                var currentValue = parseInt(input.value);
                if (!isNaN(currentValue)) {
                    input.value = Math.max(0, currentValue + step);
                }
            }
        </script>
        
    <!-- Footer Start -->
    <?php
        template_footer();
    ?>
    <!-- Footer End -->

        
    </body>
</html>