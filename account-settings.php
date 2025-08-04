<?php

session_start();

require('databases/config/db.config.php');
require('app/UserController.php');

if (!isset($_SESSION['user_id'])) {

    header("location:login");
}

include('header.php');

?>

<div class="wrapper">
    <div class="main-content offset-1 col-xl-10 col-md-12 py-5">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-sm-12 col-lg-12">
                        <div class="card ">
                            <div class="card-header">
                                <h3 class="card-title mt-1">Profile Information</h3>
                                <div class="card-tools">
                                    <div class="btn-group">
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1) {

                                               ?><a href="javascript:history.back()" class="btn btn-link btn-sm"><i class="fas fa-reply"></i> Go to Back</a><?php

                                            } else {

                                                ?><a href="schedule" class="btn btn-link btn-sm"><i class="fas fa-reply"></i> Go to Schedule</a><?php
                                                
                                            }
                                        
                                        ?>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-12 col-sm-12">
                                                <div class="form-group float-right">
                                                    <button type="button" class="btn btn-primary btn-sm" id="btn_change_pass"><i class="fas fa-edit"></i> Change Password</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <?php $users->profile_details(); ?>
                                            </div>
                                            <div class="form-group col-md-6"> 
                                                <form method="POST" id="updateProfilePicForm" enctype="multipart/form-data">                                                 
                                                    <div class="row">
                                                        <div class="form-group col-md-12 text-center" id="user-profile">
                                                            <input type="hidden" class="form-control" name="user_profile_form" id="user_profile_form"/>
                                                            <input type="hidden" class="form-control" value="<?php echo $_SESSION['user_id']?>" name="user_profile_img_id" id="user_profile_img_id"/>
                                                            <?php $users->profile_picture(); ?>
                                                        </div>
                                                        <div class="form-group col-md-12 text-center" id="upload-profile-picture">
                                                            <div class="dropzone" id="mydropzone"></div>
                                                        </div>
                                                        <div class="form-group col-md-12 text-center" id="change-profile">
                                                            <button type="button" class="btn btn-primary btn-sm" id="edit-profile"><i class="fas fa-edit"></i> Change Profile Picture</button>
                                                            <button type="submit" class="btn btn-success btn-sm" id="save-profile"><i class="fas fa-check"></i> Save Profile</button>
                                                            <button type="button" class="btn btn-light btn-sm" id="cancel-upload"><i class="fas fa-times"></i> Cancel Edit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php 
    $users->change_password_form();
    include('footer.php'); 
?>
<script src="public/plugins/dropzonejs/min/dropzone.min.js"></script>

<script>

$('#btn_change_pass').click(function(){
    $('.modal-title').text('Change Password')

    $('#section_form').val(0)

    $("#change-password-modal").modal({
        backdrop: "static",
        keyboard: true,
        show: true,
    })
})

