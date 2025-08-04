<?php 

require('app/ProfileController.php');

require('app/DestroySessionController.php');
    $destroy_session->destroy_disabled_account();
?>
  

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
          <li class="nav-item">
              <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
          <!-- Navbar Search -->
          <!-- <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                  <i class="fas fa-search"></i>
              </a>
              <div class="navbar-search-block">
                  <form class="form-inline">
                      <div class="input-group input-group-sm">
                          <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                          <div class="input-group-append">
                              <button class="btn btn-navbar" type="submit">
                                  <i class="fas fa-search"></i>
                              </button>
                              <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                  <i class="fas fa-times"></i>
                              </button>
                          </div>
                      </div>
                  </form>
              </div>
          </li> -->
          <!-- Profile Settings Dropdown Menu -->
          <li class="nav-item dropdown">
              <a class="nav-link" data-toggle="dropdown" href="#">
                  <div class="image align-self-center">
                      <img src="public/dist/img/avatars/<?php $profile->profile_img()?>" class="img-circle elevation-1 mt-n2" alt="User Image" width="43" />
                  </div>
              </a>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                  <span class="dropdown-item dropdown-header"><b><?php $profile->profile_name() ?></b><br /><small><?php $profile->role() ?></small></span>
                  <div class="dropdown-divider"></div>
                  <a href="account-settings" class="dropdown-item">
                      <i class="fa fa-cog mr-2"></i> Account Settings
                  </a>
                  <div class="dropdown-divider"></div>
                  <a href="app/LogoutController" class="dropdown-item">
                      <i class="fa fa-power-off mr-2"></i> Logout
                  </a>
              </div>
          </li>
      </ul>
  </nav>
  <!-- /.navbar -->