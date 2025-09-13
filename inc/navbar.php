        <header id="topnav" class="defaultscroll sticky">
            <div class="container">
                <!-- Logo container-->
                <a class="logo" href="index.php">
                    <img src="images/logo-dark.png" height="84" class="logo-light-mode" alt="">
                    <img src="images/logo-light.png" height="84" class="logo-dark-mode" alt="">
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

                <?php     if(is_file("inc/login_button.php")) include_once("inc/login_button.php"); ?>
                <!--end login button-->
        
                <div id="navigation">
                    <!-- Navigation Menu-->   
                    <ul class="navigation-menu">
                        <li><a href="index.php" class="sub-menu-item">Home</a></li>

                        <li><a href="shop-about.php" class="sub-menu-item"> About Us</a></li>

                        <li class="has-submenu parent-menu-item">
                            <a href="javascript:void(0)">Products</a><span class="menu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="shop-grids.php" class="sub-menu-item">All Product</a></li>
                                <li><a href="shop-fullwidth-grids.html" class="sub-menu-item">Men</a></li>
                                <li><a href="shop-fullwidth-lists.html" class="sub-menu-item">Women</a></li>
                                <li><a href="shop-lists.html" class="sub-menu-item">Electronics</a></li>
                                <li><a href="shop-product-detail.html" class="sub-menu-item">Shoes</a></li>
                                <li><a href="shop-cart.html" class="sub-menu-item">Kid’s Wear</a></li>
                                <li><a href="shop-checkouts.html" class="sub-menu-item">Sports and Fitness</a></li>
                                <li><a href="shop-myaccount.html" class="sub-menu-item">Gift Corners</a></li>
                            </ul>
                        </li>

                        <li class="has-submenu parent-menu-item">
                            <a href="javascript:void(0)">Account</a><span class="menu-arrow"></span>
                            <ul class="submenu">                                        
                                <li><a href="auth-login.html" class="sub-menu-item">Login</a></li>
                                <li><a href="auth-signup.html" class="sub-menu-item">Signup</a></li>
                                <li><a href="page-thankyou.php" class="sub-menu-item">Thank you</a></li>
                            </ul>
                        </li>
                    </ul><!--end navigation menu-->
                </div><!--end navigation-->
            </div><!--end container-->
        </header><!--end header-->