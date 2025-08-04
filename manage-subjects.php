<?php

    session_start();

    require('databases/config/db.config.php');
    require('app/SubjectController.php');
    require('app/OverallEnrolleeController.php');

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
                            <h1 class="text-uppercase">Manage Subjects</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="management">Home</a></li>
                                <li class="breadcrumb-item">Management</li>
                                <li class="breadcrumb-item active">Manage Subjects</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main Content Here -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-default">
                                <div class="card-header">
                                    <div class="card-tools">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <i class="fas fa-cogs mr-2"></i> Manage
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" role="menu">
                                                <a href="management" class="dropdown-item"><i class="fas fa-eye mr-2"></i> Monitoring</a>
                                                <a href="manage-schedule" class="dropdown-item"><i class="fas fa-clock mr-2"></i> Schedules</a>
                                                <a href="manage-subjects" class="dropdown-item active"><i class="fas fa-clipboard mr-2"></i> Subjects</a>
                                                <a href="manage-section" class="dropdown-item"><i class="fas fa-cogs mr-2"></i> Sections</a>
                                                <a href="manage-users" class="dropdown-item"><i class="fas fa-users mr-2"></i> Users</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>                                
                                <div class="card-body">
                                    <table id="__lists_of_subjects" class="table table-bordered table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>SUBJECT</th>
                                                <th>ADVISERS</th>
                                                <th>SECTION</th>
                                                <!-- <th>DAY</th>
                                                <th>TIME</th> -->
                                                <th>ROOM</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php $subjects->subject_lists() ?></tbody>
                                    </table>
                                </div>
                                <!-- /.card -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

<?php include('footer.php'); ?>

<script>
    $("#__lists_of_subjects").DataTable({
        "responsive": true, 
        "lengthChange": false, 
        "autoWidth": false,
        "ordering": false,
        "sorting": false,
        "pageLength": 8,
    })
</script>