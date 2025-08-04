<?php

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    require('app/OverallEnrolleeController.php');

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
                            <h1 class="text-uppercase">New Enrollee</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index">Home</a></li>
                                <li class="breadcrumb-item">Enrollees</li>
                                <li class="breadcrumb-item active">Add New</li>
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
                                    <h3 class="card-title">Enrollee Form</h3>
                                </div>
                                <div class="card-body">
                                    <form method="POST" id="enrolleeForm">
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label>School Year : </label>
                                                    <div class="row">
                                                        <div class="col-12 col-sm-4" hidden>
                                                            <div class="form-group">
                                                                <input type="text" value="1" class="form-control bg-transparent" id="enrollee_form_data" name="enrollee_form_data" readOnly/>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group">
                                                                <input type="text" class="form-control bg-transparent" id="start_year" name="start_year" readOnly/>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-4">
                                                            <div class="form-group">
                                                                <input type="text" class="form-control bg-transparent" id="end_year" name="end_year" readOnly/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <label>Grade Level to enroll : </label>
                                                    <label class="text-sm text-danger error" for="grade_lvl"></label>
                                                    <div class="row">
                                                        <div class="col-12 col-sm-8">
                                                            <!-- <input type="number" class="form-control" id="grade_lvl" name="grade_lvl" placeholder="Grade Level"/> -->
                                                            <select class="form-control custom-select" id="grade_lvl" name="grade_lvl">
                                                                <option value="">--Select Grade--</option>
                                                                <option value="G - VII">G - VII</option>
                                                                <option value="G - VIII">G - VIII</option>
                                                                <option value="G - IX">G - IX</option>
                                                                <option value="G - X">G - X</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="row">
                                                    <div class="col-12 col-sm-6">
                                                        <label>Returning (Balik Aral)</label>
                                                        <div class="row">
                                                            <div class="custom-control custom-radio ml-3">
                                                                <input type="radio" class="custom-control-input" id="returningYes" name="returning" value="Yes"/>
                                                                <label for="returningYes" class="custom-control-label">Yes</label>
                                                            </div>
                                                            <div class="custom-control custom-radio ml-3">
                                                                <input type="radio" class="custom-control-input" id="returningNo" name="returning" value="No" checked/>
                                                                <label for="returningNo" class="custom-control-label">No</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-12 font-italic">
                                                <label>Print legibly all information required in CAPITAL letters. Submit accomplished form to the Person-In-charge / Class Adviser. Use black or blue pen only</label>
                                            </div>
                                        </div>
                                        <div class="row p-4">
                                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                                <h5><b>Learner Information</b></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label>PSA Birth Certificate No. <small><b>(If available upon Registration)</b></small></label>
                                                    <input type="text" class="form-control" id="psa_no" name="psa_no" placeholder="PSA Birth Certificate No."/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label>Learner Reference No.</label> <small><b>(This will serve as default password)</b></small>
                                                    <label class="text-sm text-danger error" for="learner_ref_no"></label>
                                                    <input type="number" class="form-control" id="learner_ref_no" name="learner_ref_no" placeholder="Learner Reference No."/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label>Last Name</label>
                                                    <label class="text-sm text-danger error" for="last_name"></label>
                                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label>First Name</label>
                                                    <label class="text-sm text-danger error" for="first_name"></label>
                                                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label>Middle Name</label>
                                                    <label class="text-sm text-danger error" for="middle_name"></label>
                                                    <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Middle Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Extension Name e.g. Jr., <small><b>(If applicable)</b></small></label>
                                                    <input type="text" class="form-control" id="extension_name" name="extension_name" placeholder="Extension Name e.g. Jr., III"/>                                                    
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Birthdate</label>
                                                    <label class="text-sm text-danger error" for="birthdate"></label>
                                                    <input type="date" class="form-control" id="birthdate" name="birthdate"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label>Place of Birth</label>
                                                    <label class="text-sm text-danger error" for="place_of_birth"></label>
                                                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" placeholder="Place of Birth"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Age</label>
                                                    <input type="text" class="form-control bg-transparent" id="age" name="age" placeholder="Age" readOnly/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Mother Tongue</label>
                                                    <input type="text" class="form-control" id="mother_tongue" name="mother_tongue" placeholder="Mother Tongue"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label>Gender</label>
                                                    <div class="row">
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="male" name="gender" value="male" checked/>
                                                            <label for="male" class="custom-control-label">Male</label>
                                                        </div>
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="female" name="gender" value="female"/>
                                                            <label for="female" class="custom-control-label">Female</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label>Email Address</label>
                                                    <label class="text-sm text-danger error" for="email_address"></label>
                                                    <input type="email" class="form-control bg-transparent" id="email_address" name="email_address" placeholder="Email Address" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-12">
                                                <div class="form-group">
                                                    <hr/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label>Belonging to any Indigenous People (IP) Community Indigenous Cultural Community</label>
                                                    <div class="row">
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="yesWithIP" name="isWithIB" value="Yes"/>
                                                            <label for="yesWithIP" class="custom-control-label">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="noIP" name="isWithIB" value="No" checked/>
                                                            <label for="noIP" class="custom-control-label">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" id="show_ip_other_specify" hidden>
                                                    <label>If YES, please specify</label>
                                                    <label class="text-sm text-danger error" for="ip_other_specify"></label>
                                                    <input type="text" class="form-control" id="ip_other_specify" name="ip_other_specify" placeholder="If other please specify"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label>Is your family a benefeciary of 4ps?</label>
                                                    <div class="row">
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="yesWithFourPS" name="isFourPS" value="Yes"/>
                                                            <label for="yesWithFourPS" class="custom-control-label">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="noFourPS" name="isFourPS" value="No" checked/>
                                                            <label for="noFourPS" class="custom-control-label">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group mt-n2" id="show_household_id_no" hidden>
                                                    <label>If YES, fillup the 4Ps Household ID Number below</label>
                                                    <label class="text-sm text-danger error" for="household_id_no"></label>
                                                    <input type="text" class="form-control" id="household_id_no" name="household_id_no" placeholder="4Ps Household ID Number"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-12">
                                                <div class="form-group">
                                                    <hr/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Is the child a Learner with Disability?</label>
                                                    <div class="row">
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="yesWithDisability" name="isWithDisability" value="Yes"/>
                                                            <label for="yesWithDisability" class="custom-control-label">Yes</label>
                                                        </div>
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="noDisability" name="isWithDisability" value="No" checked/>
                                                            <label for="noDisability" class="custom-control-label">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-12" id="specify_disability" hidden>
                                                <div class="form-group">
                                                    <label>If YES please specify the type of disability</label>
                                                    <label class="text-sm text-danger error" for="specifyDisability[]"></label>
                                                        <div class="custom-control custom-checkbox ml-3" hidden>
                                                            <textarea type="text" class="form-control bg-transparent" id="disabilitiesCollected" name="disabilitiesCollected" rows="10"></textarea>
                                                        </div>
                                                    <div class="row mb-2">
                                                        <div class="custom-control custom-checkbox ml-3">
                                                            <input type="checkbox" class="custom-control-input" id="visualImpairment" name="specifyDisability[]" value="Visual Impairment"/>
                                                            <label for="visualImpairment" class="custom-control-label">Visual Impairment</label>
                                                        </div>
                                                    </div>
                                                    <div class="row ml-2">
                                                        <div class="col-12 col-sm-3">
                                                            <div class="form-group" id="visual_impairment" hidden>
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="blind" name="specifyDisability[]" value="Blind"/>
                                                                    <label for="blind" class="custom-control-label">a. Blind</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="lowVision" name="specifyDisability[]" value="Low Vision"/>
                                                                    <label for="lowVision" class="custom-control-label">b. Low Vision</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-3">
                                                            <div class="form-group">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="hearingImpairment" name="specifyDisability[]" value="Hearing Impairment"/>
                                                                    <label for="hearingImpairment" class="custom-control-label">Hearing Impairment</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="autismSpectrumDisorder" name="specifyDisability[]" value="Autism Spectrum Disorder"/>
                                                                    <label for="autismSpectrumDisorder" class="custom-control-label">Autism Spectrum Disorder</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="speechLangDisorder" name="specifyDisability[]" value="Speech / Language Disorder"/>
                                                                    <label for="speechLangDisorder" class="custom-control-label">Speech / Language Disorder</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-3">
                                                            <div class="form-group">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="learningDisability" name="specifyDisability[]" value="Learning Disability"/>
                                                                    <label for="learningDisability" class="custom-control-label">Learning Disability</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="emotionlBehaveDisorder" name="specifyDisability[]" value="Emotional / Behavioral Disorder"/>
                                                                    <label for="emotionlBehaveDisorder" class="custom-control-label">Emotional / Behavioral Disorder</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="celebralPalsy" name="specifyDisability[]" value="Celebral Palsy"/>
                                                                    <label for="celebralPalsy" class="custom-control-label">Celebral Palsy</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-3">
                                                            <div class="form-group">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="intellectualDisability" name="specifyDisability[]" value="Learning Disability"/>
                                                                    <label for="intellectualDisability" class="custom-control-label">Intellectual Disability</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="physicalHandicap" name="specifyDisability[]" value="Emotional / Behavioral Disorder"/>
                                                                    <label for="physicalHandicap" class="custom-control-label">Orthopedic / Physical Handicap</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox mb-2">
                                                                    <input type="checkbox" class="custom-control-input" id="chronicDisease" name="specifyDisability[]" value="Special Health Problem / Chronic Disease"/>
                                                                    <label for="chronicDisease" class="custom-control-label">Special Health Problem / Chronic Disease</label>
                                                                </div>
                                                                <div class="form-group ml-4" id="withChronicDisease" hidden>
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input type="checkbox" class="custom-control-input" id="cancer" name="specifyDisability[]" value="Cancer"/>
                                                                        <label for="cancer" class="custom-control-label">a. Cancer</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-2">
                                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                                <h5><b>Current Address</b></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>House No.</label>
                                                    <label class="text-sm text-danger error" for="curr_house_no"></label>
                                                    <input type="text" class="form-control" id="curr_house_no" name="curr_house_no" placeholder="House No."/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label>Sitio / Street Name</label>
                                                    <label class="text-sm text-danger error" for="curr_sitio_street"></label>
                                                    <input type="text" class="form-control" id="curr_sitio_street" name="curr_sitio_street" placeholder="Sitio / Street Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label>Barangay</label>
                                                    <label class="text-sm text-danger error" for="curr_barangay"></label>
                                                    <input type="text" class="form-control" id="curr_barangay" name="curr_barangay" placeholder="Barangay"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label>Municipality</label>
                                                    <label class="text-sm text-danger error" for="curr_municipality"></label>
                                                    <input type="text" class="form-control" id="curr_municipality" name="curr_municipality" placeholder="Municipality"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Province</label>
                                                    <label class="text-sm text-danger error" for="curr_province"></label>
                                                    <input type="text" class="form-control" id="curr_province" name="curr_province" placeholder="Province"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Country</label>
                                                    <label class="text-sm text-danger error" for="curr_country"></label>
                                                    <input type="text" class="form-control" id="curr_country" name="curr_country" placeholder="Country"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label>Zip Code</label>
                                                    <label class="text-sm text-danger error" for="curr_zip_code"></label>
                                                    <input type="number" class="form-control" id="curr_zip_code" name="curr_zip_code" placeholder="Zip Code"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-2">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="check_same_as_address" name="check_same_as_address"/>
                                                        <label for="check_same_as_address" class="custom-control-label">Same as current address</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-2">
                                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                                <h5><b>Permanent Address</b></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>House No. / Street</label>
                                                    <label class="text-sm text-danger error" for="perm_house_no"></label>
                                                    <input type="text" class="form-control" id="perm_house_no" name="perm_house_no" placeholder="House No."/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label>Street Name</label>
                                                    <label class="text-sm text-danger error" for="perm_sitio_street"></label>
                                                    <input type="text" class="form-control" id="perm_sitio_street" name="perm_sitio_street" placeholder="Sitio / Street Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-5">
                                                <div class="form-group">
                                                    <label>Barangay</label>
                                                    <label class="text-sm text-danger error" for="perm_barangay"></label>
                                                    <input type="text" class="form-control" id="perm_barangay" name="perm_barangay" placeholder="Barangay"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="form-group">
                                                    <label>Municipality</label>
                                                    <label class="text-sm text-danger error" for="perm_municipality"></label>
                                                    <input type="text" class="form-control" id="perm_municipality" name="perm_municipality" placeholder="Municipality"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Province</label>
                                                    <label class="text-sm text-danger error" for="perm_province"></label>
                                                    <input type="text" class="form-control" id="perm_province" name="perm_province" placeholder="Province"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Country</label>
                                                    <label class="text-sm text-danger error" for="perm_country"></label>
                                                    <input type="text" class="form-control" id="perm_country" name="perm_country" placeholder="Country"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-2">
                                                <div class="form-group">
                                                    <label>Zip Code</label>
                                                    <label class="text-sm text-danger error" for="perm_zip_code"></label>
                                                    <input type="number" class="form-control" id="perm_zip_code" name="perm_zip_code" placeholder="Zip Code"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-2">
                                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                                <h5><b>Parents Guardian Information</b></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-12 text-uppercase font-bold">
                                                <h6><b>Father's Name</b></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Last Name</label>
                                                    <label class="text-sm text-danger error" for="father_lastname"></label>
                                                    <input type="text" class="form-control" id="father_lastname" name="father_lastname" placeholder="Last Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>First Name</label>
                                                    <label class="text-sm text-danger error" for="father_firstname"></label>
                                                    <input type="text" class="form-control" id="father_firstname" name="father_firstname" placeholder="First Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Middle Name</label>
                                                    <label class="text-sm text-danger error" for="father_middlename"></label>
                                                    <input type="text" class="form-control" id="father_middlename" name="father_middlename" placeholder="Middle Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Contact No.</label>
                                                    <label class="text-sm text-danger error" for="father_contact"></label>
                                                    <input type="number" class="form-control" id="father_contact" name="father_contact" placeholder="Contact No."/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12 col-sm-12 text-uppercase font-bold">
                                                <h6><b>Mother's Maiden Name</b></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Last Name</label>
                                                    <label class="text-sm text-danger error" for="mother_lastname"></label>
                                                    <input type="text" class="form-control" id="mother_lastname" name="mother_lastname" placeholder="Last Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>First Name</label>
                                                    <label class="text-sm text-danger error" for="mother_firstname"></label>
                                                    <input type="text" class="form-control" id="mother_firstname" name="mother_firstname" placeholder="First Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Middle Name</label>
                                                    <label class="text-sm text-danger error" for="mother_middlename"></label>
                                                    <input type="text" class="form-control" id="mother_middlename" name="mother_middlename" placeholder="Middle Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Contact No.</label>
                                                    <label class="text-sm text-danger error" for="mother_contact"></label>
                                                    <input type="number" class="form-control" id="mother_contact" name="mother_contact" placeholder="Contact No."/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12 col-sm-12 text-uppercase font-bold">
                                                <h6><b>Legal Guardian's Name</b></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Last Name</label>
                                                    <label class="text-sm text-danger error" for="legal_guardian_lastname"></label>
                                                    <input type="text" class="form-control" id="legal_guardian_lastname" name="legal_guardian_lastname" placeholder="Last Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>First Name</label>
                                                    <label class="text-sm text-danger error" for="legal_guardian_firstname"></label>
                                                    <input type="text" class="form-control" id="legal_guardian_firstname" name="legal_guardian_firstname" placeholder="First Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Middle Name</label>
                                                    <label class="text-sm text-danger error" for="legal_guardian_middlename"></label>
                                                    <input type="text" class="form-control" id="legal_guardian_middlename" name="legal_guardian_middlename" placeholder="Middle Name"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-3">
                                                <div class="form-group">
                                                    <label>Contact No.</label>
                                                    <label class="text-sm text-danger error" for="legal_guardian_contact"></label>
                                                    <input type="number" class="form-control" id="legal_guardian_contact" name="legal_guardian_contact" placeholder="Contact No." maxlength="11"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="returning_student" hidden>
                                            <div class="row p-2">
                                                <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                                    <h5><b>For Returning Learner (Balik-Aral) and those Who will (Transfer / Move In)</b></h6>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group">
                                                        <label>Last Grade Completed</label>
                                                        <label class="text-sm text-danger error" for="last_grade_completed"></label>
                                                        <input type="text" class="form-control" id="last_grade_completed" name="last_grade_completed" placeholder="Last Grade Completed"/>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group">
                                                        <label>Last School Year Completed</label>
                                                        <label class="text-sm text-danger error" for="last_sy_completed"></label>
                                                        <input type="text" class="form-control" id="last_sy_completed" name="last_sy_completed" placeholder="Last School Year Completed"/>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group">
                                                        <label>Last School Attended</label>
                                                        <label class="text-sm text-danger error" for="last_school_attended"></label>
                                                        <input type="text" class="form-control" id="last_school_attended" name="last_school_attended" placeholder="Last School Attended"/>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group">
                                                        <label>School ID</label>
                                                        <label class="text-sm text-danger error" for="school_id"></label>
                                                        <input type="number" class="form-control" id="school_id" name="school_id" placeholder="School ID"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-2">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="check_if_senior_hs" name="check_if_senior_hs"/>
                                                        <label for="check_if_senior_hs" class="custom-control-label">Check if Senior High School Student</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="if_senior_hs" hidden>
                                            <div class="row p-2">
                                                <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                                    <h5><b>For Learners in Senior High School</b></h6>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 col-sm-6">
                                                    <label>Semester</label>
                                                    <div class="row">
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="firstSem" name="selectSemester" value="1" checked/>
                                                            <label for="firstSem" class="custom-control-label">First Semester</label>
                                                        </div>
                                                        <div class="custom-control custom-radio ml-3">
                                                            <input type="radio" class="custom-control-input" id="secondSem" name="selectSemester" value="2"/>
                                                            <label for="secondSem" class="custom-control-label">Second Semester</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group">
                                                        <label>Track</label>
                                                        <label class="text-sm text-danger error" for="track"></label>
                                                        <input type="text" class="form-control" id="track" name="track" placeholder="Track"/>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Strand</label>
                                                        <label class="text-sm text-danger error" for="strand"></label>
                                                        <input type="text" class="form-control" id="strand" name="strand" placeholder="Strand"/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-2">
                                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                                <h6><b>If school will implement other distance learning modalities aside from face-to-face instruction, what would you prefer for your child?</b></h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-12">
                                                <div class="form-group">
                                                    <label>Choose all that apply</label>
                                                    <div class="row ml-2">
                                                        <div class="col-12 col-sm-12" id="modalities" hidden>
                                                            <div class="form-group">
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <textarea type="text" class="form-control bg-transparent" id="mode_of_learning" name="mode_of_learning" rows="10"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-3">
                                                            <div class="form-group">
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="modular_print" name="modeOfLearning[]" value="Modular (Print)"/>
                                                                    <label for="modular_print" class="custom-control-label">Modular (Print)</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="modular_digital" name="modeOfLearning[]" value="Modular (Digital)"/>
                                                                    <label for="modular_digital" class="custom-control-label">Modular (Digital)</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-3">
                                                            <div class="form-group">
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="online" name="modeOfLearning[]" value="Online"/>
                                                                    <label for="online" class="custom-control-label">Online</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="educational_tv" name="modeOfLearning[]" value="Educational Television"/>
                                                                    <label for="educational_tv" class="custom-control-label">Educational Television</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-3">
                                                            <div class="form-group">
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="radio_base_instruction" name="modeOfLearning[]" value="Radio-Base Instruction"/>
                                                                    <label for="radio_base_instruction" class="custom-control-label">Radio-Base Instruction</label>
                                                                </div>
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="home_schooling" name="modeOfLearning[]" value="Home Schooling"/>
                                                                    <label for="home_schooling" class="custom-control-label">Home Schooling</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-3">
                                                            <div class="form-group">
                                                                <div class="custom-control custom-checkbox ml-4">
                                                                    <input type="checkbox" class="custom-control-input" id="blended" name="modeOfLearning[]" value="Blended"/>
                                                                    <label for="blended" class="custom-control-label">Blended</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="row p-5">
                                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-3">
                                                <h6><b>I hereby certify that the above information given are true and correct of the best of my knowledge and I allow the Department of Education to use my child's details to create and/or update his/her learner profile in the Learning Information System. The information herein shall be treated as confidential in compliance with the Data Privacy Act of 2012.</b></h6>
                                            </div>
                                        </div> -->
                                        <!-- <div class="row">
                                            <div class="col-12 col-sm-6 mt-5">
                                                <div class="row">
                                                    <div class="col-12 col-sm-12">
                                                        <hr/>
                                                    </div>
                                                    <div class="col-12 col-sm-12 text-center">
                                                        <label>Signature Over Printed Name of Parents / Guardian</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 mt-5">
                                                <div class="row">
                                                    <div class="col-12 col-sm-12">
                                                        <hr/>
                                                    </div>
                                                    <div class="col-12 col-sm-12 text-center">
                                                        <label>Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                        <div class="row">
                                            <div class="col-12 col-sm-12">
                                                <button type="submit" class="btn btn-success float-right" id="save-enrollee"><i class="fas fa-check"></i> Save Enrollee</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

