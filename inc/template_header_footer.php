<?php
    function template_header($title) {
        echo <<<EOT
            <!DOCTYPE html>
                <html lang="en">
                
                    <head>
                        <meta charset="utf-8" />
                        <title>$title</title>
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <meta name="description" content="Home of Kitchen and Household Items" />
                        <meta name="keywords" content="Kitchen, household, kiddies, Shoes, Bags , Souvirne" />
                        <meta name="author" content="ML-SHAFF Technologies" />
                        <meta name="email" content="support@mlshafftechnologies.com" />
                        <meta name="website" content="https://ml-shafftechnologies.com" />
                        <meta name="Version" content="v4.0.0" />
                        <!-- favicon -->
                        <link rel="shortcut icon" href="images/favicon.ico">
                        <!-- Bootstrap -->
                        <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
                        <!-- Slider -->               
                        <link rel="stylesheet" href="css/tiny-slider.css"/>
                        <!-- Icons -->
                        <link href="css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
                        <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
                        <!-- Main Css -->
                        <link href="css/style.css" rel="stylesheet" type="text/css" id="theme-opt" />
                        <link href="css/colors/default.css" rel="stylesheet" id="color-opt">
                        <link href="css/animate.css" rel="stylesheet" />
                        <link href="css/animations-delay.css" rel="stylesheet" /> 
                        <link href="css/aos.css" rel="stylesheet" type="text/css" />

                        <link href="plugins\select2\css\select2.css" rel="stylesheet" />
                        <link href="plugins\select2\css\select2.min.css" rel="stylesheet" />
                        <!-- DataTables -->
                        <link href="plugins/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
                        <link href="plugins/datatables/buttons.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="plugins/datatables/fixedHeader.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="plugins/datatables/responsive.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="plugins/datatables/scroller.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="plugins/datatables/dataTables.colVis.css" rel="stylesheet" type="text/css"/>
                        <link href="plugins/datatables/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="plugins/datatables/fixedColumns.dataTables.min.css" rel="stylesheet" type="text/css"/>
                
                        <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
                        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
                        <!--[if lt IE 9]>
                        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
                        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
                        <![endif]-->
                
                        <script src="assets/js/modernizr.min.js"></script>
                    </head>
        EOT;
    }
    function template_footer(){
        $date = date('Y');
        echo <<<EOT
            <div class="position-relative">
                <div class="shape overflow-hidden text-footer">
                    <svg viewBox="0 0 2880 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M720 125L2160 0H2880V250H0V125H720Z" fill="currentColor"></path>
                    </svg>
                </div>
            </div>
            <footer class="footer bg-purple" style="background-image: url('images/svg-map.svg'); background-repeat: no-repeat; background-position: center;">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-12 py-lg-5">
                            <div class="footer-py-60 text-center">
                                <a href="#" class="logo-footer">
                                    <img src="images/logo-dark.png" height="36" alt="">
                                </a>
                                <p class="mt-4 para-desc mx-auto">Start shopping on Monkem Varieties Store official website that can provide everything you need for your kitchen.</p>
                                <ul class="list-unstyled social-icon foot-social-icon mb-0 mt-4">
                                    <li class="list-inline-item mb-0"><a href="https://monkemvarietiesstore.com" target="_blank" class="rounded"><i class="mdi mdi-web align-middle" title="Buy Now"></i></a></li>
                                    <li class="list-inline-item"><a href="https://www.facebook.com/monkemvarieties" target="_blank" class="rounded"><i data-feather="facebook" class="fea icon-sm fea-social"></i></a></li>
                                    <li class="list-inline-item"><a href="https://www.instagram.com/monkemstore" target="_blank"  class="rounded"><i data-feather="instagram" class="fea icon-sm fea-social"></i></a></li>
                                    <li class="list-inline-item mb-0"><a href="https://twitter.com/monkemvarietiesstore" target="_blank" class="rounded"><i data-feather="twitter" class="fea icon-sm fea-social"></i></a></li>
                                    <li class="list-inline-item"><a href="https://tiktok.com/@monkem_varieties" target="_blank"  class="rounded"><i data-feather="tiktok" class="fea icon-sm fea-social"></i></a></li>
                                    <li class="list-inline-item"><a href="https://tinyurl.com/479en3tc" target="_blank"  class="rounded"><span class="mdi mdi-whatsapp"></span></a></li> 
                                    <li class="list-inline-item mb-0"><a href="mailto:support@monkemvarietiesstore.in" class="rounded"><i class="ti ti-mail align-middle" title="email"></i></a></li>
                                </ul><!--end icon-->
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end container-->

                <div class="footer-py-30 footer-bar bg-footer">
                    <div class="container text-center">
                        <div class="row justify-content-center">
                            <div class="col-12">
                                <div class="text-center">
                                    <p class="mb-0">© <script>document.write(new Date().getFullYear())</script> All Right Reserved. Monkem Varieties Store. Developed by <a href="https://laamtech.com/" target="_blank" class="text-reset">ML-SHAFF Technologies</a>.</p>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </div><!--end container-->
                </div>
            </footer><!--end footer-->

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
            </div>
            <div class="bottom">
                <a href="javascript: void(0);" class="settings bg-white title-bg-dark shadow d-block"><i class="mdi mdi-cog ms-1 mdi-24px position-absolute mdi-spin text-primary"></i></a>
            </div>
        </div>
        <!-- end Style switcher -->

        <!-- javascript -->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- SLIDER -->
        <script src="js/tiny-slider.js "></script>
        <!-- tobii js -->
        <script src="js/tobii.min.js "></script>
        <!-- Parallax -->
        <script src="js/parallax.js "></script>
        <!-- Icons -->
        <script src="js/feather.min.js"></script>
        <!-- Main Js -->
        <script src="js/plugins.init.js"></script><!--Note: All init js like tiny slider, counter, countdown, maintenance, lightbox, gallery, swiper slider, aos animation etc.-->
        <!-- Animation -->
        <script src="js/aos.js "></script>
        <!-- Main Js -->
        <script src="js/plugins.init.js"></script><!--Note: All init js like tiny slider, counter, countdown, maintenance, lightbox, gallery, swiper slider, aos animation etc.-->
        <script src="js/app.js"></script><!--Note: All important javascript like page loader, menu, sticky menu, menu-toggler, one page menu etc. -->
        <script>
            var resizefunc = [];
        </script>

        <script src="plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="plugins/datatables/dataTables.bootstrap.js"></script>

        <script src="plugins/datatables/dataTables.buttons.min.js"></script>
        <script src="plugins/datatables/buttons.bootstrap.min.js"></script>
        <script src="plugins/datatables/jszip.min.js"></script>
        <script src="plugins/datatables/pdfmake.min.js"></script>
        <script src="plugins/datatables/vfs_fonts.js"></script>
        <script src="plugins/datatables/buttons.html5.min.js"></script>
        <script src="plugins/datatables/buttons.print.min.js"></script>
        <script src="plugins/datatables/dataTables.fixedHeader.min.js"></script>
        <script src="plugins/datatables/dataTables.keyTable.min.js"></script>
        <script src="plugins/datatables/dataTables.responsive.min.js"></script>
        <script src="plugins/datatables/responsive.bootstrap.min.js"></script>
        <script src="plugins/datatables/dataTables.scroller.min.js"></script>
        <script src="plugins/datatables/dataTables.colVis.js"></script>
        <script src="plugins/datatables/dataTables.fixedColumns.min.js"></script>

        <!-- init -->
        <script src="assets/pages/jquery.datatables.init.js"></script>

        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>
            <script type="text/javascript">
            $(document).ready(function () {
                $('#datatable').dataTable();
                $('#datatable-keytable').DataTable({keys: true});
                $('#datatable-responsive').DataTable();
                $('#datatable-colvid').DataTable({
                    "dom": 'C<"clear">lfrtip',
                    "colVis": {
                        "buttonText": "Change columns"
                    }
                });
                $('#datatable-scroller').DataTable({
                    ajax: "plugins/datatables/json/scroller-demo.json",
                    deferRender: true,
                    scrollY: 380,
                    scrollCollapse: true,
                    scroller: true
                });
                var table = $('#datatable-fixed-header').DataTable({fixedHeader: true});
                var table = $('#datatable-fixed-col').DataTable({
                    scrollY: "300px",
                    scrollX: true,
                    scrollCollapse: true,
                    paging: false,
                    fixedColumns: {
                        leftColumns: 1,
                        rightColumns: 1
                    }
                });
            });
            TableManageButtons.init();

        </script>
        EOT;
    }
 
    function navbar() {
        echo <<<EOT
            <header id="topnav" class="defaultscroll sticky">
                <div class="container">
                    <!-- Logo container-->
                    <a class="logo" href="index.php">
                        <img src="images/logo-dark.png" height="84" class="logo-light-mode" alt="">
                        <img src="images/logo-dark.png" height="84" class="logo-dark-mode" alt="">
                    </a>
                    <!-- End Logo container-->

                    <div class="menu-extras">
                        <div class="menu-item">
                            <!-- Mobile menu toggle-->
                            <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                                <div class="lines">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </a>
                            <!-- End mobile menu toggle-->
                        </div>
                    </div>

                    <ul class="buy-button list-inline mb-0">
                        <li class="list-inline-item mb-0 pe-1">
                            <a href="javascript:void(0)" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">
                                <i class="uil uil-search h5 text-dark align-middle"></i>
                            </a>
                        </li>
                        <li class="list-inline-item mb-0">
                            <!--- <div class="dropdown">
                                <button type="button" class="btn btn-icon btn-pills btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i data-feather="shopping-cart" class="icons"></i></button>
                                <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow rounded border-0 mt-3 p-4" style="width: 300px;">
                                    <div class="pb-4">
                                        <a href="javascript:void(0)" class="d-flex align-items-center">
                                            <img src="images/shop/product/s-1.jpg" class="shadow rounded" style="max-height: 64px;" alt="">
                                            <div class="flex-1 text-start ms-3">
                                                <h6 class="text-dark mb-0">T-shirt (M)</h6>
                                                <p class="text-muted mb-0">$320 X 2</p>
                                            </div>
                                            <h6 class="text-dark mb-0">$640</h6>
                                        </a>
                    
                                        <a href="javascript:void(0)" class="d-flex align-items-center mt-4">
                                            <img src="images/shop/product/s-2.jpg" class="shadow rounded" style="max-height: 64px;" alt="">
                                            <div class="flex-1 text-start ms-3">
                                                <h6 class="text-dark mb-0">Bag</h6>
                                                <p class="text-muted mb-0">$50 X 5</p>
                                            </div>
                                            <h6 class="text-dark mb-0">$250</h6>
                                        </a>
                    
                                        <a href="javascript:void(0)" class="d-flex align-items-center mt-4">
                                            <img src="images/shop/product/s-3.jpg" class="shadow rounded" style="max-height: 64px;" alt="">
                                            <div class="flex-1 text-start ms-3">
                                                <h6 class="text-dark mb-0">Watch (Men)</h6>
                                                <p class="text-muted mb-0">$800 X 1</p>
                                            </div>
                                            <h6 class="text-dark mb-0">$800</h6>
                                        </a>
                                    </div>
                    
                                    <div class="d-flex align-items-center justify-content-between pt-4 border-top">
                                        <h6 class="text-dark mb-0">Total($):</h6>
                                        <h6 class="text-dark mb-0">$1690</h6>
                                    </div>
                    
                                    <div class="mt-3 text-center">
                                        <a href="shopcart.php" class="btn btn-primary me-2">View Cart</a>
                                        <a href="checkout.php" class="btn btn-primary">Checkout</a>
                                    </div>
                                    <p class="text-muted text-start mt-1 mb-0">*T&C Apply</p>
                                </div>
                            </div> -->
                        </li>
                        <li class="list-inline-item mb-0">
                            <div class="dropdown dropdown-primary">
                                <button type="button" class="btn btn-icon btn-pills btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i data-feather="user" class="icons"></i></button>
                                <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow rounded border-0 mt-3 py-3" style="width: 200px;">
                                    <a class="dropdown-item text-dark" href="profile.php"><i class="uil uil-user align-middle me-1"></i> Account</a>
                                    <div class="dropdown-divider my-3 border-top"></div>
                                    <a class="dropdown-item text-dark" href="login.php?logout=1"><i class="uil uil-sign-out-alt align-middle me-1"></i> Logout</a>
                                </div>
                            </div>
                        </li>
                    </ul><!--end login button-->     
                           
                    <div id="navigation">
                        <!-- Navigation Menu-->   
                        <ul class="navigation-menu">
                            <li><a href="index.php" class="sub-menu-item">Home</a></li>

                            <li><a href="shop-about.php" class="sub-menu-item"> About Us</a></li>

                            <li class="has-submenu parent-menu-item">
                                <a href="javascript:void(0)">Products</a><span class="menu-arrow"></span>
                                <ul class="submenu">
                                    <li><a href="shop-grids.php" class="sub-menu-item">All Product</a></li>
                                </ul>
                            </li>

                            <li class="has-submenu parent-menu-item">
                                <a href="javascript:void(0)">Account</a><span class="menu-arrow"></span>
                                <ul class="submenu">                                        
                                    <li><a href="login.php" class="sub-menu-item">Login</a></li>
                                    <li><a href="signup.php" class="sub-menu-item">Signup</a></li>
                                </ul>
                            </li>
                        </ul><!--end navigation menu-->
                    </div><!--end navigation-->
                </div><!--end container-->
            </header><!--end header-->
        EOT;
    }


