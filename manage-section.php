<?php

    session_start();

    require('databases/config/db.config.php');
    require('app/OverallEnrolleeController.php');
    require('app/SectionController.php');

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
                            <h1 class="text-uppercase">Manage Sections</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="management">Home</a></li>
                                <li class="breadcrumb-item">Management</li>
                                <li class="breadcrumb-item active">Manage Sections</li>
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
                                            <button type="button" class="btn btn-primary btn-sm mr-2" id="add-section"><i class="fas fa-plus mr-2"></i>Add Section</button>
                                            <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <i class="fas fa-cogs mr-2"></i> Manage
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" role="menu">
                                                <a href="management" class="dropdown-item"><i class="fas fa-eye mr-2"></i> Monitoring</a>
                                                <a href="manage-schedule" class="dropdown-item"><i class="fas fa-clock mr-2"></i> Schedule Management</a>
                                                <a href="manage-subjects" class="dropdown-item"><i class="fas fa-clipboard mr-2"></i> Subjects</a>
                                                <a href="manage-section" class="dropdown-item active"><i class="fas fa-cogs mr-2"></i> Sections</a>
                                                <a href="manage-users" class="dropdown-item"><i class="fas fa-users mr-2"></i> Users</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>                                
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg col-md-12 table-responsive">
                                            <table id="__lists_of_sections" class="table table-bordered table-striped table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>GRADE LEVEL</th>
                                                        <th>SECTION</th>
                                                        <th>CLASS DESCRIPTION</th>
                                                        <th>ADVISER</th>
                                                        <th>ACTIONS</th>
                                                    </tr>
                                                </thead>
                                                <tbody><?php $student_section->manage_sections()?></tbody>
                                            </table>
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

    <form method="POST" id="manageSectionForm">
        <div class="modal fade" id="section-modal" data-keyboard="false" data-backdrop="static">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"></h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 col-sm-12" hidden>
                                <div class="form-group">
                                    <input type="text" class="form-control" id="section_form" name="section_form"/>
                                    <input type="text" class="form-control" id="section_form_id" name="section_form_id"/>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Set Adviser</label>
                                    <label class="text-sm text-danger error" for="select_teacher"></label>
                                    <select class="form-control custom-select" id="select_teacher" name="select_teacher">
                                        <option value="">--Select Teacher--</option>
                                        <?php $student_section->select_teacher()?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Grade Level</label>
                                    <label class="text-sm text-danger error" for="grade_level"></label>
                                    <select class="form-control custom-select" id="grade_level" name="grade_level">
                                        <option value="">--Select Grade--</option>
                                        <option value="VII">G - VII</option>
                                        <option value="VIII">G - VIII</option>
                                        <option value="IX">G - IX</option>
                                        <option value="X">G - X</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Grade Section</label>
                                    <label class="text-sm text-danger error" for="grade_section"></label>
                                    <select class="form-control custom-select" id="grade_section" name="grade_section">
                                        <option value="">--Select Grade--</option>
                                        <option value="I">I</option>
                                        <option value="II">II</option>
                                        <option value="III">III</option>
                                        <option value="IV">IV</option>
                                        <option value="V">V</option>
                                        <option value="VI">VI</option>
                                        <option value="VII">VII</option>
                                        <option value="VIII">VIII</option>
                                        <option value="IX">IX</option>
                                        <option value="X">X</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Class Description</label>
                                    <label class="text-sm text-danger error" for="class_description"></label>
                                    <input type="text" class="form-control" id="class_description" name="class_description" placeholder="Class Description"/>
                                </div>
                            </div>
                        </div>
                    </div>                            
                    <div class="modal-footer float-right">
                        <button type="submit" class="btn btn-success" name="save_section" id="save_section"><i class="fas fa-save mr-2"></i> Save Section</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
            </div>
        </div>
    </form>

<?php include('footer.php'); ?>

<script>

    $(function(){

        var tableListSection = $("#__lists_of_sections").DataTable({
            "responsive": true, 
            "lengthChange": false, 
            "autoWidth": false, 
            "ordering": false,
            "sorting": false
        })

        $('#__lists_of_sections').on('click', '.edit-schedule', function(){

            tableListSection.row($(this).closest('tr')).data()

            $('.modal-title').text('Edit Section')

            $('#section_form').val(1)

            var get_url = "app/ClassSectionController"

            $.ajax({
                type: "POST",
                url: get_url,
                data: {
                    edit_section : $(this).attr('id'),
                },
                dataType: 'json',
                cache: false,
                success: function(data) {

                    $('#section_form_id').val(data.section_id)
                    $('#select_teacher').val(data.teacher_id)
                    $('#grade_level').val(data.grade_level)
                    $('#grade_section').val(data.section)            
                    $('#class_description').val(data.class_description)
                    
                },
                error: function(error) {
                    console.error('Error encountered...')
                }
            })

            $("#section-modal").modal({
                backdrop: "static",
                keyboard: true,
                show: true,
            })

        })

        $('#add-section').click(function(){

            $('.modal-title').text('Add Section')

            $('#section_form').val(0)

            $("#section-modal").modal({
                backdrop: "static",
                keyboard: true,
                show: true,
            })
        })

        $('#manageSectionForm').validate({

            rules : {
                select_teacher : "required",
                grade_level : "required",
                grade_section : "required",
                class_description: "required",
            },

            messages : {
                select_teacher : "* Required",
                grade_level : "* Required",
                grade_section : "* Required",
                class_description : "* Required",
            },

            submitHandler : function () {

                Swal.fire({
                    icon: 'question',
                    title: 'Do you want to save changes?',
                    text: 'Your\'re about to save a data.',                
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
                            data: $('#manageSectionForm').serialize(),
                            dataType: 'json',
                            cache: false,
                            success: function(response) {

                                if (response.status === 0) {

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

        $('.close').click(function(){

            $('#section_form_id').val('')
            $('#select_teacher').val('')
            $('#grade_level').val('')
            $('#grade_section').val('')            
            $('#class_description').val('')

        })

    })
</script>