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
    if(is_file("methods/functions.php")) include_once("methods/functions.php");
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    template_header('Monkem Varieties Store:: Official Websiste');
    $productcategory = getProductCategory($conn);
    $viewproducts = getAllProduct($conn);
    $viewrecentproducts = getRecentProduct($conn);
?>


    <body>
        <!-- Loader -->
        <!-- <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div> -->
        <!-- Loader -->
        
        <!-- Navbar STart -->
        <?php navbar(); ?>
        <!-- Navbar End -->
        <?php if(is_file("inc/customer-topbar.php")) include_once("inc/customer-topbar.php"); ?>
        <!-- Hero Start -->

        <!-- Hero End -->

        <!-- Profile Start -->
        <section class="section mt-60">
            <div class="container mt-lg-3">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-12 d-lg-block d-none">
                    <?php if(is_file("inc/customer-sidebar.php")) include_once("inc/customer-sidebar.php"); ?>
                    </div><!--end col-->

                    <div class="col-lg-9 col-12">
                        <div class="rounded shadow p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="mb-0">Messages:</h5>
                                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#composemail" class="btn btn-primary"><i data-feather="plus" class="fea icon-sm"></i> Compose</a>
                            </div>

                            <!-- Modal Content Start -->
                            <div class="modal fade" id="composemail" tabindex="-1" aria-labelledby="composemail-title" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content rounded shadow border-0">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title" id="composemail-title">Branded T-Shirts</h5>
                                            <button type="button" class="btn btn-icon btn-close" data-bs-dismiss="modal" id="close-modal"><i class="uil uil-times fs-4 text-dark"></i></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <form>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="user" class="fea icon-sm icons"></i>
                                                                <input name="name" id="name" type="text" class="form-control ps-5" placeholder="First Name :">
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Subject</label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="book" class="fea icon-sm icons"></i>
                                                                <input name="subject" id="subject" class="form-control ps-5" placeholder="Your subject :">
                                                            </div>
                                                        </div>                                                                               
                                                    </div><!--end col-->
                                                    <div class="col-12">
                                                        <div id="editor"><p>Hello,<br><br> Great doctor if you need your family member to get effective immediate assistance, emergency treatment or a simple consultation. <br><br>Thank you</p></div>
                                                    </div>
                                                </div><!--end row-->
                                            </form>
                                        </div>
                                        <div class="border-top p-4">
                                            <button type="button" class="btn btn-primary">Send Now</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal Content End -->

                            <div class="d-flex border-bottom p-3">
                                <a href="javascript:void(0)">
                                    <div class="d-flex ms-2">
                                        <img src="images/client/01.jpg" class="avatar avatar-md-sm rounded-pill shadow" alt="">
                                        <div class="flex-1 ms-3">
                                            <h6 class="text-dark">Calvin Carlo</h6>
                                            <p class="text-muted mb-0">This is required when, for example, the final text is not yet available. Dummy</p>
                                        </div>
                                    </div>
                                </a>
                            </div> 

                            <div class="d-flex border-bottom bg-light p-3">
                                <a href="javascript:void(0)">
                                    <div class="d-flex ms-2">
                                        <img src="images/client/02.jpg" class="avatar avatar-md-sm rounded-pill shadow" alt="">
                                        <div class="flex-1 ms-3">
                                            <h6 class="text-dark">Miriam Walya</h6>
                                            <p class="text-muted mb-0">This is required when, for example, the final text is not yet available. Dummy</p>
                                        </div>
                                    </div>
                                </a>
                            </div> 

                        </div>
                    </div><!--end col-->
                    
                </div><!--end row-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- Profile Setting End -->

        <!-- Footer Start -->
        <?php
            template_footer();
        ?>
        <!-- Offcanvas Start -->
        <div class="offcanvas offcanvas-end bg-white shadow" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header p-4 border-bottom">
                <h5 id="offcanvasRightLabel" class="mb-0">
                    <img src="images/logo-dark.png" height="24" class="light-version" alt="">
                    <img src="images/logo-light.png" height="24" class="dark-version" alt="">
                </h5>
                <button type="button" class="btn-close d-flex align-items-center text-dark" data-bs-dismiss="offcanvas" aria-label="Close"><i class="uil uil-times fs-4"></i></button>
            </div>
            <div class="offcanvas-body p-4">
                <div class="row">
                    <div class="col-12">
                        <img src="images/contact.svg" class="img-fluid d-block mx-auto" style="max-width: 256px;" alt="">
                        <div class="card border-0 mt-5" style="z-index: 1">
                            <div class="card-body p-0">
                                <form method="post" name="myForm" onsubmit="return validateForm()">
                                    <p id="error-msg" class="mb-0"></p>
                                    <div id="simple-msg"></div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                                <div class="form-icon position-relative">
                                                    <i data-feather="user" class="fea icon-sm icons"></i>
                                                    <input name="name" id="name" type="text" class="form-control ps-5" placeholder="Name :">
                                                </div>
                                            </div>
                                        </div>
    
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Your Email <span class="text-danger">*</span></label>
                                                <div class="form-icon position-relative">
                                                    <i data-feather="mail" class="fea icon-sm icons"></i>
                                                    <input name="email" id="email" type="email" class="form-control ps-5" placeholder="Email :">
                                                </div>
                                            </div> 
                                        </div><!--end col-->
    
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Subject</label>
                                                <div class="form-icon position-relative">
                                                    <i data-feather="book" class="fea icon-sm icons"></i>
                                                    <input name="subject" id="subject" class="form-control ps-5" placeholder="subject :">
                                                </div>
                                            </div>
                                        </div><!--end col-->
    
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Comments <span class="text-danger">*</span></label>
                                                <div class="form-icon position-relative">
                                                    <i data-feather="message-circle" class="fea icon-sm icons clearfix"></i>
                                                    <textarea name="comments" id="comments" rows="4" class="form-control ps-5" placeholder="Message :"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button type="submit" id="submit" name="send" class="btn btn-primary">Send Message</button>
                                            </div>
                                        </div><!--end col-->
                                    </div><!--end row-->
                                </form>
                            </div>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div>

    <!-- Footer Start -->

    <!-- Footer End -->
    <?php 
            } 
        } 
    ?>
    </body>
</html>