function admin_header($title) {
    echo <<<EOT
        <!DOCTYPE html>
        <html lang="en">
            <head>
                <meta charset="utf-8" />
                <title>$title</title>
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <meta name="description" content="Home of Kitchen and Household Items" />
                <meta name="keywords" content="Kitchen, household, kiddies, Shoes, Bags , Souvirne" />
                <meta name="author" content="LAAM Technology Systems" />
                <meta name="email" content="support@laamtech.com.in" />
                <meta name="website" content="https://laamtech.com.in" />
                <meta name="Version" content="v4.0.0" />
                <!-- favicon -->
                <link rel="shortcut icon" href="assets/images/favicon.png">
                <!-- Bootstrap -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
                <!-- simplebar -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/simplebar.css" rel="stylesheet" type="text/css" />
                <!-- Tiny slider -->
                <link href="assets/css/tiny-slider.css" rel="stylesheet" type="text/css" />
                <!-- Icons -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/tabler-icons.min.css" rel="stylesheet" type="text/css" />
                <link href="https://unicons.iconscout.com/release/v3.0.6/css/line.css"  rel="stylesheet">
                <!-- Css -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/style.css" rel="stylesheet" type="text/css" id="theme-opt" />

                <!-- App favicon -->
                <link rel="shortcut icon" href="tableasset/assets/images/favicon.ico">
                <!-- App title -->        
                <!-- DataTables -->
                <link href="plugins/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
                <link href="plugins/datatables/buttons.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="plugins/datatables/fixedHeader.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="plugins/datatables/responsive.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="plugins/datatables/scroller.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="plugins/datatables/dataTables.colVis.css" rel="stylesheet" type="text/css"/>
                <link href="plugins/datatables/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="plugins/datatables/fixedColumns.dataTables.min.css" rel="stylesheet" type="text/css"/>
        
        
                <!-- App css -->
                <link href="tableasset/assets/css/core.css" rel="stylesheet" type="text/css" />
                <link href="tableasset/assets/css/components.css" rel="stylesheet" type="text/css" />
                <link href="tableasset/assets/css/icons.css" rel="stylesheet" type="text/css" />
                <link href="tableasset/assets/css/pages.css" rel="stylesheet" type="text/css" />
                <link href="tableasset/assets/css/menu.css" rel="stylesheet" type="text/css" />
                <link href="tableasset/assets/css/responsive.css" rel="stylesheet" type="text/css" />
                <link rel="stylesheet" href="plugins/switchery/switchery.min.css">
        
                <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
                <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
                <!--[if lt IE 9]>
                <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
                <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
                <![endif]-->
        
                <script src="tableasset/assets/js/modernizr.min.js"></script>

            </head> 
    EOT;
}

