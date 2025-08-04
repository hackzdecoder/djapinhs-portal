<?php

    session_start();

    require('databases/config/db.config.php');
    require('app/StudentGradesController.php');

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
                            <h1 class="text-uppercase">Upload Grades</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index">Home</a></li>
                                <li class="breadcrumb-item active">Upload Grades</li>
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
                                    <h3 class="card-title mt-1">Handle Students</h3>
                                </div>
                                <div class="card-body">
                                    <table id="__lists_of_class_grades" class="table table-bordered table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th hidden>USER ID</th>
                                                <th>FULL NAME</th>
                                                <th>GRADE SECTION</th>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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
  $(function () {
        $("#__lists_of_class_grades").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        });
  });
</script>