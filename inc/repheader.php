<?php
    $memberinfo = getUserdetails($conn,$_SESSION['valid_user']);
?>

<div class="top-header">
    <div class="header-bar d-flex justify-content-between border-bottom">
        <div class="d-flex align-items-center">
            <a href="#" class="logo-icon me-3">
                <img src="../f7488fdc6a083e520457fea7a5d9ff11/assets/images/logo-dark.png" height="90" class="small" alt="">
                <span class="big">
                    <img src="../f7488fdc6a083e520457fea7a5d9ff11/assets/images/logo-dark.png" height="24" class="logo-light-mode" alt="">
                    <img src="../f7488fdc6a083e520457fea7a5d9ff11/assets/images/logo-light.png" height="24" class="logo-dark-mode" alt="">
                </span>
            </a>
            <a id="close-sidebar" class="btn btn-icon btn-soft-light" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
            </a>
        </div>

        <ul class="list-unstyled mb-0">
            <li class="list-inline-item mb-0">
                <a href="javascript:void(0)" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                    <div class="btn btn-icon btn-soft-light"><i class="mdi mdi-cellphone-link"></i></div>
                </a>
            </li>
                <?php 
                    if(isset($memberinfo,$memberinfo[0],$memberinfo[0]['passporturl']) && is_file($memberinfo[0]['passporturl'])) {
                        $picurl = $memberinfo[0]['passporturl'];
                    }
                    else if(isset($memberinfo,$memberinfo[0],$memberinfo[0]['passporturl']) && is_file("../f7488fdc6a083e520457fea7a5d9ff11/assets/images/user/".$memberinfo[0]['passporturl'])) {
                        $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/user/".$memberinfo[0]['passporturl'];
                    }
                    else if(isset($memberinfo,$memberinfo[0],$memberinfo[0]['passporturl']) && is_file($memberinfo[0]['passporturl'])) {
                        $picurl = $memberinfo[0]['passporturl'];
                    }
                    else if(isset($memberinfo,$memberinfo[0],$memberinfo[0]['passporturl']) && is_file("../f7488fdc6a083e520457fea7a5d9ff11/assets/images/user/".$memberinfo[0]['passporturl'])) {
                        $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/user/".$memberinfo[0]['passporturl'];
                    }
                    else {
                        $picurl = "../f7488fdc6a083e520457fea7a5d9ff11/assets/images/userlogo-icon.png";	
                    }        
                    
                ?>
            <li class="list-inline-item mb-0 ms-1">
                <div class="dropdown dropdown-primary">
                    <button type="button" class="btn btn-soft-light dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="avatar avatar-ex-small rounded" alt=""></button>
                    <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3" style="min-width: 200px;">
                        <a class="dropdown-item d-flex align-items-center text-dark pb-3" href="#">
                            <img src="<?php if(isset($picurl)) echo $picurl;  ?>" class="avatar avatar-md-sm rounded-circle border shadow" alt="">
                            <div class="flex-1 ms-2">
                                <span class="d-block">Hi <?php if(isset($memberinfo[0]['firstname'])) echo ucfirst($memberinfo[0]['firstname']); ?>!</span>
                                <small class="text-muted"><?php if(isset($memberinfo[0]['title'])) echo ucfirst($memberinfo[0]['title']); ?></small>
                            </div>
                        </a>
                        <a class="dropdown-item text-dark" href="index.php"><span class="mb-0 d-inline-block me-1"><i class="mdi mdi-view-dashboard"></i></span> Dashboard</a>
                        <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="mdi mdi-account"></i></span> Profile</a>
                        <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="mdi mdi-mail"></i></span> E-mail</a>
                        <div class="dropdown-divider border-top"></div>
                        <a class="dropdown-item text-dark" href="../login.php?logout=1"><span class="mb-0 d-inline-block me-1"><i class="mdi mdi-logout"></i></span> Logout</a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>