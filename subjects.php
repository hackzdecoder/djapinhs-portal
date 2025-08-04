<?php

    session_start();

    require('databases/config/db.config.php');
    require('app/StudentSubjectsController.php');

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
                            <h1 class="text-uppercase">Subjects</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index">Home</a></li>
                                <li class="breadcrumb-item active">Subjects</li>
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
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title mt-1">Subject Schedule Lists</h3>
                                </div>
                                <div class="card-body">
                                    <table id="__lists_of_subjects" class="table table-bordered table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>SUBJECT TITLE</th>
                                                <th>DAYS</th>
                                                <th>ADVISER</th>
                                                <th>SECTION</th>
                                                <th>ROOM</th>
                                                <th>SCHOOL YEAR</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php $student_subjects->student_subject_lists(); ?></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>                
                </div>
            </section>

        </div>
    </div>

<?php include('footer.php'); ?>

<script>
    <?php
    
        if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1) {
            ?>
                $(function () {
                    $("#__lists_of_subjects").DataTable({
                        "responsive": true, "lengthChange": false, "autoWidth": true, "searching" : true,
                        "pageLength": 8,
                        "ordering": false,
                        "sorting": false,
                        "buttons": ["copy", "csv", "excel", "pdf", "print"]
                    })
                });
            <?php
        } else {

            ?>
                $(function () {
                    $("#__lists_of_subjects").DataTable({
                        "responsive": true, "lengthChange": false, "autoWidth": true, "searching" : false,
                        "pageLength": 8,
                        "ordering": false,
                        "sorting": false,
                        "buttons": ["copy", "csv", "excel", "pdf", "print"]
                    })
                });
            <?php
        }
    
    ?>
    
</script>