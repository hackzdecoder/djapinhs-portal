<?php

session_start();

require('databases/config/db.config.php');
require('app/OverallEnrolleeController.php');
require('app/SchedulingController.php');

if (!isset($_SESSION['user_id'])) {

    header("location:login");
}

include('header.php');
include('navbar.php');
include('sidebar.php');

?>
<style>
    /* Add this style to rotate the accordion icon */
    .rotate-icon {
        transition: transform 0.3s ease-in-out;
    }

    /* Add this style to rotate the icon when the accordion is collapsed */
    .collapsed .rotate-icon {
        transform: rotate(180deg);
    }

    .float-end {
        float: right;
    }
</style>
<div class="wrapper">
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="text-uppercase">Manage Schedule</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="management">Home</a></li>
                            <li class="breadcrumb-item">Management</li>
                            <li class="breadcrumb-item active">Manage Schedule</li>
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
                                <h3 class="card-title mt-1">Schedule Management</h3>
                                <div class="card-tools">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary btn-sm mr-2" id="add-schedule"><i class="fas fa-plus mr-2"></i>Add Schedule</button>
                                        <button type="button" class="btn btn-success btn-sm mr-2" id="add-room"><i class="fas fa-home mr-2"></i>Add Room</button>
                                        <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-cogs mr-2"></i> Manage
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" role="menu">
                                            <a href="management" class="dropdown-item"><i class="fas fa-eye mr-2"></i> Monitoring</a>
                                            <a href="manage-schedule" class="dropdown-item active"><i class="fas fa-clock mr-2"></i> Schedule </a>
                                            <a href="manage-subjects" class="dropdown-item"><i class="fas fa-clipboard mr-2"></i> Subjects</a>
                                            <a href="manage-section" class="dropdown-item"><i class="fas fa-cogs mr-2"></i> Sections</a>
                                            <a href="manage-users" class="dropdown-item"><i class="fas fa-users mr-2"></i> Users</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="accordion">
                                    <div class="card card-primary">
                                        <div class="card-header">
                                            <h4 class="card-title w-100">
                                                <a class="d-block w-100 text-md" data-toggle="collapse" href="#collapseTwo">
                                                    <i class="fas fa-home"></i> View Rooms
                                                    <span class="float-end icon-transition rotate-icon">
                                                        <i class="fas fa-plus"></i>
                                                    </span>
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                            <div class="card-body">
                                                <table id="__lists_of_rooms" class="table table-bordered table-striped table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>ROOM CODE</th>
                                                            <th>ROOM DESCRIPTION</th>
                                                            <th>ACTIONS</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $scheduler->room_lists() ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="__lists_of_schedules" class="table table-bordered table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>SUBJECT DESCRIPTION</th>
                                                <th>DAY</th>
                                                <th>TIME</th>
                                                <th>ROOM</th>
                                                <th>SECTION</th>
                                                <th>ACTIONS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $scheduler->schedule_management() ?>
                                        </tbody>
                                    </table>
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

<form method="POST" id="manageSchedForm">
    <div class="modal fade" id="schedule-modal" data-keyboard="false" data-backdrop="static">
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
                                <input type="text" class="form-control" id="schedule_form" name="schedule_form" />
                                <input type="text" class="form-control" id="class_schedule_id" name="class_schedule_id" />
                                <input type="text" class="form-control" id="class_subject_id" name="class_subject_id" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Sections</label>
                                <label class="text-sm text-danger error" for="select_section"></label>
                                <select class="form-control custom-select" id="select_section" name="select_section">
                                    <option value="">--Select Section--</option>
                                    <?php $scheduler->select_sections() ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Teachers</label>
                                <label class="text-sm text-danger error" for="select_teacher"></label>
                                <select class="form-control custom-select" id="select_teacher" name="select_teacher">
                                    <option value="">--Select Teacher--</option>
                                    <?php $scheduler->select_teacher() ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Subject Title</label>
                                <label class="text-sm text-danger error" for="subject_title"></label>
                                <input type="text" class="form-control" id="subject_title" name="subject_title" placeholder="Subject Title" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Time Schedule </label>
                                <label class="text-sm text-danger error" for="time_schedule"></label>
                                <input type="text" class="form-control" id="time_schedule" name="time_schedule" placeholder="Please format like 10:00 am - 11:00 am" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="form-group">
                                <label>Days</label>
                                <label class="text-sm text-danger error" for="schedule_days"></label>
                                <input type="text" class="form-control" id="schedule_days" name="schedule_days" placeholder="MTW TF.., etc" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-3">
                            <div class="form-group">
                                <label>Room Code</label>
                                <label class="text-sm text-danger error" for="room_code"></label>
                                <input type="text" class="form-control bg-transparent" id="room_code" name="room_code" placeholder="Room Code" readonly />
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group">
                                <label>Room</label>
                                <label class="text-sm text-danger error" for="room_description"></label>
                                <select class="form-control custom-select" id="room_description" name="room_description">
                                    <option value="">--Select Room--</option>
                                    <?php $scheduler->select_room() ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer float-right">
                    <button type="submit" class="btn btn-success" name="save_schedule" id="save_schedule"><i class="fas fa-save mr-2"></i> Save Schedule</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    </div>
</form>

