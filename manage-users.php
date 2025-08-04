<?php

session_start();

require('databases/config/db.config.php');
require('app/OverallEnrolleeController.php');
require('app/UserController.php');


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
                        <h1 class="text-uppercase">Manage Users</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="management">Home</a></li>
                            <li class="breadcrumb-item">Management</li>
                            <li class="breadcrumb-item active">Manage Users</li>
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
                                    <button type="button" class="btn btn-primary btn-sm" id="create_user">
                                        <i class="fa fa-plus mr-2"></i>Create User
                                    </button>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-cogs mr-2"></i> Manage
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" role="menu">
                                            <a href="management" class="dropdown-item"><i class="fas fa-eye mr-2"></i> Monitoring</a>
                                            <a href="manage-schedule" class="dropdown-item"><i class="fas fa-clock mr-2"></i> Schedules</a>
                                            <a href="manage-subjects" class="dropdown-item"><i class="fas fa-clipboard mr-2"></i> Subjects</a>
                                            <a href="manage-section" class="dropdown-item"><i class="fas fa-cogs mr-2"></i> Sections</a>
                                            <a href="manage-users" class="dropdown-item active"><i class="fas fa-users mr-2"></i> Users</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 col-sm-12 table-responsive">
                                        <table id="__users_management" class="table table-bordered table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Role</th>
                                                    <th>Full Name</th>
                                                    <th>Email</th>
                                                    <th>Position</th>
                                                    <th>Active Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $users->get_all_users(); ?>
                                            </tbody>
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

<!-- ALYSON MODAL ######################################################################################################################### -->
<form method="POST" id="manageUserForm">
    <div class="modal fade" id="modal-create-user">
        <div class="modal-dialog">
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
                                <input type="text" class="form-control" id="user_form" name="user_form" />
                                <input type="text" class="form-control" id="user_id" name="user_id" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Role</label>
                                <label class="text-sm text-danger error" for="user_role"></label>
                                <select class="form-control custom-select" id="user_role" name="user_role">
                                    <option value="">--Select Role --</option>
                                    <option value="0" id="isAdmin">Admin</option>
                                    <option value="1" id="isTeacher">Teacher</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12" id="user_id_form">
                            <div class="row">
                                <div class="col-12 col-sm-12" id="position_form" hidden>
                                    <div class="form-group">
                                        <label>Teacher Position</label>
                                        <label class="text-sm text-danger error" for="user_position"></label>
                                        <input type="text" class="form-control" id="user_position" name="user_position" placeholder="Teacher Position" />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <label class="text-sm text-danger error" for="user_fname"></label>
                                        <input type="text" class="form-control" id="user_fname" name="user_fname" placeholder="First Name" />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Middle Name</label>
                                        <label class="text-sm text-danger error" for="user_mname"></label>
                                        <input type="text" class="form-control" id="user_mname" name="user_mname" placeholder="Middle Name" />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <label class="text-sm text-danger error" for="user_lname"></label>
                                        <input type="text" class="form-control" id="user_lname" name="user_lname" placeholder="Last Name" />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Extension Name</label>
                                        <label class="text-sm text-danger error" for="user_exname"></label>
                                        <input type="text" class="form-control" id="user_exname" name="user_exname" placeholder="Extension Name" />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <label class="text-sm text-danger error" for="user_email"></label>
                                        <input type="email" class="form-control" id="user_email" name="user_email" placeholder="Email" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12" id="password_form">
                            <div class="form-group">
                                <label>Password</label>
                                <label class="text-sm text-danger error" for="user_password"></label>
                                <input type="password" class="form-control" id="user_password" name="user_password" placeholder="Password" />
                                <small id="showPassword" class="password-toggle" onclick="togglePasswordVisibility()">Show Password</small>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12" id="password_form_btn">
                            <div class="float-right">
                                <button type="button" id="generatePasswordButton" class="btn btn-primary btn-xs">Generate Password</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save mr-2"></i> Save</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</form>


<!-- ALYSON MODAL ######################################################################################################################### -->

<?php include('footer.php'); ?>

