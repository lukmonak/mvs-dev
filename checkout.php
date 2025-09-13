<?php
    @session_start();
    if(is_file("methods/checkType.php")) include_once("methods/checkType.php");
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
        if(isset($_SESSION['valid_user'],$_SESSION['usertypeid'])) checkUsertype($conn,$_SESSION['valid_user'],3); 
            if(!checkUsertype($conn,$_SESSION['valid_user'],$_SESSION['usertypeid'])){
                if(is_file("../inc/permission.php")) include_once("../inc/permission.php");
            }
else {
    include 'methods/config.php'; // Include your database connection
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    include 'methods/config.php'; // Include your database connection
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    template_header('Monkem Varieties Store:: All Products');
    $productcategory = getProductCategory($conn);
    $viewstates = getStates($conn);
    $viewdeliveryfee = getDeleiveryFees($conn);

    $_SESSION['customerid'] = $_SESSION['id'];
    $_SESSION['items'] = $_GET;
       

    if (isset($_SESSION['items']['delid'])) {
        $_SESSION['shippingfee'] = $viewdeliveryfee[$_SESSION['items']['delid']-1]['amount'];
        $_SESSION['delid'] = $viewdeliveryfee[$_SESSION['items']['delid']-1]['delid'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        $timezone = 3600 * 1;

        $invoice_no = $_SESSION['invoiceno'];
        $receipient_first_name = $_POST['receipientfname'];
        $receipient_last_name = $_POST['receipientsurname'];
        $address = $_POST['receipientaddress'];
        $nearest_bus_stop = $_POST['receipientnearestbs'];
        $state_id = isset($_POST['receipientstateid']) ? $_POST['receipientstateid'] : '39';
        $phone = $_POST['receipientphone'];
        $comments = $_POST['comments'];
        $delivery_fee = isset($_SESSION['shippingfee']) ? $_SESSION['shippingfee'] : '0.00';
        $delid = isset($_SESSION['delid']) ? $_SESSION['delid'] : '15';
        $customer_id = $_SESSION['customerid']; // Assuming you have customer ID stored in session
        $entry_by = $_SESSION['customerid']; // Replace with actual user or system info
        $entry_date = gmdate("Y-m-d H:i:s", time()+$timezone);
        $is_deleted = 0;
        
        $payment_evidence_url = "";
        // Handle file upload
        if (isset($_FILES['peurl']) && $_FILES['peurl']['error'] == UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['peurl']['tmp_name'];
            $fileName = $_FILES['peurl']['name'];
            $fileSize = $_FILES['peurl']['size'];
            $fileType = $_FILES['peurl']['type'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));

            $allowedfileExtensions = array('jpg', 'jpeg', 'png');
            if (in_array($fileExtension, $allowedfileExtensions)) {
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $uploadFileDir = './uploads/';
                $dest_path = $uploadFileDir . $newFileName;

                if(move_uploaded_file($fileTmpPath, $dest_path)) {
                    $payment_evidence_url = $dest_path;
                } else {
                    echo 'Error moving the uploaded file.';
                }
            } else {
                echo 'Upload failed. Allowed file types: ' . implode(',', $allowedfileExtensions);
            }
        }

        foreach ($_SESSION['cart'] as $id) {
            $product_id = $id['id'];
            $product_name = $id['name'];
            $quantity = $id['qty'];
            $price = $id['price'];
            $total = $price * $quantity;

            $sql = "INSERT INTO neworder (
                invoiceno, productid, qty, price, amount, deliveryfee, 
                delid, customerid, entryby, entrydate, isDeleted, peurl, 
                receipientfname, receipientsurname, receipientaddress, receipientnearestbs, 
                receipientstateid, receipientphone, comments
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "sissddiiissssssssss",
                $invoice_no, $product_id, $quantity, $price, $total, $delivery_fee,
                $delid, $customer_id, $entry_by, $entry_date, $is_deleted, $payment_evidence_url,
                $receipient_first_name, $receipient_last_name, $address, $nearest_bus_stop,
                $state_id, $phone, $comments
            );

            if ($stmt->execute()) {
                $q = "UPDATE product SET qtysold=(SELECT qtysold+$quantity FROM product WHERE productid ='".$product_id."'),modifyby= '".$_SESSION['valid_user']."',modifydate='".gmdate("Y-m-d H:i:s", time()+$timezone)."' WHERE productid = '".$product_id."'";
                $r = mysqli_query($conn, $q);
                if($r && mysqli_affected_rows($conn) > 0){
                    echo "<script>alert('Your order has been processed sucessfully, please be patience while we process your order. Thank you');
                    window.location.href='page-thankyou.php';
                    </script>";
                    unset($_SESSION['cart']);
                }
            } else {
                echo "Error: " . $stmt->error;
            }
        }
    }
