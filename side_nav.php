<?php
  include 'init.php';
  $role= $_SESSION['role'];



//   print_r($last_feedbac

  if($role == "admin")
    {
 ?>

  <div class="main-menu">
        <!-- Brand Logo -->
        <div class="logo-box">
            <!-- Brand Logo Light -->
            <a href="index.php" class="logo-light">
                <img src="assets/images/logo-light.png" alt="logo" class="logo-lg" height="28">
                <img src="assets/images/logo-sm.png" alt="small logo" class="logo-sm" height="28">
            </a>

            <!-- Brand Logo Dark -->
            <a href="index.php" class="logo-dark">
                <img src="assets/images/logo-dark.png" alt="dark logo" class="logo-lg" height="28">
                <img src="assets/images/logo-sm.png" alt="small logo" class="logo-sm" height="28">
            </a>
        </div>

        <!--- Menu -->
        <div data-simplebar>
            <ul class="app-menu">
                 <li class="menu-title">Menu</li>
                  <li class="menu-item">
                    <a href="index.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-home-smile"></i></span>
                        <span class="menu-text">Dashboard</span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>

                <li class="menu-title">RSO Section</li>

                <li class="menu-item">
                    <a href="create-retailer.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bxs-eraser"></i></span>
                        <span class="menu-text"> Create RSO </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>
                <li class="menu-item">
                    <a href="retailer-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-file"></i></span>
                        <span class="menu-text"> RSO List </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>
                <li class="menu-item">
                    <a href="bulk-upload-retailers.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-file"></i></span>
                        <span class="menu-text"> Bulk Upload RSO List </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>

                <li class="menu-title">Admin Management</li>

                <li class="menu-item">
                    <a href="admin-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-shield"></i></span>
                        <span class="menu-text"> Admin List </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>

                <li class="menu-title">Customers Section</li>

                <li class="menu-item">
                    <a href="customer-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-user"></i></span>
                        <span class="menu-text"> Customer List </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>
                <li class="menu-item">
                    <a href="bulk-upload-customers.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-upload"></i></span>
                        <span class="menu-text"> Bulk Upload Customers </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>
            </ul>
        </div>
</div>

<?php


    }

     else if ($role == "viewer")
    {

?>

      <div class="main-menu">
        <!-- Brand Logo -->
        <div class="logo-box">
            <!-- Brand Logo Light -->
            <a href="index.php" class="logo-light">
                <img src="assets/images/logo-light.png" alt="logo" class="logo-lg" height="28">
                <img src="assets/images/logo-sm.png" alt="small logo" class="logo-sm" height="28">
            </a>

            <!-- Brand Logo Dark -->
            <a href="index.php" class="logo-dark">
                <img src="assets/images/logo-dark.png" alt="dark logo" class="logo-lg" height="28">
                <img src="assets/images/logo-sm.png" alt="small logo" class="logo-sm" height="28">
            </a>
        </div>

        <!--- Menu -->
        <div data-simplebar>
            <ul class="app-menu">
                 <li class="menu-title">Menu</li>
                  <li class="menu-item">
                    <a href="index.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-home-smile"></i></span>
                        <span class="menu-text">Dashboard</span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>

                <li class="menu-title">Users Section</li>
                <li class="menu-item">
                    <a href="retailer-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-file"></i></span>
                        <span class="menu-text"> Retailer List </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>

                <li class="menu-title">Customers Section</li>

                <li class="menu-item">
                    <a href="customer-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-user"></i></span>
                        <span class="menu-text"> Customer List </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>
            </ul>
        </div>
</div>
<?php

    }
    else
    {
      echo "something went wrong please login again";
    }
?>
