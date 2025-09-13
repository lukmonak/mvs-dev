<?php $orderno = numberoforderplaced($conn); ?>
<div class="sidebar sticky-bar p-4 rounded shadow">
    <div class="widget">
        <h5 class="widget-title">Orders :</h5>
        <div class="row mt-4">
            <div class="col-6 text-center">
                <i data-feather="shopping-cart" class="fea icon-ex-md text-primary mb-1"></i>
                <h5 class="mb-0"><?php if(isset($orderno)) echo $orderno;?></h5>
                <p class="text-muted mb-0">Orders Placed</p>
            </div><!--end col-->

            <div class="col-6 text-center">
                <i data-feather="shopping-cart" class="fea icon-ex-md text-primary mb-1"></i>
                <h5 class="mb-0">0</h5>
                <p class="text-muted mb-0">Received</p>
            </div><!--end col-->
        </div><!--end row-->
    </div>
    
    <div class="widget mt-4">
        <ul class="list-unstyled sidebar-nav mb-0" id="navmenu-nav">
            <li class="navbar-item account-menu px-0">
                <a href="profile.php" class="navbar-link d-flex rounded shadow align-items-center py-2 px-4">
                    <span class="h4 mb-0"><i class="mdi mdi-account-circle"></i></span>
                    <h6 class="mb-0 ms-2">Profile</h6>
                </a>
            </li>
            
            <li class="navbar-item account-menu px-0 mt-2">
                <a href="invoices.php" class="navbar-link d-flex rounded shadow align-items-center py-2 px-4">
                    <span class="h4 mb-0"><i class="uil uil-transaction"></i></span>
                    <h6 class="mb-0 ms-2">Invoices</h6>
                </a>
            </li>
            
            <li class="navbar-item account-menu px-0 mt-2">
                <a href="order.php" class="navbar-link d-flex rounded shadow align-items-center py-2 px-4">
                    <span class="h4 mb-0"><i data-feather="shopping-cart" class="fea icon-ex-md text-primary mb-1"></i></span>
                    <h6 class="mb-0 ms-2">Order History</h6>
                </a>
            </li>

            <li class="navbar-item account-menu px-0 mt-2">
                <a href="payments.php" class="navbar-link d-flex rounded shadow align-items-center py-2 px-4">
                    <span class="h4 mb-0"><i class="mdi mdi-currency-ngn"></i></span>
                    <h6 class="mb-0 ms-2">Payments</h6>
                </a>
            </li>
            
            <li class="navbar-item account-menu px-0 mt-2">
                <a href="#" class="navbar-link d-flex rounded shadow align-items-center py-2 px-4">
                    <span class="h4 mb-0"><i class="uil uil-envelope-star"></i></span>
                    <h6 class="mb-0 ms-2">Messages</h6>
                </a>
            </li>
                                                
            <li class="navbar-item account-menu px-0 mt-2">
                <a href="#" class="navbar-link d-flex rounded shadow align-items-center py-2 px-4">
                    <span class="h4 mb-0"><i class="mdi mdi-account-settings-variant"></i></span>
                    <h6 class="mb-0 ms-2">Settings</h6>
                </a>
            </li>
            
            <li class="navbar-item account-menu px-0 mt-2">
                <a href="login.php?logout=1" class="navbar-link d-flex rounded shadow align-items-center py-2 px-4">
                    <span class="h4 mb-0"><i class="mdi mdi-logout"></i></span>
                    <h6 class="mb-0 ms-2">Logout</h6>
                </a>
            </li>
        </ul>
    </div>

</div>