<?php include('footer.php'); ?>

<script>
  $(function () {

    const getCurrentSchoolYear = () => {

        const today = new Date();
        const currentMonth = today.getMonth() + 1
        const currentYear = today.getFullYear()

        const schoolYearStartMonth = 9;

        $('#start_year').val(`${currentYear}`)
        $('#end_year').val(`${currentYear + 1}`)

    }

    const schoolYear = getCurrentSchoolYear()
    
    const returningYes = document.getElementById("returningYes")
    const returningNo = document.getElementById("returningNo")

    returningYes.addEventListener("change", function () {
        if (returningYes.checked) {
            $('#returning_student').attr('hidden', false)
        }
    })

    returningNo.addEventListener("change", function () {
        if (returningNo.checked) {
            $('#returning_student').attr('hidden', true)
        }
    })
    
    const birthdateInput = document.getElementById("birthdate")
    const ageInput = document.getElementById("age")
    
    birthdateInput.addEventListener("change", function () {
        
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

    yesWithIP.addEventListener("change", function () {
        if (yesWithIP.checked) {
            $('#show_ip_other_specify').attr('hidden', false)
        }
    })

    noIP.addEventListener("change", function () {
        if (noIP.checked) {
            $('#show_ip_other_specify').attr('hidden', true)
        }
    })

    // Check if Four P's member

    const yesWithFourPS = document.getElementById("yesWithFourPS")
    const noFourPS = document.getElementById("noFourPS");

    yesWithFourPS.addEventListener("change", function () {
        if (yesWithFourPS.checked) {
            $('#show_household_id_no').attr('hidden', false)
        }
    })

    noFourPS.addEventListener("change", function () {
        if (noFourPS.checked) {
            $('#show_household_id_no').attr('hidden', true)
        }
    })

    // Check Student with disabilities

    const yesWithDisability = document.getElementById("yesWithDisability")
    const noDisability = document.getElementById("noDisability")

    yesWithDisability.addEventListener("change", function () {
        if (yesWithDisability.checked) {
            $('#specify_disability').attr('hidden', false)
        }
    })

    noDisability.addEventListener("change", function () {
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

    visualImpairment.addEventListener("click", function () {
        if (visualImpairment.checked) {
            $('#visual_impairment').attr('hidden', false)
        } else {
            $('#visual_impairment').attr('hidden', true)
        }
    })

    const chronicDisease = document.getElementById("chronicDisease")

    chronicDisease.addEventListener("click", function () {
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

    $("#enrolleeForm").validate({
        rules: {
            learner_ref_no: {
                required : true,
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
                required : true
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
            learner_ref_no: "* Field is required",
            learner_ref_no: {
                required : "* Field is required",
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
        submitHandler: function (form) {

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
                        data: $('#enrolleeForm').serialize(),
                        dataType : 'json',
                        cache: false,
                        success: function (response) {
                            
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
                        error: function (error) {
                            console.error('Error encountered...')
                        }
                    })
                    
                }
            })
        }
    })

  })
</script>