<script>
    var tableListUsers = $("#__users_management").DataTable({
        order: [
            [3, "desc"]
        ],
        responsive: false,
        lengthChange: false,
        autoWidth: false,
        sorting: false,
        ordering: false,
    })

    $('#__users_management').on('click', '.role-assign', function() {

        tableListUsers.row($(this).closest('tr')).data()

        $('.modal-title').text('Assign Role')

        $('#user_form').val(1);

        $('#user_id_form').attr('hidden', true);
        $('#password_form').attr('hidden', true);
        $('#password_form_btn').attr('hidden', true);

        var get_url = "app/UserManagementController"

        $.ajax({
            type: "POST",
            url: get_url,
            data: {
                role_assign: $(this).attr('id')
            },
            dataType: 'json',
            cache: false,
            success: function(data) {

                $('#isAdmin').attr('disabled', data.role == 0 ? true : false)
                $('#isTeacher').attr('disabled', data.role == 1 ? true : false)

                $('#user_id').val(data.user_id)
                $('#user_role').val(data.role)

            },
            error: function(error) {
                console.error('Error encountered...')
            }
        })

        $("#modal-create-user").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        })

    })

    $('#__users_management').on('change', '.status_switch', function() {

        tableListUsers.row($(this).closest('tr')).data()

        if ($(this).prop('checked')) {
            Swal.fire({
                icon: 'question',
                title: `Do you want to switch this user to Active?`,
                text: 'You are about to update a user.',
                showCancelButton: true,
                confirmButtonText: 'Confirm',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false,
                closeOnClickOutside: false
            }).then((result) => {
                if (result.isConfirmed) {

                    var get_url = "app/UserManagementController"

                    $.ajax({
                        type: "POST",
                        url: get_url,
                        data: {
                            is_active: 1,
                            set_status: $(this).attr('id')
                        },
                        dataType: 'json',
                        cache: false,
                        success: function(response) {

                            Swal.fire({
                                icon: response.icon,
                                title: response.title,
                                text: response.text,
                                allowOutsideClick: false
                            }).then((confirm) => {

                                if (confirm.isConfirmed) {
                                    reload.location()
                                }

                            })

                        },
                        error: function(error) {
                            console.error('Error encountered...')
                        }
                    })

                } else {

                    $(this).prop('checked', false)

                }
            });
        } else {

            Swal.fire({
                icon: 'question',
                title: `Do you want to switch this user to Inactive?`,
                text: 'You are about to update a user.',
                showCancelButton: true,
                confirmButtonText: 'Confirm',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false,
                closeOnClickOutside: false
            }).then((result) => {
                if (result.isConfirmed) {
                    var get_url = "app/UserManagementController"

                    $.ajax({
                        type: "POST",
                        url: get_url,
                        data: {
                            is_active: 2,
                            set_status: $(this).attr('id')
                        },
                        dataType: 'json',
                        cache: false,
                        success: function(response) {

                            Swal.fire({
                                icon: response.icon,
                                title: response.title,
                                text: response.text,
                                allowOutsideClick: false
                            }).then((confirm) => {

                                if (confirm.isConfirmed) {
                                    reload.location()
                                }

                            })

                        },
                        error: function(error) {
                            console.error('Error encountered...')
                        }
                    })
                    $(this).prop('checked', false)
                } else {

                    $(this).prop('checked', true)
                }
            });

        }

    })

    $('#create_user').click(function() {

        $('.modal-title').text('Create User')

        $('#user_form').val(0);

        $("#modal-create-user").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        })

        $('#user_id_form').attr('hidden', false);
        $('#password_form').attr('hidden', false)
        $('#password_form_btn').attr('hidden', false)

    })

    $('#manageUserForm').validate({
        rules: {
            user_role: "required",
            user_fname: "required",
            user_mname: "required",
            user_lname: "required",
            user_email: {
                required: true,
                email: true
            },
            user_password: "required"
        },
        messages: {
            user_role: "* Required",
            user_fname: "* Required",
            user_mname: "* Required",
            user_lname: "* Required",
            user_email: {
                required: "* Required",
                email: "* Invalid email"
            },
            user_password: "* Required",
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

                    var get_url = "app/UserManagementController"

                    $.ajax({
                        type: "POST",
                        url: get_url,
                        data: $('#manageUserForm').serialize(),
                        dataType: 'json',
                        cache: false,
                        success: function(response) {

                            if (response.status === 'error') {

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

    function togglePasswordVisibility() {
        const passwordInput = document.getElementById("user_password");
        const showPasswordButton = document.getElementById("showPassword");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            showPasswordButton.textContent = "Hide Password";
        } else {
            passwordInput.type = "password";
            showPasswordButton.textContent = "Show Password";
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Function to generate a random password
        function generatePassword(length) {
            const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-+=";
            let password = "";
            for (let i = 0; i < length; i++) {
                const randomIndex = Math.floor(Math.random() * charset.length);
                password += charset[randomIndex];
            }
            return password;
        }

        // Add an event listener to the "Generate Password" button
        const generatePasswordButton = document.getElementById("generatePasswordButton");
        const passwordInput = document.getElementById("user_password");
        generatePasswordButton.addEventListener("click", function() {
            const newPassword = generatePassword(12); // Change the length as needed
            passwordInput.value = newPassword;
        })
    })

    $('#user_role').change(function() {
        if ($(this).val() == 0 || $(this).val() == "") { // Use == for loose equality
            $('#position_form').attr('hidden', true);
        } else {
            $('#position_form').attr('hidden', false);
        }
    });

    //  CREATE NEW USER FORM
    // $(document).ready(function() {
    //     $("#create_user_form_data").submit(function(event) {
    //         event.preventDefault();

    //         var formData = $(this).serialize();

    //         $.ajax({
    //             type: "POST",
    //             url: "app/UserManagementController",
    //             data: formData,
    //             dataType: 'json',
    //             success: function(response) {
    //                 Swal.fire({
    //                     icon: response.icon,
    //                     title: response.title,
    //                     text: response.text,
    //                     allowOutsideClick: false
    //                 }).then((save) => {
    //                     if (save.isConfirmed) {
    //                         location.reload();
    //                     }
    //                 })
    //             },
    //             error: function(error) {
    //                 console.error('Error:', error);
    //             }
    //         });
    //     });
    // });

    $('.close').click(function() {
        $('#user_role').val('')
        $('#user_fname').val('')
        $('#user_mname').val('')
        $('#user_lname').val('')
        $('#user_exname').val('')
        $('#user_email').val('')
        $('#user_password').val('')

    })
</script>