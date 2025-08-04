<?php

session_start();

require('databases/config/db.config.php');
require('app/SectionController.php');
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
                        <h1 class="text-uppercase">Schedules</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="index">Home</a></li>
                            <li class="breadcrumb-item active">Schedules</li>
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
                                <h3 class="card-title mt-1">Section Schedule Lists</h3>
                            </div>
                            <div class="card-body">
                                <table id="__classes_schedule" class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>SUBJECT</th>
                                            <th>DAY</th>
                                            <th>TIME</th>
                                            <th>ROOM</th>
                                            <th>SECTION</th>
                                            <?php
                                            if ($_SESSION['role'] == 0) {
                                            ?>
                                                <th>ADVISER</th>
                                                
                                                <!-- <th>ACTIONS</th> -->
                                            <?php
                                            }
                                            ?>
                                            <th>SCHOOL YEAR</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $student_section->section_schedule(); ?>
                                    </tbody>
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

    if ($_SESSION['role'] == 0) {
    ?>
        $(function() {
            $("#__classes_schedule").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "pageLength": 8,
                "searching": true,
                "ordering": false,
                "sorting": false,
            });
        });
    <?php
    } else if ($_SESSION['role'] == 1) {

    ?>

        $(function() {
            $("#__classes_schedule").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "pageLength": 8,
                "searching": true,
                "ordering": false,
                "sorting": false,
                "dom": "Bfrtip",
                "buttons": [{
                        extend: 'print',
                        text: 'Print',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5]
                        }
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5]
                        }
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5]
                        }
                    }
                ]
            });
        });

    <?php

    } else {

    ?>
        $(function() {
            $("#__classes_schedule").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "pageLength": 8,
                "ordering": false,
                "sorting": false,
            });
        });
    <?php
    }

    ?>
</script>