function rep_header($title) {
    echo <<<EOT
        <!DOCTYPE html>
        <html lang="en">
            <head>
                <meta charset="utf-8" />
                <title>$title</title>
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <meta name="description" content="Home of Kitchen and Household Items" />
                <meta name="keywords" content="Kitchen, household, kiddies, Shoes, Bags , Souvirne" />
                <meta name="author" content="LAAM Technology Systems" />
                <meta name="email" content="support@laamtech.com.in" />
                <meta name="website" content="https://laamtech.com.in" />
                <meta name="Version" content="v4.0.0" />
                <!-- favicon -->
                <link rel="shortcut icon" href="../f7488fdc6a083e520457fea7a5d9ff11/assets/images/favicon.png">
                <!-- Bootstrap -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
                <!-- simplebar -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/simplebar.css" rel="stylesheet" type="text/css" />
                <!-- Tiny slider -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/tiny-slider.css" rel="stylesheet" type="text/css" />
                <!-- Icons -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/tabler-icons.min.css" rel="stylesheet" type="text/css" />
                <link href="https://unicons.iconscout.com/release/v3.0.6/css/line.css"  rel="stylesheet">
                <!-- Css -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/assets/css/style.css" rel="stylesheet" type="text/css" id="theme-opt" />

                <!-- App favicon -->
                <link rel="shortcut icon" href="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/images/favicon.ico">
                <!-- App title -->        
                <!-- DataTables -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/buttons.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/fixedHeader.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/responsive.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/scroller.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.colVis.css" rel="stylesheet" type="text/css"/>
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/fixedColumns.dataTables.min.css" rel="stylesheet" type="text/css"/>
        
        
                <!-- App css -->
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/css/core.css" rel="stylesheet" type="text/css" />
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/css/components.css" rel="stylesheet" type="text/css" />
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/css/icons.css" rel="stylesheet" type="text/css" />
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/css/pages.css" rel="stylesheet" type="text/css" />
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/css/menu.css" rel="stylesheet" type="text/css" />
                <link href="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/css/responsive.css" rel="stylesheet" type="text/css" />
                <link rel="stylesheet" href="../f7488fdc6a083e520457fea7a5d9ff11/plugins/switchery/switchery.min.css">
        
                <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
                <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
                <!--[if lt IE 9]>
                <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
                <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
                <![endif]-->
        
                <script src="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/js/modernizr.min.js"></script>

            </head> 
    EOT;
}

