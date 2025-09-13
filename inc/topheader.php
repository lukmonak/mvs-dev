<?php
    $memberinfo = getUserdetails($conn,$_SESSION['valid_user']);
?>

<div class="top-header">
    <div class="header-bar d-flex justify-content-between border-bottom">
        <div class="d-flex align-items-center">
            <a href="#" class="logo-icon me-3">
                <img src="assets/images/logo-dark.png" height="90" class="small" alt="">
                <span class="big">
                    <img src="assets/images/logo-dark.png" height="24" class="logo-light-mode" alt="">
                    <img src="assets/images/logo-light.png" height="24" class="logo-dark-mode" alt="">
                </span>
            </a>
            <a id="close-sidebar" class="btn btn-icon btn-soft-light" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
            </a>
            <div class="search-bar p-0 d-none d-md-block ms-2">
                <div id="search" class="menu-search mb-0">
                    <form role="search" method="get" id="searchform" class="searchform">
                        <div>
                            <input type="text" class="form-control border rounded" name="s" id="s" placeholder="Search Keywords...">
                            <input type="submit" id="searchsubmit" value="Search">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <ul class="list-unstyled mb-0">
            <li class="list-inline-item mb-0">
                <a href="javascript:void(0)" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                    <div class="btn btn-icon btn-soft-light"><i class="ti ti-settings"></i></div>
                </a>
            </li>
                <?php 
                    if(isset($memberinfo,$memberinfo[0],$memberinfo[0]['passporturl']) && is_file($memberinfo[0]['passporturl'])) {
                        $picurl = $memberinfo[0]['passporturl'];
                    }
                    else if(isset($memberinfo,$memberinfo[0],$memberinfo[0]['passporturl']) && is_file("assets/images/user/".$memberinfo[0]['passporturl'])) {
                        $picurl = "assets/images/user/".$memberinfo[0]['passporturl'];
                    }
                    else if(isset($memberinfo,$memberinfo[0],$memberinfo[0]['passporturl']) && is_file($memberinfo[0]['passporturl'])) {
                        $picurl = $memberinfo[0]['passporturl'];
                    }
                    else if(isset($memberinfo,$memberinfo[0],$memberinfo[0]['passporturl']) && is_file("assets/images/user/".$memberinfo[0]['passporturl'])) {
                        $picurl = "assets/images/user/".$memberinfo[0]['passporturl'];
                    }
                    else {
                        $picurl = "assets/images/userlogo-icon.png";	
                    }        
                    
                ?>
            <li class="list-inline-item mb-0 ms-1">
                <div class="dropdown dropdown-primary">
                    <button type="button" class="btn btn-soft-light dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="avatar avatar-ex-small rounded" alt=""></button>
                    <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3" style="min-width: 200px;">
                        <a class="dropdown-item d-flex align-items-center text-dark pb-3" href="profile.html">
                            <img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="avatar avatar-md-sm rounded-circle border shadow" alt="">
                            <div class="flex-1 ms-2">
                                <span class="d-block">Hi <?php if(isset($memberinfo[0]['firstname'])) echo ucfirst($memberinfo[0]['firstname']); ?>!</span>
                                <small class="text-muted"><?php if(isset($memberinfo[0]['title'])) echo ucfirst($memberinfo[0]['title']); ?></small>
                            </div>
                        </a>
                        <a class="dropdown-item text-dark" href="index.php"><span class="mb-0 d-inline-block me-1"><i class="ti ti-home"></i></span> Dashboard</a>
                        <a class="dropdown-item text-dark" href="profile.php"><span class="mb-0 d-inline-block me-1"><i class="ti ti-settings"></i></span> Profile</a>
                        <a class="dropdown-item text-dark" href="email.php"><span class="mb-0 d-inline-block me-1"><i class="ti ti-mail"></i></span> Email</a>
                        <div class="dropdown-divider border-top"></div>
                        <a class="dropdown-item text-dark" href="lock-screen.php"><span class="mb-0 d-inline-block me-1"><i class="ti ti-lock"></i></span> Lockscreen</a>
                        <a class="dropdown-item text-dark" href="../login.php?logout=1"><span class="mb-0 d-inline-block me-1"><i class="ti ti-logout"></i></span> Logout</a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>