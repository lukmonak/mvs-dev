<?php
    @session_start(); 
    if(is_file("methods/mainauth.php")) include_once("methods/mainauth.php");
    if(is_file("inc/template_header_footer.php")) include_once("inc/template_header_footer.php");
    template_header('Monkem Varieties Store:: Signup');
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
                        <div class="cover-user-img d-lg-flex align-items-center">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card border-0" style="z-index: 1">
                                        <div class="card-body p-0">
                                            <h4 class="card-title text-center">Signup</h4>
                                                <?php     login($conn); ?>
                                            <form class="login-form mt-4" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">First name <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="user" class="fea icon-sm icons"></i>
                                                                <input type="text" class="form-control ps-5" placeholder="First Name" name="firstname" required="">
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->

                                                    <div class="col-md-12">
                                                        <div class="mb-3"> 
                                                            <label class="form-label">Surname <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="user-check" class="fea icon-sm icons"></i>
                                                                <input type="text" class="form-control ps-5" placeholder="Last Name" name="surname" required="required">
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->

                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Your Email <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="mail" class="fea icon-sm icons"></i>
                                                                <input type="email" class="form-control ps-5" name="email" value="<?php if(isset($_POST['email'])) echo $_POST['email']; ?>" placeholder="Enter your email address" required>
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->

                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Password <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="key" class="fea icon-sm icons"></i>
                                                                <input type="password" class="form-control ps-5" name="password" value="<?php if(isset($_POST['password'])) echo md5($_POST['password']);?>" required>
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->
                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                                            <div class="form-icon position-relative">
                                                                <i data-feather="key" class="fea icon-sm icons"></i>
                                                                <input type="password" class="form-control ps-5" name="password2" value="<?php if(isset($_POST['password2'])) echo md5($_POST['password2']);?>" required>
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->

                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="terms" value="1" id="flexCheckDefault" required="required">
                                                                <label class="form-check-label" for="flexCheckDefault" >I Accept <a href="#" class="text-primary">Terms And Condition</a></label>
                                                            </div>
                                                        </div>
                                                    </div><!--end col-->

                                                    <div class="col-md-12">
                                                        <div class="d-grid">
                                                            <button class="btn btn-primary" name="submit" value="register" type="submit">Register</button>
                                                        </div>
                                                    </div><!--end col-->

                                                    <div class="mx-auto">
                                                        <p class="mb-0 mt-3"><small class="text-dark me-2">Already have an account ?</small> <a href="login.php" class="text-dark fw-bold">Sign in</a></p>
                                                    </div>
                                                </div><!--end row-->
                                            </form>  
                                        </div>
                                    </div>
                                </div>
                            </div><!--end row-->
                        </div> <!-- end about detail -->
                    </div> <!-- end col -->    

                    <div class="col-lg-8 offset-lg-4 padding-less img order-1" style="background-image:url('images/shop/bg1.jpg')" data-jarallax='{"speed": 0.5}'></div><!-- end col -->    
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