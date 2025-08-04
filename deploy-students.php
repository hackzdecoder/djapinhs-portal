<?php

    session_start();

    require('databases/config/db.config.php');
    require('app/SchedulingController.php');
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
                        <h1 class="text-uppercase">Deploy Students</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="index">Home</a></li>
                            <li class="breadcrumb-item active">Schedules</li>
                            <li class="breadcrumb-item active">Deploy Students</li>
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
                                <h3 class="card-title mt-1">Pending Enrollees</h3>
                                <?php

                                // if ($_SESSION['role'] == 0) {

                                ?>
                                <!-- <div class="card-tools">
                                                    <a href="#" id="deploy-selected-students" class="btn btn-success btn-sm">
                                                        <i class="fas fa-check mr-2"></i> Deploy Selected
                                                    </a>
                                                </div> -->
                                <?php
                                // }

                                ?>
                            </div>
                            <div class="card-body">
                                <table id="__student_class_schedule" class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>LRN</th>
                                            <th>GRADE LEVEL</th>
                                            <th>FULL NAME</th>
                                            <th>DATE/TIME ENROLL</th>
                                            <th>STATUS</th>
                                            <?php

                                            if ($_SESSION['role'] == 0) {

                                            ?>
                                                <th>ACTIONS</th>
                                            <?php
                                            }

                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $scheduler->pending_enrollees() ?>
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

<form method="POST" id="deploymentForm">
    <div class="modal fade" id="deploy-selected-modal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Deploy to a Section</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-sm-12" hidden>
                            <div class="form-group">
                                <input type="text" class="form-control bg-transparent" id="enrollee_id" name="enrollee_id" readOnly />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12" hidden>
                            <div class="form-group">
                                <input type="text" class="form-control bg-transparent" id="user_id" name="user_id" readOnly />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Select Section : </label>
                                <label class="text-sm text-danger error" for="select_section"></label>
                                <select class="form-control custom-select" id="select_section" name="select_section">
                                    <option value="">--Select Section--</option>
                                    <?php echo $scheduler->select_sections() ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group table-responsive">
                                <label>Student Details</label>
                                <table class="table table-bordered table-sm" id="student-table">
                                    <thead>
                                        <tr>
                                            <th>Enrollee ID.</th>
                                            <th>LRN No.</th>
                                            <th>First Name</th>
                                            <th>Middle Name</th>
                                            <th>Last Name</th>
                                            <th>Extension Name</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group table-responsive">
                                <label>Subject Teachers</label>
                                <table class="table table-bordered table-sm" id="adviser-table">
                                    <thead>
                                        <tr>
                                            <th>Teacher ID</th>
                                            <th>Teacher</th>
                                            <!-- <th>Grade Level</th> -->
                                            <!-- <th>Section</th>
                                                <th>Class Description</th> -->
                                            <th>Position</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group table-responsive">
                                <label>Subjects & Schedules</label>
                                <table class="table table-bordered table-sm" id="section-table">
                                    <thead>
                                        <tr>
                                            <!-- <th>Subject Code</th> -->
                                            <th>Description</th>
                                            <!-- <th>Units</th> -->
                                            <th>Time</th>
                                            <th>Days</th>
                                            <th>Room</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer float-right">
                    <button type="submit" class="btn btn-success" name="student_enroll" id="student_enroll"><i class="fas fa-save mr-2"></i> Save Enrollee</button>
                    <!-- <button type="submit" class="btn btn-success" name="student_enroll_all" id="student_enroll_all"><i class="fas fa-save mr-2"></i> Save All Enrollee</button> -->
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</form>

<?php include('footer.php'); ?>