$('#updateProfileForm').validate({
    rules : {
        account_fname : "required",
        account_mname : "required",
        account_lname : "required",
        account_email: "required",
    },
    messages : {
        account_fname : "* Required",
        account_mname : "* Required",
        account_lname : "* Required",
        account_email: "* Required",
    },
    submitHandler : function () {

        Swal.fire({
            icon: 'question',
            title: 'Do you want to save changes?',
            text: 'You are about to update user.',
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel',
            allowOutsideClick: false,
            closeOnClickOutside: false
        }).then((confirm) => {

            if (confirm.isConfirmed) {

                var get_url = "app/UserManagementController";

                $.ajax({
                    type: "POST",
                    url: get_url,
                    data: $('#updateProfileForm').serialize(),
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

    },
})

$('#changPasswordForm').validate({
    rules: {
        account_new_password: {
            required: true
        },
        account_confirm_password: {
            required: true,
            equalTo: "#account_new_password"
        }
    },
    messages: {
        account_new_password: {
            required: "* Required"
        },
        account_confirm_password: {
            required: "* Required",
            equalTo: "Passwords must match"
        }
    },
    submitHandler : function () {

        Swal.fire({
            icon: 'question',
            title: 'Do you want to save changes?',
            text: 'You are about to update password.',
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel',
            allowOutsideClick: false,
            closeOnClickOutside: false
        }).then((confirm) => {

            if (confirm.isConfirmed) {

                var get_url = "app/UserManagementController";

                $.ajax({
                    type: "POST",
                    url: get_url,
                    data: $('#changPasswordForm').serialize(),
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

    },
})


$("#cancel-edit-profile-name").prop("hidden", true);
$("#save-profile-name").prop("hidden", true);

$("#upload-profile-picture").prop("hidden", true);
$("#save-profile").prop("hidden", true);
$("#cancel-upload").prop("hidden", true);

$("#edit-profile").click(function () {
    $("#user_profile_form").val(1);

    $(this).prop("hidden", true);
    $("#save-profile").prop("hidden", false);
    $("#cancel-upload").prop("hidden", false);

    $("#user-profile").prop("hidden", true);
    $("#upload-profile-picture").prop("hidden", false);
})

$('#cancel-upload, #cancel-edit-profile-name').click(function(){

    Swal.fire({
        icon: 'question',
        title: 'Do you want to unsave changes?',
        text: 'Changes cannot be undone',
        showCancelButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
        allowOutsideClick: false,
        closeOnClickOutside: false
    }).then((confirm) => {

        if (confirm.isConfirmed) {

           location.reload()
            
        }

    })

})

Dropzone.autoDiscover = false;

var dropzone = new Dropzone("#mydropzone", {
    url: "app/UserManagementController",
    autoProcessQueue: false,
    addRemoveLinks: true,
    acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg",
    maxFiles: 1,
    maxfilesexceeded: function(file) {
        this.removeAllFiles();
        this.addFile(file);
    },

    init: function () {
        Dropzone = this;

        this.on("addedfile", function (file) {
            var preview = document.getElementsByClassName("dz-preview");

            preview = preview[preview.length - 1];

            var ImgfileName = $("#filename").val(file.name);
        });

        var update_profile = document.querySelector("#save-profile");

        update_profile.addEventListener("click", function () {
            $("#updateProfilePicForm").validate({
                submitHandler: function () {
                    
                    var files = Dropzone.files.length;

                    if (files == 0) {
                        Swal.fire({
                            icon: "warning",
                            title: "Please upload image",
                            text: "There is no image has been attach",
                            allowOutsideClick: false
                        })
                    } else {
                        
                        Swal.fire({
                            icon: 'question',
                            title: 'Do you want to save changes?',
                            text: 'You are about to profile image.',
                            showCancelButton: true,
                            confirmButtonText: 'Confirm',
                            cancelButtonText: 'Cancel',
                            allowOutsideClick: false,
                            closeOnClickOutside: false
                        }).then((confirm) => {

                            if (confirm.isConfirmed) {

                                dropzone.processQueue();

                                var get_url = "app/UserManagementController";

                                $.ajax({
                                    method: "POST",
                                    url: get_url,
                                    data: $("#updateProfilePicForm").serialize(),
                                    dataType: "json",
                                    success: function (response) {
                                        if (response.status != 1) {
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
                                        } else {
                                            Swal.fire({
                                                icon: response.icon,
                                                title: response.title,
                                                text: response.text,
                                                allowOutsideClick: false
                                            }).then((confirm) => {
                                                if (confirm.isConfirmed) {
                                                    location.reload();
                                                }
                                            })
                                        }
                                    },
                                });
                                
                            }

                        })

                    }
                },
            });
        });

        this.on("sending", function (data, xhr, formData) {
            formData.append("_token", $("[name=_token]").val());
            formData.append("user_profile_img_id", $("#user_profile_img_id").val());
            formData.append("user_profile_form", $("#user_profile_form").val());
        });

        this.on("error", function (file, response) {
            Swal.fire({
                icon: "info",
                title: "You can only upload 1 file",
                text: "You cannnot put multiple files at the same time",
                allowOutsideClick: false
            })
        });
    },
});

</script>