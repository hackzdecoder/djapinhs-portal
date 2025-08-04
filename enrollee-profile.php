<?php

    session_start();

    require('databases/config/db.config.php');
    require('app/StudentGradesController.php');
    require('app/OverallEnrolleeController.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");
    }

    if ((empty($_GET['enrollee_id'])) || empty($_GET['enrollee_user_id'])) {

        ?><script>window.location.href = "enrollees";</script><?php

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
                        <h1 class="text-uppercase"><?php $_SESSION['role'] == 0 ? print 'Enrollee Profile' : print 'Student Profile' ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="index">Home</a></li>
                            <li class="breadcrumb-item">Enrollees</li>
                            <li class="breadcrumb-item active">Enrollee Profile</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- Main Content Here -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <?php $profile->enrollee_profile() ?>
                </div>
                <!-- /.row -->
            </div>
        </section>
    </div>
</div>

<form method="POST" id="addGradeForm">
    <div class="modal fade" id="add-grade-modal" data-keyboard="false" data-backdrop="static">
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
                        <div class="col-12 col-sm-12" hidden>
                            <div class="form-group">
                                <input type="text" class="form-control" value="<?php echo $student_grades->generate_teacher_id(); ?>" id="teacher_id" name="teacher_id" />
                                <input type="text" class="form-control" id="grade_form" name="grade_form" />
                                <input type="text" class="form-control" id="subject_id" name="subject_id" />
                                <input type="text" class="form-control" value="<?php echo $_GET['enrollee_id'] ?>" id="enrollee_id" name="enrollee_id" />
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" class="form-control bg-transparent" id="subject_description" name="subject_description" readOnly />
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
                                <input type="number" class="form-control" value="" id="subject_grade" name="subject_grade" placeholder="Subject Grade" />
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

<?php
include('footer.php');
$profile->edit_personal_details();
?>

<script>
    
    $(function() {

        <?php

            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1) {

                ?>

                    $("#__lists_of_subjects").DataTable({
                        "responsive": false,
                        "lengthChange": false,
                        "autoWidth": false,
                        "sorting": false,
                        "ordering": false,
                        "searching": true,
                        "pageLength": 8,
                    })
                    $("#__lists_of_grades").DataTable({
                        "responsive": false,
                        "lengthChange": false,
                        "autoWidth": false,
                        "sorting": false,
                        "ordering": false,
                        "searching": true,
                        "pageLength": 8,
                    })

                <?php

            } else {

                ?>

                    $("#__lists_of_subjects").DataTable({
                        "responsive": false,
                        "lengthChange": false,
                        "autoWidth": false,
                        "sorting": false,
                        "ordering": false,
                        "searching": false,
                        "pageLength": 8,
                    })
                    $("#__lists_of_grades").DataTable({
                        "responsive": false,
                        "lengthChange": false,
                        "autoWidth": false,
                        "sorting": false,
                        "ordering": false,
                        "searching": false,
                        "pageLength": 8,
                    })

                <?php
                
            }

        ?>

        $('#add-new-enrollee').click(function() {
            window.location = "new-enrollee-form"
        })

        const returningYes = document.getElementById("returningYes")
        const returningNo = document.getElementById("returningNo")

        returningYes.addEventListener("change", function() {
            if (returningYes.checked) {
                $('#returning_student').attr('hidden', false)
            }
        })

        returningNo.addEventListener("change", function() {
            if (returningNo.checked) {
                $('#returning_student').attr('hidden', true)
            }
        })

        const birthdateInput = document.getElementById("birthdate")
        const ageInput = document.getElementById("age")

        birthdateInput.addEventListener("change", function() {

            const selectedDate = new Date(this.value);
            const today = new Date()

            let age = today.getFullYear() - selectedDate.getFullYear()

            if (today.getMonth() < selectedDate.getMonth() || (today.getMonth() === selectedDate.getMonth() && today.getDate() < selectedDate.getDate())) {
                age--;
            }

            ageInput.value = age

        })

        // Check if indigenous

        const yesWithIP = document.getElementById("yesWithIP")
        const noIP = document.getElementById("noIP");

        yesWithIP.addEventListener("change", function() {
            if (yesWithIP.checked) {
                $('#show_ip_other_specify').attr('hidden', false)
            }
        })

        noIP.addEventListener("change", function() {
            if (noIP.checked) {
                $('#show_ip_other_specify').attr('hidden', true)
            }
        })

        // Check if Four P's member

        const yesWithFourPS = document.getElementById("yesWithFourPS")
        const noFourPS = document.getElementById("noFourPS");

        yesWithFourPS.addEventListener("change", function() {
            if (yesWithFourPS.checked) {
                $('#show_household_id_no').attr('hidden', false)
            }
        })

        noFourPS.addEventListener("change", function() {
            if (noFourPS.checked) {
                $('#show_household_id_no').attr('hidden', true)
            }
        })

        // Check Student with disabilities

        const yesWithDisability = document.getElementById("yesWithDisability")
        const noDisability = document.getElementById("noDisability")

        yesWithDisability.addEventListener("change", function() {
            if (yesWithDisability.checked) {
                $('#specify_disability').attr('hidden', false)
            }
        })

        noDisability.addEventListener("change", function() {
            if (noDisability.checked) {
                $('#specify_disability').attr('hidden', true)
            }
        })

        $("input[name='specifyDisability[]']").change(function() {
            var selectedDisability = $("input[name='specifyDisability[]']:checked")

            var disabilitiesCollected = $("#disabilitiesCollected")

            disabilitiesCollected.val("")

            selectedDisability.each(function() {

                disabilitiesCollected.val(disabilitiesCollected.val() + $(this).val() + ', \n')

            })

        })

        var selectDisability = document.querySelectorAll('input[name="specifyDisability[]"]')

        selectDisability.forEach(function(selectedDisability) {

            selectedDisability.addEventListener('change', function() {
                var selectedDisabilities = document.querySelectorAll('input[name="specifyDisability[]"]:checked')

                var disabilitiesCollected = document.getElementById('disabilitiesCollected')

                disabilitiesCollected.value = ''

                selectedDisabilities.forEach(function(selectedCheckbox) {

                    disabilitiesCollected.value += selectedCheckbox.value + ', '

                })

            })

        })

        const visualImpairment = document.getElementById("visualImpairment")

        visualImpairment.addEventListener("click", function() {
            if (visualImpairment.checked) {
                $('#visual_impairment').attr('hidden', false)
            } else {
                $('#visual_impairment').attr('hidden', true)
            }
        })

        const chronicDisease = document.getElementById("chronicDisease")

        chronicDisease.addEventListener("click", function() {
            if (chronicDisease.checked) {
                $('#withChronicDisease').attr('hidden', false)
            } else {
                $('#withChronicDisease').attr('hidden', true)
            }
        })

        // if Senior Hign School Student

        const check_if_senior_hs = document.getElementById("check_if_senior_hs")

        check_if_senior_hs.addEventListener("change", function() {
            if (check_if_senior_hs.checked) {
                $('#if_senior_hs').attr('hidden', false)
                $('#check_if_senior_hs').val("Yes")
            } else {
                $('#if_senior_hs').attr('hidden', true)
                $('#check_if_senior_hs').val("No")
            }
        })

        // Mode of Learning

        $("input[name='modeOfLearning[]']").change(function() {

            var selectedModality = $("input[name='modeOfLearning[]']:checked")

            var mode_of_learning = $("#mode_of_learning")

            mode_of_learning.val("")

            selectedModality.each(function() {

                mode_of_learning.val(mode_of_learning.val() + $(this).val() + ', ')

            })

        })

        var selectModality = document.querySelectorAll('input[name="modeOfLearning[]"]')

        selectModality.forEach(function(selectedModalities) {

            selectedModalities.addEventListener('change', function() {

                var selectedModality = document.querySelectorAll('input[name="modeOfLearning[]"]:checked')

                var mode_of_learning = document.getElementById('mode_of_learning')

                mode_of_learning.value = ''

                selectedModality.forEach(function(selectedCheckbox) {

                    mode_of_learning.value += selectedCheckbox.value + ', '

                })

            })

        })

        // Check if same address

        const currentAddressFields = [
            curr_house_no,
            curr_sitio_street,
            curr_barangay,
            curr_municipality,
            curr_province,
            curr_country,
            curr_zip_code,
        ];

        const permanentAddressFields = [
            perm_house_no,
            perm_sitio_street,
            perm_barangay,
            perm_municipality,
            perm_province,
            perm_country,
            perm_zip_code,
        ];

        const copyAddressCheckbox = document.getElementById("check_same_as_address")

        function copyAddress() {
            if (copyAddressCheckbox.checked) {
                for (let i = 0; i < currentAddressFields.length; i++) {
                    permanentAddressFields[i].value = currentAddressFields[i].value;
                }
            } else {
                for (let i = 0; i < permanentAddressFields.length; i++) {
                    permanentAddressFields[i].value = "";
                }
            }
        }

        copyAddressCheckbox.addEventListener("change", copyAddress);

        // Enrollee Form Submit

        $("#editEnrolleeForm").validate({
            rules: {
                learner_ref_no: {
                    required: true,
                    number: true,
                },
                last_name: "required",
                first_name: "required",
                // middle_name: "required",
                grade_lvl: "required",
                birthdate: "required",
                place_of_birth: "required",
                email_address: "required",
                ip_other_specify: "required",
                household_id_no: "required",
                "specifyDisability[]": {
                    required: true
                },
                curr_house_no: "required",
                curr_sitio_street: "required",
                curr_barangay: "required",
                curr_municipality: "required",
                curr_province: "required",
                curr_country: "required",
                curr_zip_code: "required",
                perm_house_no: "required",
                perm_sitio_street: "required",
                perm_barangay: "required",
                perm_municipality: "required",
                perm_province: "required",
                perm_country: "required",
                perm_zip_code: "required",
                father_lastname: "required",
                father_firstname: "required",
                father_middlename: "required",
                father_contact: {
                    required: true,
                    minlength: 11,
                    maxlength: 11,
                },
                mother_lastname: "required",
                mother_firstname: "required",
                mother_middlename: "required",
                mother_contact: {
                    required: true,
                    minlength: 11,
                    maxlength: 11,
                },
                legal_guardian_lastname: "required",
                legal_guardian_firstname: "required",
                legal_guardian_middlename: "required",
                legal_guardian_contact: {
                    required: true,
                    minlength: 11,
                    maxlength: 11,
                },
                last_grade_completed: "required",
                last_sy_completed: "required",
                last_school_attended: "required",
                school_id: "required",
            },
            messages: {
                learner_ref_no: {
                    required: "* Field is required",
                    number: "* Any special characters (-/*/&) is invalid",
                },
                last_name: "* Field is required",
                first_name: "* Field is required",
                // middle_name: "* Field is required",
                grade_lvl: "* Field is required",
                birthdate: "* Field is required",
                place_of_birth: "* Field is required",
                email_address: "* Field is required",
                ip_other_specify: "* Please specify details",
                household_id_no: "* Please specify details",
                "specifyDisability[]": "* Please select following details",
                curr_house_no: "* Field is required",
                curr_sitio_street: "* Field is required",
                curr_barangay: "* Field is required",
                curr_municipality: "* Field is required",
                curr_province: "* Field is required",
                curr_country: "* Field is required",
                curr_zip_code: "* Field is required",
                perm_house_no: "* Field is required",
                perm_sitio_street: "* Field is required",
                perm_barangay: "* Field is required",
                perm_municipality: "* Field is required",
                perm_province: "* Field is required",
                perm_country: "* Field is required",
                perm_zip_code: "* Field is required",
                father_lastname: "* Field is required",
                father_firstname: "* Field is required",
                father_middlename: "* Field is required",
                father_contact: {
                    required: "* Field is required",
                    minlength: "11 digits is required",
                    maxlength: "11 digits is required",
                },
                mother_lastname: "* Field is required",
                mother_firstname: "* Field is required",
                mother_middlename: "* Field is required",
                mother_contact: {
                    required: "* Field is required",
                    minlength: "11 digits is required",
                    maxlength: "11 digits is required",
                },
                legal_guardian_lastname: "* Field is required",
                legal_guardian_firstname: "* Field is required",
                legal_guardian_middlename: "* Field is required",
                legal_guardian_contact: {
                    required: "* Field is required",
                    minlength: "11 digits is required",
                    maxlength: "11 digits is required",
                },
                last_grade_completed: "* Field is required",
                last_sy_completed: "* Field is required",
                last_school_attended: "* Field is required",
                school_id: "* Field is required",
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

                        var get_url = "app/EnrollmentController"

                        $.ajax({
                            type: "POST",
                            url: get_url,
                            data: $('#editEnrolleeForm').serialize(),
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

        $('.add-grade').click(function() {

            $('.modal-title').text('Add Grade')

            $('#grade_form').val(0)
            $('#subject_id').val($(this).attr('id'))

            $("#add-grade-modal").modal({
                backdrop: "static",
                keyboard: true,
                show: true,
            })

            var get_url = "app/UploadGradesController"

            $.ajax({
                type: "POST",
                url: get_url,
                data: {
                    add_subject: 1,
                    subject_id: $(this).attr('id'),
                },
                dataType: 'json',
                cache: false,
                success: function(data) {
                    $('#subject_description').val(data.subject_title);
                },
                error: function(error) {
                    console.error('Error encountered...')
                }
            })

        })

        $('#addGradeForm').validate({
            rules: {
                grading_period: 'required',
                subject_grade: 'required',
            },
            messages: {
                grading_period: '* Field is required',
                subject_grade: '* Field is required',
            },
            submitHandler: function() {

                Swal.fire({
                    icon: 'question',
                    title: 'Do you want to save changes?',
                    text: 'Your\'re about to insert a data.',
                    showCancelButton: true,
                    confirmButtonText: 'Confirm',
                    cancelButtonText: 'Cancel',
                    allowOutsideClick: false,
                }).then((confirmed) => {

                    var get_url = "app/UploadGradesController"

                    $.ajax({
                        type: "POST",
                        url: get_url,
                        data: $('#addGradeForm').serialize(),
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

        $('.close').click(function() {

            $('#grade_form').val('')

        })

        // $("#__lists_of_subjects").DataTable({
        //     "responsive": true, "lengthChange": false, "autoWidth": false,
        //     "buttons": [
        //         {
        //             extend: 'print',
        //             text: 'Print',
        //             exportOptions: {
        //                 columns: [1, 2, 3, 4] // Select the columns you want to print (e.g., Column 1 and Column 3)
        //             }
        //         },
        //         {
        //             extend: 'excel',
        //             text: 'Excel',
        //             exportOptions: {
        //                 columns: [1, 2, 3, 4] // Select the columns you want to export (e.g., Column 1 and Column 3)
        //             }
        //         },
        //         {
        //             extend: 'pdf',
        //             text: 'PDF',
        //             exportOptions: {
        //                 columns: [1, 2, 3, 4] // Select the columns you want to export (e.g., Column 1 and Column 3)
        //             }
        //         }
        //     ]
        // }).buttons().container().appendTo('#__lists_of_subjects_wrapper .col-md-6:eq(0)')

    });
</script>