<script>
    $(function() {

        var tableListClassSched = $("#__student_class_schedule").DataTable({
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            ordering: false
        })

        $('#student_enroll').attr('disabled', true)

        $('.select-deploy').click(function() {

            tableListClassSched.row($(this).closest('tr')).data()

            var get_url = "app/ClassSectionController"

            $('#student_enroll').attr('hidden', false)

            // $('#student_enroll_all').attr('hidden', true)

            $.ajax({
                type: "POST",
                url: get_url,
                data: {
                    selectedStudent: $(this).attr('id')
                },
                dataType: 'json',
                cache: false,
                success: function(students) {

                    var studentContent = ''

                    var generateStudent = students

                    var enrolleeIds = []

                    generateStudent.forEach(function(row) {
                        studentContent += '<tr>';
                        studentContent += '<td class="text-bold">' + row['enrollee_id'] + '</td>';
                        studentContent += '<td>' + row['lrn_no'] + '</td>';
                        studentContent += '<td>' + row['last_name'] + '</td>';
                        studentContent += '<td>' + row['first_name'] + '</td>';
                        studentContent += '<td>' + row['middle_name'] + '</td>';
                        studentContent += '<td>' + row['extension_name'] + '</td>';
                        studentContent += '</tr>';

                        enrolleeIds.push(row['enrollee_id']);

                    });

                    $.ajax({
                        type: "POST",
                        url: get_url,
                        data: {
                            enrolleeIds: enrolleeIds.join(',')
                        },
                        dataType: 'json',
                        cache: false,
                        success: function(enrollee) {
                            $('#enrollee_id').val(enrollee.enrollee_id)
                            $('#user_id').val(enrollee.user_id)
                        },
                        error: function(error) {
                            console.error('Error encountered...')
                        }
                    })

                    $('#student-table tbody').html(studentContent)

                },
                error: function(error) {
                    console.error('Error encountered...')
                }
            })
        })

        $('#select_section').change(function() {

            var get_url = "app/ClassSectionController"

            $.ajax({
                type: "POST",
                url: get_url,
                data: {
                    selected_section: $(this).val()
                },
                dataType: 'json',
                cache: false,
                success: function(data) {

                    var teacherLists = ''
                    var subjectLists = ''

                    var generateLists = data

                    data.status == 0 ? ($('#adviser-table tbody').html('')) :

                        generateLists.forEach(function(row) {
                            teacherLists += '<tr>';
                            teacherLists += '<td class="text-bold">' + row.teacher_id + '</td>';
                            teacherLists += '<td>' + row.adviser + '</td>';
                            teacherLists += '<td>' + row.position + '</td>';
                            teacherLists += '</tr>';
                        })

                    $('#adviser-table tbody').html(teacherLists)

                    data.status == 0 ? ($('#section-table tbody').html(''))($('#student_enroll').prop('disabled', true)) :

                        generateLists.forEach(function(row) {
                            subjectLists += '<tr>';
                            subjectLists += '<td>' + row.subject_title + '</td>';
                            subjectLists += '<td>' + row.subject_days + '</td>';
                            subjectLists += '<td>' + row.subject_time + '</td>';
                            subjectLists += '<td>' + row.room + '</td>';
                            subjectLists += '</tr>';
                        })

                    $('#student_enroll').prop('disabled', false)
                    // $('#student_enroll_all').prop('disabled', false)
                    $('#section-table tbody').html(subjectLists)

                },
                error: function(error) {
                    console.error('Error encountered...')
                }
            })
        })

        $('#deploymentForm').validate({
            rules: {
                select_section: "required",
            },

            messages: {
                select_section: "* Select Section",
            },

            submitHandler: function(form) {

                Swal.fire({
                    icon: 'question',
                    title: 'Do you want to save changes?',
                    text: 'Your\'re about to insert a data.',
                    showCancelButton: true,
                    confirmButtonText: 'Confirm',
                    cancelButtonText: 'Cancel',
                    allowOutsideClick: false,
                }).then((confirm) => {

                    if (confirm.isConfirmed) {

                        var get_url = "app/ClassSectionController"

                        $.ajax({
                            type: "POST",
                            url: get_url,
                            data: {
                                section_selected: $('#select_section').val(),
                                enrollee_id: $('#enrollee_id').val(),
                                user_id: $('#user_id').val()
                            },
                            dataType: 'json',
                            cache: false,
                            success: function(response) {

                                // console.log(response.query)

                                if (response.status == 0) {

                                    Swal.fire({
                                        icon: response.icon,
                                        title: response.title,
                                        text: response.text,
                                        allowOutsideClick: false
                                    })

                                } else {

                                    Swal.fire({
                                        icon: response.icon,
                                        title: response.title,
                                        text: response.text,
                                        allowOutsideClick: false
                                    }).then((save) => {
                                        if (save.isConfirmed) {
                                            location.reload();
                                        }
                                    })
                                }

                            },
                            error: function(error) {
                                console.error('Error encountered...')
                            }
                        })

                    }

                })

            }
        })

        $('.close').click(function() {

            $('#adviser-table tbody').html('')
            $('#section-table tbody').html('')
            $('#select_section').val('')
            $('#student_enroll').prop('disabled', true)

        })

    })
</script>