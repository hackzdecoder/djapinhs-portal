<?php

session_start();

require('databases/config/db.config.php');
require('app/AdvisoryPostsController.php');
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
                        <h1 class="text-uppercase">Advisories</h1>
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
                                <h2 class="card-title">Recent Advisories</h2>
                                <?php
                                    if ($_SESSION['role'] == 0) {

                                        ?>
                                            <div class="float-right">
                                                <button type="button" class="btn btn-primary btn-sm mr-2" id="new-advisory"><i class="fas fa-edit mr-2"></i> Compose Advisory</button>
                                            </div>
                                        <?php
                                    
                                    }
                                ?>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="post">
                                            <?php $announcements->get_all_announcements() ?>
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

<!-- ALYSON MODAL ######################################################################################################################### -->
<form method="POST" id="advisoryFormData" enctype="multipart/form-data">
    <div class="modal fade" id="modal-advisory">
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
                        <div class="col-12 col-md-12">
                            <input type="hidden" name="user_id" id="user_id" value="<?php echo $_SESSION['user_id'] ?>">
                            <input type="hidden" name="add_announcement" id="add_announcement">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-12">
                            <div class="dropzone" id="mydropzone"></div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 col-md-12">
                            <div class="form-group">
                                <label>Description</label>
                                <label class="text-sm text-danger error" for="description"></label>
                                <textarea name="description" class="form-control" id="description" placeholder="Type here..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="save_advisory_posts"><i class="fas fa-save mr-2"></i> Save Posts</button>                        
                </div>
            </div>
        </div>
    </div>
</form>

<!-- ALYSON MODAL ######################################################################################################################### -->
<form method="POST" id="updateAnnouncementForm">
    <div class="modal fade" id="edit-modal-advisory">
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
                        <div class="col-12 col-md-12">
                            <input type="hidden" name="announcement_id" id="announcement_id">
                            <input type="hidden" name="save-announcement-form" id="save-announcement-form">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea required name='announcement_description' class="form-control" id="announcement_description" placeholder="type here..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save mr-2"></i> Save Posts</button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php include('footer.php'); ?>
<script src="public/plugins/dropzonejs/min/dropzone.min.js"></script>

<script>

$('#new-advisory').click(function(){

    $('.modal-title').text('Create New Announcement')

    $('#add_announcement').val(1)

    $("#modal-advisory").modal({
        backdrop: "static",
        keyboard: true,
        show: true,
    })

})

$('#updateAnnouncementForm').validate({
    rules: {
        announcement_id: "required",
        announcement_description: "required",
    },
    messages: {
        announcement_id: "* Required",
        announcement_description: "* Required",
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

                var get_url = "app/AdvisoryController"

                $.ajax({
                    type: "POST",
                    url: get_url,
                    data: $('#updateAnnouncementForm').serialize(),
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
    }
})

$('.edit-announcement').click(function() {

    $('.modal-title').text('Edit Announcement')

    var get_url = "app/AdvisoryController"

    $.ajax({
        type: "POST",
        url: get_url,
        data: {
            edit_announcement: $(this).attr('id')
        },
        dataType: 'json',
        cache: false,
        success: function(data) {

            $('#announcement_id').val(data.announcement_id)
            $('#announcement_description').val(data.announcement_description)
        },
        error: function(error) {
            console.error('Error encountered...')
        }
    })

    $("#edit-modal-advisory").modal({
        backdrop: "static",
        keyboard: true,
        show: true,
    })

})

Dropzone.autoDiscover = false;

var dropzone = new Dropzone("#mydropzone", {
    url: "app/AdvisoryController",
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

        var upload_advisory = document.querySelector("#save_advisory_posts");

        upload_advisory.addEventListener("click", function () {

            $('#advisoryFormData').validate({
                rules: {
                    description: "required",
                },
                messages: {
                    description: "* Required",
                },

                submitHandler: function() {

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
                            text: 'Your\'re about to save a data.',
                            showCancelButton: true,
                            confirmButtonText: 'Confirm',
                            cancelButtonText: 'Cancel',
                            allowOutsideClick: false,
                        }).then((confirm) => {

                            if (confirm.isConfirmed) {       
                                
                                dropzone.processQueue();

                                var get_url = "app/AdvisoryController"

                                $.ajax({
                                    method: "POST",
                                    url: get_url,
                                    data: $('#advisoryFormData').serialize(),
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

                    }
                }
            })
        });

        this.on("sending", function (data, xhr, formData) {
            formData.append("_token", $("[name=_token]").val());
            formData.append("user_id", $("#user_id").val());
            formData.append("description", $('#description').val());
            formData.append("add_announcement", $('#add_announcement').val())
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

$('.delete-announcement').click(function(){

    Swal.fire({
        icon: 'question',
        title: 'Do you want to delete post?',
        text: 'Your\'re about to delete data.',
        showCancelButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
        allowOutsideClick: false,
    }).then((confirm) => {

        if (confirm.isConfirmed) {

            var get_url = "app/AdvisoryController"

            $.ajax({
                method: "POST",
                url: get_url,
                data: {
                    delete_announcement : $(this).attr('id'),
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
</script>