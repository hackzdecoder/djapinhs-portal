<?php

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");
    }

    include('header.php');
    include('navbar.php');
    include('sidebar.php');

?>
    <div class="wrapper">
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="text-uppercase">Print Forms</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index">Home</a></li>
                                <li class="breadcrumb-item active">Print Forms</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>
            <!-- Main Content Here -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <!-- Put All Contents Here -->
                                <!-- You can remove this -->
                                    <div class="callout callout-info">
                                        <h5><i class="fas fa-info"></i> Note:</h5>
                                        This page is under maintainance
                                    </div>
                                <!-- You can remove this -->                                
                            <!-- Put All Contents Here -->   
                        </div>
                    </div>                
                </div>
            </section>
        </div>
    </div>
    
<?php include('footer.php'); ?>