function rep_footer() {
    echo <<<EOT
            <!-- Footer Start -->
            <footer class="bg-purple shadow py-3">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-sm-start text-center">
                                <p class="mb-0">© <script>document.write(new Date().getFullYear())</script> All Right Reserved. Monkem Varieties Store. Developed by <a href="https://ml-shaff.com/" target="_blank" class="text-reset">ML-SHAFF Technologies</a></p>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end container-->
            </footer><!--end footer-->
            <!-- End -->
        </main>
        <!--End page-content" -->
        </div>
        <!-- page-wrapper -->

        <!-- Offcanvas Start -->
        <div class="offcanvas offcanvas-end bg-white shadow" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header border-bottom">
                <h5 id="offcanvasRightLabel" class="mb-0">
                    <img src="../f7488fdc6a083e520457fea7a5d9ff11/assets/images/logo-dark.png" height="60" class="light-version" alt="">
                    <img src="../f7488fdc6a083e520457fea7a5d9ff11/assets/images/logo-light.png" height="60" class="dark-version" alt="">
                </h5>
                <button type="button" class="btn-close d-flex align-items-center text-dark" data-bs-dismiss="offcanvas" aria-label="Close"><i class="mdi mdi-close fs-4"></i></button>
            </div>

            <div class="offcanvas-footer p-3 border-top text-center">
            <h2>Our Visibilities</h2>
                <ul class="list-unstyled social-icon mb-0">
                    <li class="list-inline-item mb-0"><a href="https://monkemvarietiesstore.com" target="_blank" class="rounded"><i class="mdi mdi-web align-middle" title="Buy Now"></i></a></li>
                    <li class="list-inline-item"><a href="https://www.facebook.com/monkemvarieties" target="_blank" class="rounded"><i data-feather="facebook" class="fea icon-sm fea-social"></i></a></li>
                    <li class="list-inline-item"><a href="https://www.instagram.com/monkemstore" target="_blank"  class="rounded"><i data-feather="instagram" class="fea icon-sm fea-social"></i></a></li>
                    <li class="list-inline-item mb-0"><a href="https://twitter.com/monkemvarietiesstore" target="_blank" class="rounded"><i data-feather="twitter" class="fea icon-sm fea-social"></i></a></li>
                    <li class="list-inline-item"><a href="https://tiktok.com/@monkem_varieties" target="_blank"  class="rounded"><i data-feather="tiktok" class="fea icon-sm fea-social"></i></a></li>
                    <li class="list-inline-item"><a href="https://tinyurl.com/479en3tc" target="_blank"  class="rounded"><span class="mdi mdi-whatsapp"></span></a></li> 
                    <li class="list-inline-item mb-0"><a href="mailto:support@monkemvarietiesstore.in" class="rounded"><i class="ti ti-mail align-middle" title="email"></i></a></li>
                </ul><!--end icon-->
            </div>
        </div>
        <!-- Offcanvas End -->

        <!-- javascript -->
        <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/bootstrap.bundle.min.js"></script>
        <!-- simplebar -->
        <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/simplebar.min.js"></script>
        <!-- Tiny Slider -->
        <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/tiny-slider.js"></script>
        <!-- Icons -->
        <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/feather.min.js"></script>
        <!-- Chart -->
        <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/apexcharts.min.js"></script>
        <!-- Main Js -->
        <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/plugins.init.js"></script>
        <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/app.js"></script>
        <script>
        var resizefunc = [];
    </script>

    <!-- jQuery  -->
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/js/jquery.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/bootstrap.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/detect.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/fastclick.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/jquery.blockUI.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/waves.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/jquery.slimscroll.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/assets/js/jquery.scrollTo.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/switchery/switchery.min.js"></script>

    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.bootstrap.js"></script>

    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.buttons.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/buttons.bootstrap.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/jszip.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/pdfmake.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/vfs_fonts.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/buttons.html5.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/buttons.print.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.fixedHeader.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.keyTable.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.responsive.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/responsive.bootstrap.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.scroller.min.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.colVis.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/plugins/datatables/dataTables.fixedColumns.min.js"></script>

    <!-- init -->
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/pages/jquery.datatables.init.js"></script>

    <!-- App js -->
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/js/jquery.core.js"></script>
    <script src="../f7488fdc6a083e520457fea7a5d9ff11/tableasset/assets/js/jquery.app.js"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#datatable').dataTable();
            $('#datatable-keytable').DataTable({keys: true});
            $('#datatable-responsive').DataTable();
            $('#datatable-colvid').DataTable({
                "dom": 'C<"clear">lfrtip',
                "colVis": {
                    "buttonText": "Change columns"
                }
            });
            $('#datatable-scroller').DataTable({
                ajax: "plugins/datatables/json/scroller-demo.json",
                deferRender: true,
                scrollY: 380,
                scrollCollapse: true,
                scroller: true
            });
            var table = $('#datatable-fixed-header').DataTable({fixedHeader: true});
            var table = $('#datatable-fixed-col').DataTable({
                scrollY: "300px",
                scrollX: true,
                scrollCollapse: true,
                paging: false,
                fixedColumns: {
                    leftColumns: 1,
                    rightColumns: 1
                }
            });
        });
        TableManageButtons.init();

    </script>
    EOT;
    }


    function admin_footer() {
        echo <<<EOT
                <!-- Footer Start -->
                <footer class="bg-purple shadow py-3">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-sm-start text-center">
                                    <p class="mb-0">© <script>document.write(new Date().getFullYear())</script> All Right Reserved. Monkem Varieties Store. Developed by <a href="https://ml-shaff.com/" target="_blank" class="text-reset">ML-SHAFF Technologies</a></p>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </div><!--end container-->
                </footer><!--end footer-->
                <!-- End -->
            </main>
            <!--End page-content" -->
            </div>
            <!-- page-wrapper -->
    
            <!-- Offcanvas Start -->
            <div class="offcanvas offcanvas-end bg-white shadow" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header border-bottom">
                    <h5 id="offcanvasRightLabel" class="mb-0">
                        <img src="assets/images/logo-dark.png" height="60" class="light-version" alt="">
                        <img src="assets/images/logo-light.png" height="60" class="dark-version" alt="">
                    </h5>
                    <button type="button" class="btn-close d-flex align-items-center text-dark" data-bs-dismiss="offcanvas" aria-label="Close"><i class="mdi mdi-close fs-4"></i></button>
                </div>
    
                <div class="offcanvas-footer p-3 border-top text-center">
                <h2>Our Visibilities</h2>
                    <ul class="list-unstyled social-icon mb-0">
                        <li class="list-inline-item mb-0"><a href="https://monkemvarietiesstore.com" target="_blank" class="rounded"><i class="mdi mdi-web align-middle" title="Buy Now"></i></a></li>
                        <li class="list-inline-item"><a href="https://www.facebook.com/monkemvarieties" target="_blank" class="rounded"><i data-feather="facebook" class="fea icon-sm fea-social"></i></a></li>
                        <li class="list-inline-item"><a href="https://www.instagram.com/monkemstore" target="_blank"  class="rounded"><i data-feather="instagram" class="fea icon-sm fea-social"></i></a></li>
                        <li class="list-inline-item mb-0"><a href="https://twitter.com/monkemvarietiesstore" target="_blank" class="rounded"><i data-feather="twitter" class="fea icon-sm fea-social"></i></a></li>
                        <li class="list-inline-item"><a href="https://tiktok.com/@monkem_varieties" target="_blank"  class="rounded"><i data-feather="tiktok" class="fea icon-sm fea-social"></i></a></li>
                        <li class="list-inline-item"><a href="https://tinyurl.com/479en3tc" target="_blank"  class="rounded"><span class="mdi mdi-whatsapp"></span></a></li> 
                        <li class="list-inline-item mb-0"><a href="mailto:support@monkemvarietiesstore.in" class="rounded"><i class="ti ti-mail align-middle" title="email"></i></a></li>
                    </ul><!--end icon-->
                </div>
            </div>
            <!-- Offcanvas End -->
    
            <!-- javascript -->
            <script src="assets/js/bootstrap.bundle.min.js"></script>
            <!-- simplebar -->
            <script src="assets/js/simplebar.min.js"></script>
            <!-- Tiny Slider -->
            <script src="assets/js/tiny-slider.js"></script>
            <!-- Icons -->
            <script src="assets/js/feather.min.js"></script>
            <!-- Chart -->
            <script src="assets/js/apexcharts.min.js"></script>
            <!-- Main Js -->
            <script src="assets/js/plugins.init.js"></script>
            <script src="assets/js/app.js"></script>
            <script>
            var resizefunc = [];
        </script>
    
        <!-- jQuery  -->
        <script src="tableasset/assets/js/jquery.min.js"></script>
        <script src="tableasset/assets/js/bootstrap.min.js"></script>
        <script src="tableasset/assets/js/detect.js"></script>
        <script src="tableasset/assets/js/fastclick.js"></script>
        <script src="tableasset/assets/js/jquery.blockUI.js"></script>
        <script src="tableasset/assets/js/waves.js"></script>
        <script src="tableasset/assets/js/jquery.slimscroll.js"></script>
        <script src="tableasset/assets/js/jquery.scrollTo.min.js"></script>
        <script src="plugins/switchery/switchery.min.js"></script>
    
        <script src="plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="plugins/datatables/dataTables.bootstrap.js"></script>
    
        <script src="plugins/datatables/dataTables.buttons.min.js"></script>
        <script src="plugins/datatables/buttons.bootstrap.min.js"></script>
        <script src="plugins/datatables/jszip.min.js"></script>
        <script src="plugins/datatables/pdfmake.min.js"></script>
        <script src="plugins/datatables/vfs_fonts.js"></script>
        <script src="plugins/datatables/buttons.html5.min.js"></script>
        <script src="plugins/datatables/buttons.print.min.js"></script>
        <script src="plugins/datatables/dataTables.fixedHeader.min.js"></script>
        <script src="plugins/datatables/dataTables.keyTable.min.js"></script>
        <script src="plugins/datatables/dataTables.responsive.min.js"></script>
        <script src="plugins/datatables/responsive.bootstrap.min.js"></script>
        <script src="plugins/datatables/dataTables.scroller.min.js"></script>
        <script src="plugins/datatables/dataTables.colVis.js"></script>
        <script src="plugins/datatables/dataTables.fixedColumns.min.js"></script>
    
        <!-- init -->
        <script src="tableasset/assets/pages/jquery.datatables.init.js"></script>
    
        <!-- App js -->
        <script src="tableasset/assets/js/jquery.core.js"></script>
        <script src="tableasset/assets/js/jquery.app.js"></script>
    
        <script type="text/javascript">
            $(document).ready(function () {
                $('#datatable').dataTable();
                $('#datatable-keytable').DataTable({keys: true});
                $('#datatable-responsive').DataTable();
                $('#datatable-colvid').DataTable({
                    "dom": 'C<"clear">lfrtip',
                    "colVis": {
                        "buttonText": "Change columns"
                    }
                });
                $('#datatable-scroller').DataTable({
                    ajax: "plugins/datatables/json/scroller-demo.json",
                    deferRender: true,
                    scrollY: 380,
                    scrollCollapse: true,
                    scroller: true
                });
                var table = $('#datatable-fixed-header').DataTable({fixedHeader: true});
                var table = $('#datatable-fixed-col').DataTable({
                    scrollY: "300px",
                    scrollX: true,
                    scrollCollapse: true,
                    paging: false,
                    fixedColumns: {
                        leftColumns: 1,
                        rightColumns: 1
                    }
                });
            });
            TableManageButtons.init();
    
        </script>
        EOT;
        }
?>