<?php
    @session_start(); 
    if(is_file("methods/mainauth.php")) include_once("methods/mainauth.php");
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    template_header('Monkem Varieties Store:: Login');
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <meta name="Version" content="v4.0.0" />
        <!-- favicon -->
        <link rel="shortcut icon" href="customer/assets/images/favicon.ico">
        <!-- Bootstrap -->
        <link href="customer/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <!-- simplebar -->
        <link href="customer/assets/css/simplebar.css" rel="stylesheet" type="text/css" />
        <!-- Icons -->
        <link href="customer/assets/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
        <link href="customer/assets/css/tabler-icons.min.css" rel="stylesheet" type="text/css" />
        <!-- Css -->
        <link href="customer/assets/css/style.css" rel="stylesheet" type="text/css" id="theme-opt" />
    </head>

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

        <!-- Hero Start -->
        <section class="cover-user bg-white">
            <div class="container-fluid px-0">
                <div class="row g-0 position-relative">
                    <div class="col-lg-4 cover-my-30 order-2">
                        <div class="cover-user-img d-flex align-items-center">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card login-page border-0" style="z-index: 1">
                                        <div class="card-body p-0">
                                            <h4 class="card-title text-center">Login</h4>  
                                            <?php     login($conn); ?>
                                            <form class="login-form mt-4" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Your Email <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="user" class="fea icon-sm icons"></i>
                                                                <input type="email" class="form-control ps-5" placeholder="Email" name="email" value="<?php if(isset($_POST['email'])) echo $_POST['email']; ?>" required="required">
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->
        
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Password <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="key" class="fea icon-sm icons"></i>
                                                                <input type="password" name="password" class="form-control ps-5" required="required">
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->

                                                    <div class="col-lg-12 mb-0">
                                                        <div class="d-grid">
                                                            <button class="btn btn-primary" type="submit" name="submit" value="login">Sign in</button>
                                                        </div>
                                                    </div><!--end col-->

                                                    <div class="col-12 text-center">
                                                        <p class="mb-0 mt-3"><small class="text-dark me-2">Don't have an account ?</small> <a href="signup.php" class="text-dark fw-bold">Sign Up</a></p>
                                                    </div><!--end col-->
                                                    <div class="col-12 text-center">
                                                        <p class="mb-0 mt-3"><small class="text-dark me-2">Don't want to login now ?</small> <a href="index.php" class="text-dark fw-bold">Go to Home</a></p>
                                                    </div><!--end col-->
                                                </div><!--end row-->
                                            </form>
                                        </div>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div> <!-- end about detail -->
                    </div> <!-- end col -->    

                    <div class="col-lg-8 offset-lg-4 padding-less img order-1" style="background-image:url('images/shop/icon2.jpg')" data-jarallax='{"speed": 0.5}'></div><!-- end col -->    
                </div><!--end row-->
            </div><!--end container fluid-->
        </section><!--end section-->
        <!-- Hero End -->
        
        <!-- javascript -->
        <script src="customer/assets/js/bootstrap.bundle.min.js"></script>
        <!-- simplebar -->
        <script src="customer/assets/js/simplebar.min.js"></script>
        <!-- Icons -->
        <script src="customer/assets/js/feather.min.js"></script>
        <!-- Main Js -->
        <script src="customer/assets/js/plugins.init.js"></script>
        <script src="customer/assets/js/app.js"></script>
        
    </body>

</html>