?>
    
    <body>
        <!-- Loader -->
        <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div>
        <!-- Loader -->
        
        <!-- Navbar STart -->
        <?php navbar(); ?>
        <!-- Navbar End -->
        <!-- Hero Start -->
        <section class="bg-half-170 bg-light d-table w-100">
            <div class="container">
                <div class="row mt-5 justify-content-center">
                    <div class="col-lg-12 text-center">
                        <div class="pages-heading">
                            <h4 class="title mb-0"> Checkouts </h4>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
                
                <div class="position-breadcrumb">
                    <nav aria-label="breadcrumb" class="d-inline-block">
                        <ul class="breadcrumb bg-white rounded shadow mb-0 px-4 py-2">
                            <li class="breadcrumb-item"><a href="index.php">Monkem Varieties Store</a></li>
                            <li class="breadcrumb-item"><a href="shop-grids.php">Shop</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Checkouts</li>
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
                    <div class="col-md-5 col-lg-4 order-md-last">
                        <div class="card rounded shadow p-4 border-0">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="h5 mb-0">Your Cart Summary</span>
                                <span class="badge bg-primary rounded-pill"><?php if(isset($_SESSION['cart'])) echo (count($_SESSION['cart'])); ?></span>
                            </div>
                            <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
                                // print_r($_SESSION['cart']);?>
                            <ul class="list-group mb-3 border">
                                <?php 
                                    foreach($_SESSION['cart'] as $productdata => $id){
                                ?>
                                <li class="d-flex justify-content-between lh-sm p-3 border-bottom">
                                    <div>
                                        <h6 class="my-0"><?php echo $id['name']; ?>(<?php echo $id['qty']; ?>)</h6>
                                        <small class="text-muted"><?php echo $id['brand']; ?></small>
                                    </div>
                                    <span class="text-muted"><?php echo number_format(($id['price']*$id['qty']),2); ?></span>
                                </li>
                                <?php 
                                        }
                                    }else {?>
                                    <p>Your cart is empty</p>
                                <?php }; ?> 
                                <li class="d-flex justify-content-between bg-light p-3 border-bottom">
                                    <div class="text-success">
                                        <h6 class="my-0">Promo code</h6>
                                        <small>EXAMPLECODE</small>
                                    </div>
                                    <span class="text-success">−0.00</span>
                                </li>
                                <li class="d-flex justify-content-between p-3">
                                    <span>Total (Naira)</span>
                                    <strong>N<?php echo isset($_SESSION['total']) ? number_format($_SESSION['total'],2):'0.00';?></strong>
                                </li>
                            </ul>
                    
                            <form>
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Promo code">
                                    <button type="submit" class="btn btn-secondary">Redeem</button>
                                </div>
                            </form>
                            <form id="myForm" class="needs-validation" method="get"  action="<?php echo $_SERVER['PHP_SELF']; ?>" novalidate>

                                <div class="col-md-12">
                                    <label for="delid" class="form-label">Delivery Location</label>
                                    <div class="select-container">
                                        <select name="delid" id="delid" class="form-control select2" style="width: 100%;" onchange="this.form.submit()">
                                            <option value="15" selected>Search by name/location/state</option>
                                            <?php 
                                                if(isset($viewdeliveryfee) && count($viewdeliveryfee) > 0) {
                                                    for($i = 0; $i < count($viewdeliveryfee); $i++){
                                                        echo "<option value='".$viewdeliveryfee[$i]['delid']."'>".$viewdeliveryfee[$i]['location'].'   [N'.number_format($viewdeliveryfee[$i]['amount'],2)." naira only]</option>";   
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a valid delivery location.
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <br><h6 class="text-success mb-3 mt-4 pt-4 border-top">Your delivery fee is:<br>N<?php echo isset($_SESSION['items']['delid']) ? number_format($_SESSION['shippingfee'],2):'0.00';?> naira only;</h6>
                        </div>

                    </div><!--end col-->
                    
                    <div class="col-md-7 col-lg-8">
                        <div class="card rounded shadow p-4 border-0">
                            <h4 class="mb-3">Receipient Details</h4>

                            <form id="myForm" class="needs-validation" method="post" enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" novalidate>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="receipientfname" class="form-label">First Name</label>
                                        <input type="text" class="form-control" name="receipientfname" id="receipientfname" placeholder="First Name" value="<?php if(isset($_POST['receipientfname'])) echo $_POST['receipientfname']; ?>" required>
                                        <div class="invalid-feedback">
                                            Valid first name is required.
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="receipientsurname" class="form-label">Last Name</label>
                                        <input name="receipientsurname" type="text" class="form-control" id="receipientsurname" placeholder="Last Name" value="<?php if(isset($_POST['receipientsurname'])) echo $_POST['receipientsurname']; ?>" required>
                                        <div class="invalid-feedback">
                                            Valid last name is required.
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <div class="form-icon position-relative">
                                                <i data-feather="message-circle" class="fea icon-sm icons"></i>
                                                <textarea name="receipientaddress" id="receipientaddress" rows="2" class="form-control ps-5" placeholder="Shipping Address :" required><?php if(isset($_POST['receipientaddress'])) echo $_POST['receipientaddress']; ?></textarea>
                                                <div class="invalid-feedback">
                                                    Please enter shipping address.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="receipientnearestbs" class="form-label">Nearest Bus Stop</label>
                                        <input name="receipientnearestbs" id="receipientnearestbs" type="text" class="form-control" id="nearestbusstop" placeholder="name of the nearest bus stop">                                        
                                        <div class="invalid-feedback">
                                            Please enter a valid nearest bus stop to your shipping address.
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="state" class="form-label">State</label>
                                        <select name="receipientstateid" class="form-control select2">
                                            <option value="39" selected>Select the receipt's state</option>
                                            <?php 
                                                if(isset($viewstates) && count($viewstates) > 0) {
                                                    for($i = 0; $i < count($viewstates); $i++){
                                                ?>
                                                        <option value="<?php if(isset($viewstates[$i]['stateid'])) echo $viewstates[$i]['stateid']; ?>"> <?php if(isset($viewstates[$i]['name'])) echo $viewstates[$i]['name']; ?></option>   
                                                <?php
                                                    }
                                                }
                                            ?>
                                           
                                        </select>
                                        <div class="invalid-feedback">
                                            Please select a valid state. 
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="receipientphone" class="form-label">Telephone Number <span
                                                class="text-muted"></span></label>
                                        <input type="text" class="form-control" id="receipientphone" name="receipientphone" placeholder="Telephone number">
                                        <div class="invalid-feedback">
                                            Please enter a valid phone number of the contact person for delivery.
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="comment" class="form-label">Comment(s)</label>
                                            <div class="form-icon position-relative">
                                                <i data-feather="message-circle" class="fea icon-sm icons"></i>
                                                <textarea name="comments" value="<?php echo "ye"; ?>" id="comments" rows="4" maxlength="250" class="form-control ps-5" placeholder="If you want to send more information to us concerning this order, please enter it here not more than 250 characters.:" required></textarea>
                                                <div class="invalid-feedback">
                                                    Please enter comment.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="text-success mb-3 mt-4 pt-4 border-top">Your Order Number is: <?php echo $_SESSION['invoiceno']; ?></h5>
                                    <label class="form-check-label" for="save-info">Kindly quote the first six (6)-digits of your order number as your narration</label>

                                    <input type="hidden" name="invoiceno" value="<?php if(isset($_SESSION['invoiceno'])) echo $_SESSION['invoiceno']; ?>">
                               
                                <h4 class="mb-3 mt-4 pt-4 border-top">Payment</h4>
                                <label class="form-check-label" for="accountdeatil">Kindly make payment of the sum of <h4>{N<?php echo isset($_SESSION['total'],$_SESSION['items']['delid']) ? number_format($_SESSION['total']+$_SESSION['shippingfee'],2):'0.00';?> naira only}</h4> (<label class="form-check-label" for="save-info">this amount includes your shipping fee</label>) <br>into the bank account details below:</label>
                                <div class="my-3">
                                    <div class="form-textarea">
                                    <h4 class="form-check-label" for="accountdeatil"><address> <strong>Wema bank<br>0124396498<br> Monkem Varieties Store</strong></address></h4>
                                    </div>
                                </div><br>
                                <div class="col-md-12">
                                    <div class="d-grid me-md-4">
                                        <p class="text-muted">Upload your payment evidence in image [.jpg,.png,.jpeg] format only.</p>
                                        <div class="preview-box d-block justify-content-center rounded shadow overflow-hidden bg-light p-1"></div>
                                    </div><br>
                                </div><!--end col--> 
                                <div class="form-group m-b-0">
                                    <input type="file" id="input-file" name="peurl" accept="image/*" onchange={handleChange()} hidden required="required" class="filestyle" data-buttonname="btn-primary">
                                </div> <br><br>
                                <button name="submit" class="w-100 btn btn-primary" type="submit">Place Order</button>
                            </form>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->

        <!-- Include jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <!-- Include Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.select2').select2({
                    placeholder: "Search by name/location/state",
                    allowClear: true
                });
            });
        </script>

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
        <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
        <!-- <link href="assets/css/icons.css" rel="stylesheet" type="text/css" /> -->
        <script type="text/javascript" src="plugins/jquery-quicksearch/jquery.quicksearch.js"></script>
        <script src="plugins/select2/js/select2.min.js" type="text/javascript"></script>
        <script src="plugins/bootstrap-filestyle/js/bootstrap-filestyle.min.js" type="text/javascript"></script>

    <!-- Footer Start -->
    <?php
        template_footer();
        }
    }
    ?>
    <!-- Footer End -->        
    </body>
</html>