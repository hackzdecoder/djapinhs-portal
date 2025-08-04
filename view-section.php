<?php

session_start();

require('databases/config/db.config.php');
require('app/SectionController.php');
require('app/OverallEnrolleeController.php');

if (!isset($_SESSION['user_id'])) {

    header("location:login");
}

if (empty($_GET['section_id']) || empty($_GET['section_id'])) {

    ?><script> window.location.href = "class-handle";</script><?php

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
                            <h1 class="text-uppercase">Section Info</h1>
                        </div>
                        <div class="col-sm-6">
                            <?php

                                if ($_SESSION['role'] == 0) {

                                    ?>

                                        <ol class="breadcrumb float-sm-right">
                                            <li class="breadcrumb-item"><a href="index">Home</a></li>
                                            <li class="breadcrumb-item">Enrollees</li>
                                            <li class="breadcrumb-item active">Section Info</li>
                                        </ol>

                                    <?php

                                } if ($_SESSION['role'] == 1) {

                                    ?>

                                        <ol class="breadcrumb float-sm-right">
                                            <li class="breadcrumb-item"><a href="index">Home</a></li>
                                            <li class="breadcrumb-item">Upload Grades</li>
                                        </ol>

                                    <?php

                                }

                            ?>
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
                                    <h3 class="card-title">Lists of Students</h3>
                                </div>
                                <div class="card-body">
                                    <table id="__classes_section" class="table table-bordered table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th hidden>USER ID</th>
                                                <th>LRN</th>
                                                <th>LEVEL</th>
                                                <th>FULL NAME</th>
                                                <th>ADDRESS</th>
                                                <?php $_SESSION['role'] == 0 ? print '<th>ADVISER</th>' : null?>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $student_section->section_lists() ?>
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
  $(function () {
        $("#__classes_section").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
        }).buttons().container().appendTo('#__classes_section_wrapper .col-md-6:eq(0)');
  });
</script>