<form method="POST" id="roomForm">
    <div class="modal fade" id="room-modal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <input type="text" class="form-control" id="classroom_id" name="classroom_id" />
                                <input type="text" class="form-control" id="room_form" name="room_form" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Room Code</label>
                                <label class="text-sm text-danger error" for="class_room_code"></label>
                                <input type="text" class="form-control" id="class_room_code" name="class_room_code" placeholder="Room Code" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Room Description</label>
                                <label class="text-sm text-danger error" for="class_room_description"></label>
                                <input type="text" class="form-control" id="class_room_description" name="class_room_description" placeholder="Room Description" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer float-right">
                    <button type="submit" class="btn btn-success" name="save_room" id="save_room"><i class="fas fa-save mr-2"></i> Save Room</button>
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
    $(function() {

        $(document).ready(function() {
            $('.card-header a').click(function() {
                $('.icon-transition i').toggleClass('fa-plus fa-minus');
            });
        });

        var tableListSchedule = $("#__lists_of_schedules").DataTable({
            "responsive": false,
            "lengthChange": false,
            "autoWidth": false,
            "sorting": false,
            "ordering": false,
            "pageLength": 8,
        })

        $('#__lists_of_schedules').on('click', '.edit-schedule', function() {

            tableListSchedule.row($(this).closest('tr')).data()

            $('.modal-title').text('Edit Subject Schedule')

            $('#schedule_form').val(1);

            var get_url = "app/ClassSectionController"

            $.ajax({
                type: "POST",
                url: get_url,
                data: {
                    edit_schedule: $(this).attr('id')
                },
                dataType: 'json',
                cache: false,
                success: function(data) {

                    $('#class_schedule_id').val(data.class_schedule_id)
                    $('#class_subject_id').val(data.class_subject_id)
                    $('#select_section').val(data.section_id)
                    $('#select_teacher').val(data.teacher_id)
                    $('#subject_title').val(data.subject_title)
                    $('#room_code').val(data.room_code)
                    $('#room_description').val(data.classroom_id)
                    $('#schedule_days').val(data.days)
                    $('#time_schedule').val(data.time)

                },
                error: function(error) {
                    console.error('Error encountered...')
                }
            })

            $("#schedule-modal").modal({
                backdrop: "static",
                keyboard: true,
                show: true,
            })

        })

        $('#add-schedule').click(function() {

            $('.modal-title').text('Add Subject Schedule')

            $('#schedule_form').val(0);

            $("#schedule-modal").modal({
                backdrop: "static",
                keyboard: true,
                show: true,
            })

        })

        var tableListsRoom = $("#__lists_of_rooms").DataTable({
            "responsive": false,
            "lengthChange": false,
            "autoWidth": false,
            "sorting": false,
            "ordering": false,
        })

        $('#add-room').click(function() {

            $('#room_form').val(0)
            $('#classroom_id').val('')

            $('.modal-title').text('Add Room')

            $("#room-modal").modal({
                backdrop: "static",
                keyboard: true,
                show: true,
            })

        })

        $('#__lists_of_rooms').on('click', '.edit-room', function() {

            $('#room_form').val(1)

            tableListsRoom.row($(this).closest('tr')).data()

            var get_url = "app/ClassSectionController"

            $.ajax({
                type: "POST",
                url: get_url,
                data: {
                    edit_room : 1,
                    edit_room_id: $(this).attr('id')
                },
                dataType: 'json',
                cache: false,
                success: function(data) {
                    
                    $('#classroom_id').val(data.classroom_id)
                    $('#class_room_code').val(data.room_code)
                    $('#class_room_description').val(data.room_description)

                },
                error: function(error) {
                    console.error('Error encountered...')
                }
            })

            $('.modal-title').text('Edit Room')

            $("#room-modal").modal({
                backdrop: "static",
                keyboard: true,
                show: true,
            })

        })

        $('#__lists_of_rooms').on('click', '.delete-room', function() {

            tableListsRoom.row($(this).closest('tr')).data()

            Swal.fire({
                icon: 'question',
                title: 'Do you want to delete this?',
                text: 'Your\'re about to delete a data.',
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
                            delete_room_id: $(this).attr('id')
                        },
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

            // $.ajax({
            //     type: "POST",
            //     url: get_url,
            //     data: {
            //         delete_room_id: $(this).attr('id')
            //     },
            //     dataType: 'json',
            //     cache: false,
            //     success: function(data) {
                    
                    

            //     },
            //     error: function(error) {
            //         console.error('Error encountered...')
            //     }
            // })

        })

        $('#roomForm').validate({
            rules: {
                room_code: "required",
                room_description: "required",
            },
            messages: {
                room_code: "* Required",
                room_description: "* Required",
            },

            submitHandler: function() {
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
                            data: $('#roomForm').serialize(),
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

        $('#manageSchedForm').validate({
            rules: {
                select_section: "required",
                select_teacher: "required",
                subject_code: "required",
                subject_title: "required",
                subject_units: "required",
                schedule_days: "required",
                time_schedule: "required",
                room_code: "required",
                room_description: "required",
            },
            messages: {
                select_section: "* Required",
                select_teacher: "* Required",
                subject_code: "* Required",
                subject_title: "* Required",
                subject_units: "* Required",
                schedule_days: "* Required",
                time_schedule: "* Required",
                room_code: "* Required",
                room_description: "* Required",
            },

            submitHandler: function() {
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
                            data: $('#manageSchedForm').serialize(),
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

        $('#room_description').change(function() {

            var get_url = "app/ClassSectionController"

            $.ajax({
                type: "POST",
                url: get_url,
                data: {
                    selected_room: $(this).val(),
                },
                dataType: 'json',
                cache: false,
                success: function(data) {
                    $('#room_code').val(data.room_code)
                },
                error: function(error) {
                    console.error('Error encountered...')
                }
            })

        })

        $('.close').click(function() {
            $('#classroom_id').val('')
            $('#class_schedule_id').val('')
            $('#select_section').val('')
            $('#select_teacher').val('')
            $('#subject_code').val('')
            $('#subject_title').val('')
            $('#subject_units').val('')
            $('#time_schedule').val('')
            $('#schedule_days').val('')
            $('#room_code').val('')
            $('#room_description').val('')
        })

    })
</script>