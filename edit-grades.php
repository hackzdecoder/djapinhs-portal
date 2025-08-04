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
                            <h1 class="text-uppercase"><?php $student_grades->get_subject_title(); ?></h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index">Home</a></li>
                                <li class="breadcrumb-item active">Advisories</li>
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
                                    <h2 class="card-title">Grading Lists</h2>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-sm">
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <table class="table table-bordered table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th hidden>ID</th>
                                                            <th>Grade Period</th>
                                                            <th>Grade</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $student_grades->view_subjects_grades(); ?>
                                                        <tr>
                                                            <td hidden>ID</td>
                                                            <td class="text-right"><small class="align-middle text-bold"><b>Total Average:</b></small></td>
                                                            <td><small class="align-middle text-bold"><?php $student_grades->total_average(); ?></small></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>                
                </div>
            </section>

        </div>
    </div>

    <form method="POST" id="updateGradeForm">
        <div class="modal fade" id="edit-grade-modal" data-keyboard="false" data-backdrop="static">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Grade</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12 col-sm-12" hidden>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="update_grade_form" name="update_grade_form"/>
                                        <input type="text" class="form-control" id="subject_grade_id" name="subject_grade_id"/>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Grading Period</label>
                                        <label class="text-sm text-danger error" for="grading_period"></label>
                                        <select class="form-control custom-select" id="grading_period" name="grading_period">
                                            <option value="">--Select Grading Period</option>
                                            <option value="1">First Grading</option>
                                            <option value="2">Second Grading</option>
                                            <option value="3">Third Grading</option>
                                            <option value="4">Fourth Grading</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Grade</label>
                                        <label class="text-sm text-danger error" for="subject_grade"></label>
                                        <input type="number" class="form-control" value="" id="subject_grade" name="subject_grade" placeholder="Subject Grade"/>
                                    </div>
                                </div>
                            </div>
                        </div>                            
                        <div class="modal-footer float-right">
                            <button type="submit" class="btn btn-success" name="save_grade" id="save_grade"><i class="fas fa-save mr-2"></i> Save Grade</button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        </div>
    </form>

<?php include('footer.php') ?>

<script>

$(function(){

    $('.edit-grade').click(function(){

        $('#update_grade_form').val(1)

        $("#edit-grade-modal").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        })

        var get_url = "app/UploadGradesController"

        $.ajax({
            type: "POST",
            url: get_url,
            data: {
                edit_grade_form : 1,
                subject_id : $(this).attr('id'),
            },
            dataType: 'json',
            cache: false,
            success: function(data) {   
                $('#subject_grade_id').val(data.subject_grade_id);
                $('#grading_period').val(data.semester)
                $('#subject_grade').val(data.average)
            },
            error: function(error) {
                console.error('Error encountered...')
            }
        })

    })

    $('#updateGradeForm').validate({
        rules : {
            grading_period : 'required',
            subject_grade : 'required',
        },
        messages : {
            grading_period : '* Field is required',
            subject_grade : '* Field is required',
        },
        submitHandler : function() {

            Swal.fire({
                icon: 'question',
                title: 'Do you want to save changes?',
                text: 'Your\'re about to save a data.',
                showCancelButton: true,
                confirmButtonText: 'Confirm',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false,
            }).then((confirmed) => {

                var get_url = "app/UploadGradesController"

                $.ajax({
                    type: "POST",
                    url: get_url,
                    data: $('#updateGradeForm').serialize(),
                    dataType: 'json',
                    cache: false,
                    success: function(response) {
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
                    },
                    error: function(error) {
                        console.error('Error encountered...')
                    }
                })

            })

        }
    })

    $('.delete-grade').click(function(){

        Swal.fire({
            icon: 'question',
            title: 'Do you want to delete data?',
            text: 'Your\'re about to delete a data, it be cannot be retrieve.',
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel',
            allowOutsideClick: false,
        }).then((confirm) => {

            if (confirm.isConfirmed) {

                var get_url = "app/UploadGradesController"

                $.ajax({
                    type: "POST",
                    url: get_url,
                    data: {
                        delete_grade : $(this).attr('id')
                    },
                    dataType: 'json',
                    cache: false,
                    success: function(response) {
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
                    },
                    error: function(error) {
                        console.error('Error encountered...')
                    }
                })

            }

        })

    })

});

    
</script>
