<?php

session_start();

require('databases/config/db.config.php');
require('app/OverallEnrolleeController.php');
require('app/SectionController.php');

if (!isset($_SESSION['user_id'])) {

    header("location:login");
}

if ($_SESSION['role'] != 0) {

?><script>
        window.location.href = "dashboard";
    </script><?php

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
                        <h1 class="text-uppercase">Enrollees</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="index">Home</a></li>
                            <li class="breadcrumb-item active">Enrollees</li>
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
                        <div class="card card-primary card-outline card-outline-tabs">
                            <div class="card-header p-1 border-bottom-0">
                                <div class="row">
                                    <div class="col-12 col-sm-12">
                                        <ul class="nav nav-tabs" id="overall-enrollee-tab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link tab-section active" id="VII" id="" data-toggle="pill" href="#grade-seven-tab" role="tab" aria-controls="grade-seven-tab" aria-selected="true">Grade VII</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link tab-section" id="VIII" data-toggle="pill" href="#grade-eight-tab" role="tab" aria-controls="grade-eight-tab" aria-selected="false">GRADE VIII</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link tab-section" id="IX" data-toggle="pill" href="#grade-nine-tab" role="tab" aria-controls="grade-nine-tab" aria-selected="false">GRADE IX</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link tab-section" id="X" data-toggle="pill" href="#grade-ten-tab" role="tab" aria-controls="grade-ten-tab" aria-selected="false">GRADE X</a>
                                            </li>
                                            <?php

                                            if ($_SESSION['role'] == 0) {

                                            ?>
                                                <li class="nav-item ml-auto m-0 row">
                                                    <div class="card-tools m-1">
                                                        <button class="btn btn-primary btn-sm" id="add-new-enrollee"><i class="fas fa-plus mr-2"></i> Add Enrollee</button>
                                                        <?php

                                                        if ($_SESSION['role'] == 0) {

                                                        ?>
                                                            <button class="btn btn-secondary btn-sm" id="deploy-student">
                                                                <i class="fas fa-users mr-2"></i> Deployment
                                                            </button>
                                                        <?php
                                                        }

                                                        ?>
                                                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#view-all-enrollees">
                                                            <i class="fas fa-bars mr-1"></i> View Overall Enrollees
                                                            <?php echo $overall_enrollees_lists->count_pending_enrollees() > 0 ? '<span class="right badge badge-danger">'.$overall_enrollees_lists->count_pending_enrollees().'</span>' : ''; ?>
                                                        </button>
                                                    </div>
                                                </li>
                                            <?php

                                            }

                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="overall-enrollee-tabContent">
                                    <div class="tab-pane fade show active" id="grade-seven-tab" role="tabpanel" aria-labelledby="grade-seven-tab">
                                        <div class="row" id="sections-content-grade-seven"></div>
                                    </div>
                                    <div class="tab-pane fade" id="grade-eight-tab" role="tabpanel" aria-labelledby="grade-eight-tab">
                                        <div class="row" id="sections-content-grade-eight"></div>
                                    </div>
                                    <div class="tab-pane fade" id="grade-nine-tab" role="tabpanel" aria-labelledby="grade-nine-tab">
                                        <div class="row" id="sections-content-grade-nine"></div>
                                    </div>
                                    <div class="tab-pane fade" id="grade-ten-tab" role="tabpanel" aria-labelledby="grade-ten-tab">
                                        <div class="row" id="sections-content-grade-ten"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<div class="modal fade" id="view-all-enrollees" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Overall Enrollees</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body table-responsive">
                <table id="__overall_enrollees" class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>LRN</th>
                            <th>FULL NAME</th>
                            <th>ADDRESS</th>
                            <th>DATE/TIME ENROLL</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $overall_enrollees_lists->overall_enrollees() ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer float-right">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<?php include('footer.php'); ?>

<script>
    $(function() {

        $("#__overall_enrollees").DataTable({
            responsive: false,
            lengthChange: false,
            autoWidth: false,
            order: [
                [4, 'desc']
            ],
        })

        $('#add-new-enrollee').click(function() {
            window.location = "new-enrollee-form"
        })

        $('#deploy-student').click(function() {
            window.location = "deploy-students"
        })

        function loadSections(gradeLevel) {
            $.ajax({
                type: "GET",
                url: "app/ClassSectionController",
                data: {
                    gradeLevel: gradeLevel
                },
                success: function(data) {

                    var sectionContent = ''

                    var parsedSection = JSON.parse(data)

                    if (parsedSection.status === 0) {

                        $('#sections-content-grade-seven').html('');
                        $('#sections-content-grade-eight').html('');
                        $('#sections-content-grade-nine').html('');
                        $('#sections-content-grade-ten').html('');

                    } else {

                        parsedSection.forEach(function(sectionData) {
                            sectionContent += '<div class="col-12 col-sm-4">';
                            sectionContent += '<a href="view-section?section_id=' + sectionData['section_id'] + '">';
                            sectionContent += '<div class="info-box bg-light">';
                            sectionContent += '<div class="info-box-content">';
                            sectionContent += '<span class="info-box-number text-center text-muted text-uppercase h4">' + sectionData['section'] + ' - ' + sectionData['class_description'] + '</span>';
                            sectionContent += '<span class="info-box-number text-center text-muted text-uppercase mb-3"><b>Grade - ' + sectionData['grade_level'] + '</b> </span>';
                            sectionContent += '<small class="info-box-text text-left text-muted mb-0"><b>Adviser : </b> ' + sectionData['adviser'] + '</small>';
                            sectionContent += '<small class="info-box-text text-left text-muted mb-0"><b>No. Students : </b> ' + sectionData['student_numbers'] + '</small>';
                            sectionContent += '</div></div></a></div>';
                        });

                        $('#sections-content-grade-seven').html(sectionContent);
                        $('#sections-content-grade-eight').html(sectionContent);
                        $('#sections-content-grade-nine').html(sectionContent);
                        $('#sections-content-grade-ten').html(sectionContent);

                    }

                },
                error: function(error) {
                    console.error(error);
                }
            })
        }

        $('.tab-section').click(function() {
            var gradeLevel = $(this).attr('id');
            loadSections(gradeLevel);
        })

        $(document).ready(function() {
            loadSections('VII');
        });

    });
</script>