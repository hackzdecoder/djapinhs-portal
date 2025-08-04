<?php

require('databases/config/db.config.php');

include('header.php');

?>
<div class="wrapper p-5">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="text-uppercase">Alumni Request Form</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index">Login</a></li>
                        <li class="breadcrumb-item active">Alumni Request Form</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main Content Here -->
    <section class="content">
        <div class="container-fluid">
            <div class="row card p-3">
                <div class="col-12">
                    <form method="POST" id="alumniform">
                        <div class="row">
                            <div class="col-12 col-sm-4" hidden>
                                <div class="form-group">
                                    <input type="text" class="form-control" value="1" id="alumni_request_form" name="alumni_request_form" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Last Name</label>
                                    <label class="text-sm text-danger error" for="last_name"></label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>First Name</label></small>
                                    <label class="text-sm text-danger error" for="first_name"></label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Middle Name</label></small>
                                    <label class="text-sm text-danger error" for="middle_name"></label>
                                    <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Middle Name" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Email Address</label></small>
                                    <label class="text-sm text-danger error" for="email_address"></label>
                                    <input type="email" class="form-control" id="email_address" name="email_address" placeholder="Email Address" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Year Graduated</label></small>
                                    <label class="text-sm text-danger error" for="year_graduated"></label>
                                    <input type="text" class="form-control" id="year_graduated" name="year_graduated" placeholder="Year Graduated" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-12">
                                <div class="form-group">
                                    <hr />
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Appointment Date</label></small>
                                    <label class="text-sm text-danger error" for="appointment_date"></label>
                                    <input type="date" class="form-control" id="appointment_date" name="appointment_date" placeholder="Year Graduated" />
                                </div>
                            </div>
                            <div class="col-12 col-sm-8">
                                <div class="row">
                                    <div class="col-12 col-sm-12">
                                        <label>Request</label>
                                        <label class="text-sm text-danger error" for="requestAlumni[]"></label>
                                        <div class="row">
                                            <div class="custom-control custom-checkbox ml-4">
                                                <input type="checkbox" class="custom-control-input" id="form_one_three_seven" name="requestAlumni[]" value="Form 137" />
                                                <label for="form_one_three_seven" class="custom-control-label">Form 137</label>
                                            </div>
                                            <div class="custom-control custom-checkbox ml-4">
                                                <input type="checkbox" class="custom-control-input" id="form_one_three_eight" name="requestAlumni[]" value="Form 138" />
                                                <label for="form_one_three_eight" class="custom-control-label">Form 138</label>
                                            </div>
                                            <div class="custom-control custom-checkbox ml-4">
                                                <input type="checkbox" class="custom-control-input" id="good_moral" name="requestAlumni[]" value="Good Moral" />
                                                <label for="good_moral" class="custom-control-label">Good Moral</label>
                                            </div>
                                            <div class="custom-control custom-checkbox ml-4">
                                                <input type="checkbox" class="custom-control-input" id="specify_others" name="requestAlumni[]" value="Specify Others" />
                                                <label for="specify_others" class="custom-control-label">Specify Others</label>
                                            </div>
                                            <div class="form-group col-sm-5 ml-4 row" id="if_others_specify">
                                                <label class="text-sm text-danger error" for="if_others_specify"></label>
                                                <input type="text" class="form-control" id="if_others_specify" name="if_others_specify" placeholder="If others, please specify" />
                                            </div>
                                            <div class="col-12 col-sm-6" hidden>
                                                <div class="form-group">
                                                    <textarea class="form-control" class="custom-control-input" id="requests_forms" name="requests_forms"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="row pb-2">
                                    <div class="col-12 col-sm-12">
                                        <button type="submit" class="btn btn-primary float-right" id="submit_alumni_request"><i class="fas fa-check mr-2"></i> Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('footer.php'); ?>

<script>

    $(document).ready(function() {

        var selectedRequirements = [];

        $('input[name="requestAlumni[]"]').change(function() {

            if (this.checked) {

                selectedRequirements.push(this.value);
            } else {

                var index = selectedRequirements.indexOf(this.value);
                if (index !== -1) {
                    selectedRequirements.splice(index, 1);
                }
            }

            $('#requests_forms').val(selectedRequirements.join(', '));
        });
    });

    $('#if_others_specify').hide();

    $('#specify_others').click(function(){
        if ($(this).prop('checked')) {

            $('#if_others_specify').show();
            
        } else {

            $('#if_others_specify').hide();
            
        }
    })

    $('#alumniform').validate({
        rules: {
            last_name: 'required',
            first_name: 'required',
            middle_name: 'required',
            email_address: {
                required: true,
                email: true
            },
            year_graduated: 'required',
            appointment_date: 'required',
            "requestAlumni[]": "required",
            if_others_specify: "required"
        },
        messages: {
            last_name: '* Field is required',
            first_name: '* Field is required',
            middle_name: '* Field is required',
            email_address: {
                required: "* Field is required",
                email: "Please enter a valid email address"
            },
            year_graduated: '* Field is required',
            appointment_date: '* Field is required',
            "requestAlumni[]": "* Least select one item",
            if_others_specify: "* Field is required"
        },
        submitHandler: function() {

            Swal.fire({
                icon: 'question',
                title: 'Do you want to submit requests?',
                text: 'Your\'re about to submit a data, please check your details',
                showCancelButton: true,
                confirmButtonText: 'Confirm',
                cancelButtonText: 'Cancel',
                allowOutsideClick: false,
            }).then((confirmed) => {

                if (confirmed.isConfirmed) {

                    var get_url = "app/SubmitAlumniRequestController"

                    $.ajax({
                        type: "POST",
                        url: get_url,
                        data: $('#alumniform').serialize(),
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
                    
                } else {

                    

                }

            })

        }
    })
</script>