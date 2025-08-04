<?php

class ProfileController extends Database {
    
    public function role(){

        $role = $this->connection->prepare(

            "SELECT role FROM users WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $role->execute();

        $user_role = $role->fetch(PDO::FETCH_ASSOC);

        $role = array(

            0 => 'Admin',
            1 => 'Teacher',
            2 => 'Student',

        );

        echo $role[$user_role['role']];

    }

    public function profile_name(){

        $profile = $this->connection->prepare(

            "SELECT

                users.user_id AS user_id,

                CONCAT(administrators.last_name, ', ', administrators.first_name, ' ', administrators.middle_name) AS admin_name,

                CONCAT(teachers.last_name, ', ', teachers.first_name, ' ', teachers.middle_name) AS teacher_name,

                CONCAT(personal_details.last_name, ', ', personal_details.first_name, ' ', personal_details.middle_name) AS personal_name

            FROM users LEFT JOIN administrators 
            
            ON users.user_id = administrators.user_id

            LEFT JOIN teachers 
            
            ON users.user_id = teachers.user_id

            LEFT JOIN personal_details 
            
            ON users.user_id = personal_details.user_id
            
            WHERE users.user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $profile->execute();

        $profile_name = $profile->fetch(PDO::FETCH_ASSOC);

        echo $profile_name['admin_name'] . $profile_name['teacher_name'] . $profile_name['personal_name'];

    }

    public function profile_img(){

        $profile_img = $this->connection->prepare(

            "SELECT profile_img FROM users WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $profile_img->execute();

        $user_avatar = $profile_img->fetch(PDO::FETCH_ASSOC);

        echo $user_avatar['profile_img'] === null ? 'default_user.png' : $user_avatar['profile_img'];

    }

    public function enrollee_img() {

        $profile_img = $this->connection->prepare(

            "SELECT profile_img FROM users WHERE user_id = '" . $_GET['enrollee_user_id'] . "'"
            
        );

        $profile_img->execute();

        $enrollee_avatar = $profile_img->fetch(PDO::FETCH_ASSOC);

        echo $enrollee_avatar['profile_img'] === null ? 'default_user.png' : $enrollee_avatar['profile_img'];

    }

    public function enrollee_profile() {

        $enrollee = $this->connection->prepare(

            "SELECT enrollees.enrollee_id AS enrollee_id,
                    enrollees.user_id AS user_id,
                    enrollees.lrn_no AS lrn_no,
                    enrollees.created_at AS created_at,
                    personal_details.last_name AS last_name,
                    personal_details.first_name AS first_name,
                    personal_details.middle_name AS middle_name,
                    personal_details.extension_name AS extension_name,
                    personal_details.birthdate AS birthdate,
                    personal_details.place_of_birth AS place_of_birth,
                    personal_details.age AS age,
                    personal_details.mother_tongue AS mother_tongue,
                    personal_details.gender AS gender,
                    current_addresses.curr_house_no AS curr_house_no,
                    current_addresses.curr_sitio_street AS curr_sitio_street,
                    current_addresses.curr_barangay AS curr_barangay,
                    current_addresses.curr_municipality AS curr_municipality,
                    current_addresses.curr_province AS curr_province,
                    current_addresses.curr_zip_code AS curr_zip_code,                    
                    permanent_addresses.perm_house_no AS perm_house_no,
                    permanent_addresses.perm_sitio_street AS perm_sitio_street,
                    permanent_addresses.perm_barangay AS perm_barangay,
                    permanent_addresses.perm_municipality AS perm_municipality,
                    permanent_addresses.perm_province AS perm_province,
                    permanent_addresses.perm_zip_code AS perm_zip_code,
                    students.student_id AS student_id,
                    students.created_at AS issued_date,
                    users.email AS email,
                    users.status AS status,

                    CONCAT(
                        personal_details.last_name, ', ',
                        personal_details.first_name, ' ',
                        personal_details.middle_name, ' ',
                        personal_details.extension_name, ''
                    ) AS fullname

             FROM enrollees

             LEFT JOIN personal_details

             ON enrollees.enrollee_id = personal_details.enrollee_id

             LEFT JOIN current_addresses

             ON enrollees.enrollee_id = current_addresses.enrollee_id

             LEFT JOIN permanent_addresses

             ON enrollees.enrollee_id = permanent_addresses.enrollee_id

             LEFT JOIN students

             ON enrollees.enrollee_id = students.enrollee_id
             
             LEFT JOIN users

             ON enrollees.user_id = users.user_id

             LEFT JOIN teachers

             ON users.user_id = teachers.user_id
             
             WHERE enrollees.enrollee_id = '". $_GET['enrollee_id'] ."'"

        );        

        $enrollee->execute();

        $enrollee_profile = $enrollee->fetch(PDO::FETCH_ASSOC);

        // Class Description

        $class_description = $this->connection->prepare(

            "SELECT class_description FROM classes"

        );

        $class_description->execute();

        $current_grade_section = $this->connection->prepare(
                            
            "SELECT

                CONCAT(
                    sections.grade_level, ' ',
                    sections.section, ' - ',
                    sections.class_description, ' '
                ) AS grade_section
            
            FROM students

            LEFT JOIN sections

            ON students.current_grade_section_id = sections.section_id
            
            WHERE students.enrollee_id = :enrollee_id"
            
        );
        
        $current_grade_section->bindParam(':enrollee_id', $_GET['enrollee_id'], PDO::PARAM_STR);
        $current_grade_section->execute();

        $grade_section = $current_grade_section->fetch(PDO::FETCH_ASSOC);

        // $dateStr = $enrollee_profile['school_year'];
        
        // list($startYear, $endYear) = explode(" - ", $dateStr);
        
        // $startDateTime = new DateTime($startYear . "-01-01");
        // $endDateTime = new DateTime($endYear . "-12-31");
        
        // $startDateTime->modify("+1 year");
        // $endDateTime->modify("+1 year");

        // $standard_Year = date('Y');

        // $schoolYear = (date('m-d') >= '01-01') ? ($startDateTime->format("Y") . " - " . $endDateTime->format("Y")) : (($startDateTime->format("Y") - 1) . " - " . ($endDateTime->format("Y") - 1));

        // $start_SY = ($startDateTime->format("Y") - 1);
        
        // $end_SY = (date('m-d') >= '01-01') ? ($startDateTime->format("Y")) : '';

        $student_enrollee_id = $this->connection->prepare(
                            
            "SELECT students.student_id FROM students WHERE students.enrollee_id = :enrollee_id"
            
        );

        $student_enrollee_id->bindParam(':enrollee_id', $_GET['enrollee_id'], PDO::PARAM_STR);
        $student_enrollee_id->execute();

        $get_student_enrollee_id = $student_enrollee_id->fetch(PDO::FETCH_ASSOC);


        if ($enrollee_profile['status'] == 1 || $enrollee_profile['status'] == 2) {

            $current_school_year = $this->connection->prepare(
                            
                "SELECT classes.start_SY AS start_SY, classes.end_SY AS end_SY FROM classes WHERE classes.student_id = :student_id"
                
            );
    
            $current_school_year->bindParam(':student_id', $get_student_enrollee_id['student_id'], PDO::PARAM_STR);
            $current_school_year->execute();
            $get_school_year = $current_school_year->fetch(PDO::FETCH_ASSOC);
    
            $current_SY = $get_school_year['start_SY'] . ' - ' . $get_school_year['end_SY'];

        }

        ?>
            <div class="col-md-3">
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <div class="text-center">
                            <img class="profile-user-img img-fluid img-circle" src="public/dist/img/avatars/<?php $this->enrollee_img()?>" alt="User profile picture">
                        </div><br/>
                        <h3 class="profile-username text-center"><b><?php echo $enrollee_profile['last_name'] . ', ' . $enrollee_profile['first_name'] . ' ' . $enrollee_profile['middle_name'] . ' ' . $enrollee_profile['extension_name'] ?></b></h3>                        
                        <?php

                            if ($enrollee_profile['status'] == 1) {

                                $student_id = strval($enrollee_profile['lrn_no']);

                                $generate_student_id = substr($student_id, 0, 1) . '-' . substr($student_id, 1, 5) . '-' . substr($student_id, 6);

                                ?>
                                    <p class="text-muted text-center"><b>LRN No. : </b> <?php echo $generate_student_id ?></p>
                                <?php                                
                                
                            } else {

                                ?>
                                    <p class="text-muted text-center"><b>ENROLLEE NO. : </b><?php echo $enrollee_profile['enrollee_id'] ?></p>
                                <?php

                            }
                        
                        ?>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->

                <!-- About Me Box -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Personal Information</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">

                        <strong><i class="fas fa-user-alt mr-1"></i> Personal Details</strong>

                        <ul class="text-muted text-sm mt-2 ml-n3">
                            <li class="mt-1"><span class="tag tag-danger"><b>Birthdate</b> : <?php echo date('F d, Y', strtotime($enrollee_profile['birthdate']))?></span></li>
                            <li class="mt-1"><span class="tag tag-danger"><b>Age</b> : <?php echo $enrollee_profile['age']?></span></li>
                            <li class="mt-1"><span class="tag tag-success"><b>Place of Birth</b> : <?php echo $enrollee_profile['place_of_birth'] ?></span></li>
                            <li class="mt-1"><span class="tag tag-warning"><b>Gender</b> : <?php echo $enrollee_profile['gender'] ?></span></li>
                            <li class="mt-1"><span class="tag tag-primary"><b>Email</b> : <?php echo $enrollee_profile['email'] ?></span></li>
                        </ul>

                        <hr>

                        <strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong>

                        <ul class="text-muted text-sm mt-2 ml-n3">
                            <li class="mt-1"><span class="tag tag-danger"><b>Current Address</b> : <?php echo $enrollee_profile['curr_house_no'] . ', ' . $enrollee_profile['curr_sitio_street'] . ', ' . $enrollee_profile['curr_barangay'] . ' ' . $enrollee_profile['curr_municipality'] . ', ' . $enrollee_profile['curr_province'] . ' - ' . $enrollee_profile['curr_zip_code']; ?></span></li>
                            <li class="mt-1"><span class="tag tag-danger"><b>Permanent Address</b> : <?php echo $enrollee_profile['perm_house_no'] . ', ' . $enrollee_profile['perm_sitio_street'] . ', ' . $enrollee_profile['perm_barangay'] . ' ' . $enrollee_profile['perm_municipality'] . ', ' . $enrollee_profile['perm_province'] . ' - ' . $enrollee_profile['perm_zip_code']; ?></span></li>
                        </ul>

                        <?php

                            if ($_SESSION['role'] == 0) {

                               ?><a href="#" class="btn btn-dark btn-block btn-sm" data-toggle="modal" data-target="#edit-profile"><b><i class="fas fa-edit"></i> Edit Profile</b></a><?php

                            }
                        
                        ?>
                        
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <div class="col-sm col-sm-9">
                <!-- <div class="row">
                    <div class="col-12 col-md-12">
                        <?php date('Y', strtotime($enrollee_profile['issued_date'] . ' +1 year')) ?>
                        <div class="alert alert-warning alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h5><i class="icon fas fa-exclamation-triangle"></i> <b>Reminder</b></h5>
                            Danger alert preview. This alert is dismissable. A wonderful serenity has taken possession of my
                            entire
                            soul, like these sweet mornings of spring which I enjoy with my whole heart.
                        </div>
                    </div>
                </div> -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mt-1"><b>
                            <?php
                                
                                if ($enrollee_profile['status'] == 1 || $enrollee_profile['status'] == 2) {

                                    ?>
                                        Current Grade Level Section : </b> <span class="m-1"><?php echo $grade_section['grade_section'] == null ? print 'No section' : $grade_section['grade_section']; ?></span>
                                        <b>(S.Y : <?php echo date('Y', strtotime(date('Y'))) . ' - ' . date('Y', strtotime(date('Y') . '+1 year')) ?>)</b>
                                    <?php

                                }
                            
                            ?>
                        </h3>
                        <?php
                        
                            if ($_SESSION['role'] == 2) {

                                ?>
                                    <div class="card-tools">
                                        <div class="btn-group">
                                            <a href="#" class="btn btn-info btn-sm mr-2" data-toggle="modal" data-target="#edit-profile"><i class="fas fa-edit mr-2"></i> New Enrollment</a>
                                            <a href="cor?profile_id=<?php echo $enrollee_profile['enrollee_id']?>&&fullname=<?php echo $enrollee_profile['fullname']?>&&grade_section=G <?php echo $grade_section['grade_section']; ?>&&lrn_no=<?php echo $enrollee_profile['lrn_no']; ?>&&school_year=<?php echo $current_SY; ?>&&issued_date=<?php echo $enrollee_profile['issued_date']; ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-upload mr-2"></i> GENERATE COR</a>                                            
                                        </div>
                                    </div>
                                
                                <?php

                            }
                        ?>                        
                    </div>
                    <div class="card-body">
                        
                        <?php

                            if ($enrollee_profile['status'] == 1) {

                                // Subjects

                                $lists_of_subjects = $this->connection->prepare(

                                    "SELECT 

                                        subjects.id AS id,
                                        subjects.subject_title AS subject_title,
                                        schedules.time AS subject_time,
                                        schedules.days AS subject_days,
                                        rooms.room_code AS room_code,
                                        classes.start_SY AS start_SY,
                                        classes.end_SY AS end_SY,
                                    
                                        CONCAT(
                                            classes.grade_level, ' - ',
                                            classes.section, ' ',
                                            classes.class_description, ' '
                                        ) AS class_sections
                                    
                                    FROM students
                                    
                                        LEFT JOIN enrollees
                    
                                        ON students.enrollee_id = enrollees.enrollee_id
                                    
                                        LEFT JOIN subjects
                    
                                        ON subjects.student_id = students.student_id
                    
                                        LEFT JOIN schedules
                        
                                        ON subjects.subject_id = schedules.subject_id
                                        
                                        LEFT JOIN classes
                        
                                        ON schedules.schedule_id = classes.schedule_id
                                        
                                        LEFT JOIN rooms
                    
                                        ON schedules.schedule_id = rooms.schedule_id
                                    
                                    WHERE subjects.student_id = '".$enrollee_profile['student_id']."'
                                    
                                    ORDER BY classes.grade_level DESC, classes.start_SY ASC"
                        
                                );

                                $lists_of_subjects->execute();

                                $student_subjects = $lists_of_subjects->fetchAll(PDO::FETCH_ASSOC);

                                // Grades

                                $lists_of_grades = $this->connection->prepare(

                                    "SELECT 

                                        subjects.subject_id AS subject_id,
                                        subjects.subject_title AS subject_title,
                                        classes.start_SY AS start_SY,
                                        classes.end_SY AS end_SY,
                                    
                                        CONCAT(
                                            classes.grade_level, ' - ',
                                            classes.section, ' ',
                                            classes.class_description, ' '
                                        ) AS class_sections
                                    
                                    FROM students
                                    
                                        LEFT JOIN enrollees
                    
                                        ON students.enrollee_id = enrollees.enrollee_id
                                    
                                        LEFT JOIN subjects
                    
                                        ON subjects.student_id = students.student_id
                    
                                        LEFT JOIN schedules
                        
                                        ON subjects.subject_id = schedules.subject_id
                                        
                                        LEFT JOIN classes
                        
                                        ON schedules.schedule_id = classes.schedule_id
                                        
                                        LEFT JOIN rooms
                    
                                        ON schedules.schedule_id = rooms.schedule_id
                                    
                                    WHERE subjects.student_id = '".$enrollee_profile['student_id']."'
                                    
                                    ORDER BY classes.grade_level DESC, classes.start_SY ASC"                        
                                );

                                $lists_of_grades->execute();

                                $student_grades = $lists_of_grades->fetchAll(PDO::FETCH_ASSOC);

                                ?>
                                    <div class="card card-primary card-outline card-outline-tabs">
                                        <div class="card-header p-0 border-bottom-0">
                                            <ul class="nav nav-tabs" id="overall-enrollee-tab" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" data-toggle="pill" href="#subjects-tab" role="tab" aria-controls="subjects-tab" aria-selected="true">Subjects</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-toggle="pill" href="#grades-tab" role="tab" aria-controls="grades-tab" aria-selected="false">Grades</a>
                                                </li>
                                                <!-- <li class="nav-item">
                                                    <a class="nav-link" data-toggle="pill" href="#mission-tab" role="tab" aria-controls="mission-tab" aria-selected="false">Mission</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-toggle="pill" href="#vision-tab" role="tab" aria-controls="vision-tab" aria-selected="false">Vission</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-toggle="pill" href="#core-value-tab" role="tab" aria-controls="core-value-tab" aria-selected="false">Core Values</a>
                                                </li> -->                                                
                                            </ul>
                                        </div>
                                        <div class="card-body">
                                            <div class="tab-content" id="overall-enrollee-tabContent">
                                                <div class="tab-pane fade show active" id="subjects-tab" role="tabpanel" aria-labelledby="subjects-tab">                                                    
                                                    <div class="row">
                                                        <div class="col-lg col-sm-12 table-responsive">
                                                            <table id="__lists_of_subjects" class="table table-bordered table-striped table-sm">
                                                                <thead>
                                                                    <tr>
                                                                        <th>SUBJECT</th>
                                                                        <th>SECTION</th>
                                                                        <th>DAY</th>
                                                                        <th>TIME</th>
                                                                        <th>SCHOOL YEAR</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php

                                                                        foreach ($student_subjects as $rows) {

                                                                            ?>

                                                                                <tr>
                                                                                    <td class="text-sm align-middle"><?php echo $rows['subject_title']; ?></td>
                                                                                    <td class="text-sm align-middle"><?php echo $rows['class_sections']; ?></td>
                                                                                    <td class="text-sm align-middle"><?php echo $rows['subject_days']; ?></td>
                                                                                    <td class="text-sm align-middle"><?php echo $rows['subject_time']; ?></td>
                                                                                    <td class="text-sm align-middle"><?php echo $rows['start_SY'] . '  -  ' . $rows['end_SY']  ?></td> 
                                                                                </tr>

                                                                            <?php

                                                                        }

                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="grades-tab" role="tabpanel" aria-labelledby="grades-tab">
                                                    <div class="row">                                                   
                                                        <div class="col-lg col-sm-12 table-responsive">
                                                            <table id="__lists_of_grades" class="table table-bordered table-striped table-sm">
                                                                <thead>
                                                                    <tr>
                                                                        <th>SUBJECT</th>
                                                                        <th>SECTION</th>
                                                                        <th>SCHOOL YEAR</th>
                                                                        <?php
                                                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1 || $_SESSION['role'] == 2) {

                                                                                ?><th>ACTIONS</th><?php

                                                                            }
                                                                        ?>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>

                                                                    <?php

                                                                        foreach ($student_grades as $rows) {

                                                                            ?>

                                                                                <tr>
                                                                                    <td class="text-sm align-middle"><?php echo $rows['subject_title']; ?></td>
                                                                                    <td class="text-sm align-middle"><?php echo $rows['class_sections']; ?></td>
                                                                                    <td class="text-sm align-middle"><?php echo $rows['start_SY'] . '  -  ' . $rows['end_SY']  ?></td> 
                                                                                    <?php

                                                                                        if ($_SESSION['role'] == 0 || $_SESSION['role'] == 2) {

                                                                                            ?><td><a href="view-grades?subject_id=<?php echo $rows['subject_id'] ?>" class="btn btn-info btn-sm view-grade"><i class="fas fa-eye mr-2"></i> View Grade</a></td><?php

                                                                                        } else if ($_SESSION['role'] == 1) {

                                                                                            ?>
                                                                                                <td>
                                                                                                    <div class="btn-group">
                                                                                                        <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-toggle="dropdown">
                                                                                                            <i class="fas fa-cogs mr-2"></i> Manage
                                                                                                        </button>
                                                                                                        <div class="dropdown-menu dropdown-menu-right" role="menu">
                                                                                                            <a href="#" class="dropdown-item add-grade" id="<?php echo $rows['subject_id'] ?>"><i class="fas fa-plus mr-2"></i> Add Grade</a>
                                                                                                            <a href="edit-grades?subject_id=<?php echo $rows['subject_id']?>" class="dropdown-item"><i class="fas fa-eye mr-2"></i> View Grade</a>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </td>
                                                                                            
                                                                                            <?php

                                                                                        }
                                                                                    
                                                                                    ?>
                                                                                </tr>

                                                                            <?php

                                                                        }

                                                                    ?>                                                                   
                                                                    
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <div class="tab-pane fade" id="mission-tab" role="tabpanel" aria-labelledby="mission-tab">
                                                    <div class="callout callout-success">
                                                        <h5><b>Mission :</b></h5>
                                                        To protect and promote the right of every Filipino to quality, equitable, culture-based, and complete basic education where:
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="vision-tab" role="tabpanel" aria-labelledby="vision-tab">
                                                    <div class="callout callout-info">
                                                        <h5><b>Vision :</b></h5>
                                                        We dream of Filipinos who passionately love their country and whose values and competencies enable them to realize their full potential and contribute meaningfully to building the nation.
                                                        As a learner-centered public institution, the Department of Education continuously improves itself to better serve its stakeholders.
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="core-value-tab" role="tabpanel" aria-labelledby="core-value-tab">
                                                    <div class="callout callout-danger">
                                                        <h5><b>Our Core Values :</b></h5>
                                                        <ul>
                                                            <li>Maka-Diyos</li>
                                                            <li>Maka-tao</li>
                                                            <li>Makakalikasan</li>
                                                            <li>Makabansa</li>
                                                        </ul>
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                        <!-- /.card -->
                                    </div>
                                <?php

                            } else {

                                if ($_SESSION['role'] == 0) {

                                    ?>
                                        <div class="callout callout-info">
                                            <h5><i class="fas fa-info"></i> Note:</h5>
                                            This Enrollee is not yet deployed to any grade level and section, please assign and deploy enrollee for scheduling
                                        </div>
                                    <?php

                                } else {

                                    ?>
                                        <div class="callout callout-info">
                                            <h5><i class="fas fa-info"></i> Note:</h5>
                                            This Enrollee is not yet deployed to any grade level and section.
                                        </div>
                                    <?php

                                }

                            }
                        
                        ?>
                    </div>
                </div>
            </div>
        <?php

    }

    public function edit_personal_details() {

        $enrollee_details = $this->connection->prepare(

            "SELECT students.student_id,
                    enrollees.enrollee_id AS enrollee_id,
                    enrollees.user_id AS user_id,
                    enrollees.lrn_no AS lrn_no,
                    enrollees.grade_lvl AS grade_lvl,
                    enrollees.returning_student AS returning_student,
                    enrollees.if_senior_hs AS if_senior_hs,
                    enrollees.track AS track,
                    enrollees.strand AS strand,
                    returning_students.last_grade_completed AS last_grade_completed,
                    returning_students.last_sy_completed AS last_sy_completed,
                    returning_students.last_school_attended AS last_school_attended,
                    returning_students.school_id AS school_id,
                    returning_students.created_at AS created_at,
                    personal_details.psa_no AS psa_no,
                    personal_details.last_name AS last_name,
                    personal_details.first_name AS first_name,
                    personal_details.middle_name AS middle_name,
                    personal_details.extension_name AS extension_name,
                    personal_details.birthdate AS birthdate,
                    personal_details.place_of_birth AS place_of_birth,
                    personal_details.age AS age,
                    personal_details.mother_tongue AS mother_tongue,
                    personal_details.gender AS gender,
                    indigenous_beneficiaries.verify_ip AS verify_ip,
                    indigenous_beneficiaries.ip_other_specify AS ip_other_specify,
                    four_ps_beneficiaries.verify_four_ps AS verify_four_ps,
                    four_ps_beneficiaries.household_id_no AS household_id_no,
                    student_with_disabilities.verify_disabilities AS verify_disabilities,
                    student_with_disabilities.disabilities AS disabilities_lists,
                    current_addresses.curr_house_no AS curr_house_no,
                    current_addresses.curr_sitio_street AS curr_sitio_street,
                    current_addresses.curr_barangay AS curr_barangay,
                    current_addresses.curr_municipality AS curr_municipality,
                    current_addresses.curr_province AS curr_province,
                    current_addresses.curr_zip_code AS curr_zip_code,
                    permanent_addresses.perm_house_no AS perm_house_no,
                    permanent_addresses.perm_sitio_street AS perm_sitio_street,
                    permanent_addresses.perm_barangay AS perm_barangay,
                    permanent_addresses.perm_municipality AS perm_municipality,
                    permanent_addresses.perm_province AS perm_province,
                    permanent_addresses.perm_country AS perm_country,
                    permanent_addresses.perm_zip_code AS perm_zip_code,                    
                    parental_details.father_lastname AS father_lastname,
                    parental_details.father_firstname AS father_firstname,
                    parental_details.father_middlename AS father_middlename,
                    parental_details.father_contact AS father_contact,
                    parental_details.mother_lastname AS mother_lastname,
                    parental_details.mother_firstname AS mother_firstname,
                    parental_details.mother_middlename AS mother_middlename,
                    parental_details.mother_contact AS mother_contact,
                    parental_details.legal_guardian_lastname AS legal_guardian_lastname,
                    parental_details.legal_guardian_firstname AS legal_guardian_firstname,
                    parental_details.legal_guardian_middlename AS legal_guardian_middlename,
                    parental_details.legal_guardian_contact AS legal_guardian_contact,                    
                    modalities.mode_of_learning AS mode_of_learning,
                    users.email AS email,
                    users.status AS status

                    -- last_grade_completed
                    -- last_sy_completed
                    -- last_school_attended
                    -- school_id

             FROM enrollees

             LEFT JOIN personal_details

             ON enrollees.enrollee_id = personal_details.enrollee_id

             LEFT JOIN returning_students

             ON enrollees.enrollee_id = returning_students.enrollee_id

             LEFT JOIN indigenous_beneficiaries

             ON enrollees.enrollee_id = indigenous_beneficiaries.enrollee_id

             LEFT JOIN four_ps_beneficiaries

             ON enrollees.enrollee_id = four_ps_beneficiaries.enrollee_id

             LEFT JOIN student_with_disabilities

             ON enrollees.enrollee_id = student_with_disabilities.enrollee_id

             LEFT JOIN current_addresses

             ON enrollees.enrollee_id = current_addresses.enrollee_id

             LEFT JOIN permanent_addresses

             ON enrollees.enrollee_id = permanent_addresses.enrollee_id

             LEFT JOIN parental_details

             ON enrollees.enrollee_id = parental_details.enrollee_id

             LEFT JOIN modalities

             ON enrollees.enrollee_id = modalities.enrollee_id

             LEFT JOIN students

             ON enrollees.enrollee_id = students.enrollee_id
             
             LEFT JOIN users

             ON enrollees.user_id = users.user_id
             
             WHERE enrollees.enrollee_id = '". $_GET['enrollee_id'] ."'"

        );

        $enrollee_details->execute();

        $edit_enrollee = $enrollee_details->fetch(PDO::FETCH_ASSOC);

        ?>
            <form method="POST" id="editEnrolleeForm">
                <div class="modal fade" id="edit-profile" data-keyboard="false" data-backdrop="static">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Edit Student Information</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row">
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <label>School Year : </label>
                                            <div class="row">
                                                <div class="col-12 col-sm-8">
                                                    <div class="form-group" hidden>
                                                        <input type="text" value="1" class="form-control bg-transparent" id="enrollee_form_data" name="enrollee_form_data" readOnly/>
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="text" value="<?php echo date('Y') . ' - ' . date('Y', strtotime(date('Y') . '+1 year')) ?>" class="form-control bg-transparent" id="school_year" name="school_year" readOnly/>
                                                    </div>
                                                </div>
                                            </div>
                                            <label>Grade Level to enroll : </label>
                                            <label class="text-sm text-danger error" for="grade_lvl"></label>
                                            <div class="row">
                                                <div class="col-12 col-sm-8">
                                                    <input type="text" value="<?php echo $_GET['enrollee_id']?>" class="form-control" id="enrollee_id" name="enrollee_id" hidden/>
                                                    <input type="text" value="<?php echo $edit_enrollee['grade_lvl'] == 'G - VII' ? 'G - VIII' : ($edit_enrollee['grade_lvl'] == 'G - VIII' ? 'G - IX' : ($edit_enrollee['grade_lvl'] == 'G - IX' ? 'G - X' : '')); ?>" class="form-control" id="grade_lvl" name="grade_lvl"/>

                                                    <!-- <select class="form-control custom-select" id="grade_lvl" name="grade_lvl">
                                                        <?php

                                                            if ($edit_enrollee['grade_lvl'] == "G - VII") {

                                                                ?>
                                                                    <option value="<?php echo $edit_enrollee['grade_lvl']?>"><?php echo $edit_enrollee['grade_lvl']?></option>
                                                                    <option value="G - VIII">G - VIII</option>
                                                                    <option value="G - IX">G - IX</option>
                                                                    <option value="G - X">G - X</option>
                                                                <?php

                                                            } else if ($edit_enrollee['grade_lvl'] == "G - VIII") {

                                                                ?>
                                                                    <option value="<?php echo $edit_enrollee['grade_lvl']?>"><?php echo $edit_enrollee['grade_lvl']?></option>
                                                                    <option value="G - VIII">G - VII</option>
                                                                    <option value="G - IX">G - IX</option>
                                                                    <option value="G - X">G - X</option>
                                                                <?php

                                                            } else if ($edit_enrollee['grade_lvl'] == "G - IX") {

                                                                ?>
                                                                    <option value="<?php echo $edit_enrollee['grade_lvl']?>"><?php echo $edit_enrollee['grade_lvl']?></option>
                                                                    <option value="G - VIII">G - VII</option>
                                                                    <option value="G - IX">G - VIII</option>
                                                                    <option value="G - X">G - X</option>
                                                                <?php

                                                            } else if ($edit_enrollee['grade_lvl'] == "G - X") {

                                                                ?>
                                                                    <option value="<?php echo $edit_enrollee['grade_lvl']?>"><?php echo $edit_enrollee['grade_lvl']?></option>
                                                                    <option value="G - VIII">G - VII</option>
                                                                    <option value="G - IX">G - VIII</option>
                                                                    <option value="G - X">G - IX</option>
                                                                <?php

                                                            }

                                                        ?>
                                                        
                                                    </select> -->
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
                                                        <input type="radio" class="custom-control-input" id="returningYes" name="returning" value="Yes" <?php echo $edit_enrollee['returning_student'] == "Yes" ? 'checked' : false ?>/>
                                                        <label for="returningYes" class="custom-control-label">Yes</label>
                                                    </div>
                                                    <div class="custom-control custom-radio ml-3">
                                                        <input type="radio" class="custom-control-input" id="returningNo" name="returning" value="No" <?php echo $edit_enrollee['returning_student'] == "No" ? 'checked' : false ?> />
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
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['psa_no'] ?>" id="psa_no" name="psa_no" placeholder="PSA Birth Certificate No."/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <label>Learner Reference No.</label> <small><b>(This will serve as default password)</b></small>
                                            <label class="text-sm text-danger error" for="learner_ref_no"></label>
                                            <input type="number" class="form-control bg-transparent" value="<?php echo $edit_enrollee['lrn_no'] ?>" id="learner_ref_no" name="learner_ref_no" placeholder="Learner Reference No." readOnly/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group">
                                            <label>Last Name</label>
                                            <label class="text-sm text-danger error" for="last_name"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['last_name'] ?>" id="last_name" name="last_name" placeholder="Last Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group">
                                            <label>First Name</label>
                                            <label class="text-sm text-danger error" for="first_name"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['first_name'] ?>" id="first_name" name="first_name" placeholder="First Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group">
                                            <label>Middle Name</label>
                                            <label class="text-sm text-danger error" for="middle_name"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['middle_name'] ?>" id="middle_name" name="middle_name" placeholder="Middle Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Extension Name e.g. Jr., <small><b>(If applicable)</b></small></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['extension_name'] ?>" id="extension_name" name="extension_name" placeholder="Extension Name e.g. Jr"/>                                                    
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Birthdate</label>
                                            <label class="text-sm text-danger error" for="birthdate"></label>
                                            <input type="date" class="form-control" value="<?php echo $edit_enrollee['birthdate'] ?>" id="birthdate" name="birthdate"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <label>Place of Birth</label>
                                            <label class="text-sm text-danger error" for="place_of_birth"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['place_of_birth'] ?>" id="place_of_birth" name="place_of_birth" placeholder="Place of Birth"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Age</label>
                                            <input type="text" class="form-control bg-transparent" value="<?php echo $edit_enrollee['age'] ?>" id="age" name="age" placeholder="Age" readOnly/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Mother Tongue</label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['mother_tongue'] ?>" id="mother_tongue" name="mother_tongue" placeholder="Mother Tongue"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-2">
                                        <div class="form-group">
                                            <label>Gender</label>
                                            <div class="row">
                                                <div class="custom-control custom-radio ml-3">
                                                    <input type="radio" class="custom-control-input" id="male" name="gender" value="male" <?php echo $edit_enrollee['gender'] == "male" ? 'checked' : false ?> />
                                                    <label for="male" class="custom-control-label">Male</label>
                                                </div>
                                                <div class="custom-control custom-radio ml-3">
                                                    <input type="radio" class="custom-control-input" id="female" name="gender" value="female" <?php echo $edit_enrollee['gender'] == "female" ? 'checked' : false ?>/>
                                                    <label for="female" class="custom-control-label">Female</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group">
                                            <label>Email Address</label>
                                            <label class="text-sm text-danger error" for="email_address"></label>
                                            <input type="email" class="form-control bg-transparent" value="<?php echo $edit_enrollee['email'] ?>" id="email_address" name="email_address" placeholder="Email Address" />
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
                                                    <input type="radio" class="custom-control-input" id="yesWithIP" name="isWithIB" value="Yes" <?php echo $edit_enrollee['verify_ip'] == "Yes" ? 'checked' : false ?>/>
                                                    <label for="yesWithIP" class="custom-control-label">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio ml-3">
                                                    <input type="radio" class="custom-control-input" id="noIP" name="isWithIB" value="No" <?php echo $edit_enrollee['verify_ip'] == "No" || empty($edit_enrollee['verify_ip']) ? 'checked' : false ?>/>
                                                    <label for="noIP" class="custom-control-label">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group" id="show_ip_other_specify" <?php echo $edit_enrollee['verify_ip'] == "Yes" ? false : 'hidden' ?>>
                                            <label>If YES, please specify</label>
                                            <label class="text-sm text-danger error" for="ip_other_specify"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['ip_other_specify'] ?>" id="ip_other_specify" name="ip_other_specify" placeholder="If other please specify"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <label>Is your family a benefeciary of 4ps?</label>
                                            <div class="row">
                                                <div class="custom-control custom-radio ml-3">
                                                    <input type="radio" class="custom-control-input" id="yesWithFourPS" name="isFourPS" value="Yes" <?php echo $edit_enrollee['verify_four_ps'] == "Yes" ? 'checked' : false ?>/>
                                                    <label for="yesWithFourPS" class="custom-control-label">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio ml-3">
                                                    <input type="radio" class="custom-control-input" id="noFourPS" name="isFourPS" value="No" <?php echo $edit_enrollee['verify_four_ps'] == "No" || empty($edit_enrollee['verify_four_ps']) ? 'checked' : false ?>/>
                                                    <label for="noFourPS" class="custom-control-label">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group mt-n2" id="show_household_id_no" <?php echo $edit_enrollee['verify_four_ps'] == "Yes" ? false : 'hidden' ?>>
                                            <label>If YES, fillup the 4Ps Household ID Number below</label>
                                            <label class="text-sm text-danger error" for="household_id_no"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['household_id_no'] ?>" id="household_id_no" name="household_id_no" placeholder="4Ps Household ID Number"/>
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
                                                    <input type="radio" class="custom-control-input" id="yesWithDisability" name="isWithDisability" value="Yes" <?php echo $edit_enrollee['verify_disabilities'] == "Yes" ? 'checked' : false ?>/>
                                                    <label for="yesWithDisability" class="custom-control-label">Yes</label>
                                                </div>
                                                <div class="custom-control custom-radio ml-3">
                                                    <input type="radio" class="custom-control-input" id="noDisability" name="isWithDisability" value="No" <?php echo $edit_enrollee['verify_disabilities'] == "No" || empty($edit_enrollee['verify_disabilities']) ? 'checked' : false ?>/>
                                                    <label for="noDisability" class="custom-control-label">No</label>
                                                </div>
                                            </div>
                                            <?php
                                                $disability_lists = rtrim($edit_enrollee['disabilities_lists'], ',');
                                                $array_disabilities = explode(', ', $disability_lists);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12" id="specify_disability" <?php echo $edit_enrollee['verify_disabilities'] == "Yes" ? false : 'hidden' ?>>
                                        <div class="form-group">
                                            <label>If YES please specify the type of disability</label>
                                            <label class="text-sm text-danger error" for="specifyDisability[]"></label>
                                                <div class="custom-control custom-checkbox ml-3" hidden>
                                                    <textarea type="text" class="form-control bg-transparent" id="disabilitiesCollected" name="disabilitiesCollected" rows="10"></textarea>
                                                </div>
                                            <div class="row mb-2">
                                                <div class="custom-control custom-checkbox ml-3">
                                                    <input type="checkbox" class="custom-control-input" id="visualImpairment" name="specifyDisability[]" value="Visual Impairment" <?php if (in_array('Visual Impairment', $array_disabilities)) echo 'checked'; ?>/>
                                                    <label for="visualImpairment" class="custom-control-label">Visual Impairment</label>
                                                </div>
                                            </div>
                                            <div class="row ml-2">
                                                <div class="col-12 col-sm-3">
                                                    <div class="form-group" id="visual_impairment" <?php if (in_array('Visual Impairment', $array_disabilities)) echo false; else echo 'hidden'; ?>>
                                                        <div class="custom-control custom-checkbox ml-4">
                                                            <input type="checkbox" class="custom-control-input" id="blind" name="specifyDisability[]" value="Blind" <?php if (in_array('Blind', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="blind" class="custom-control-label">a. Blind</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox ml-4">
                                                            <input type="checkbox" class="custom-control-input" id="lowVision" name="specifyDisability[]" value="Low Vision" <?php if (in_array('Low Vision', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="lowVision" class="custom-control-label">b. Low Vision</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-3">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="hearingImpairment" name="specifyDisability[]" value="Hearing Impairment" <?php if (in_array('Hearing Impairment', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="hearingImpairment" class="custom-control-label">Hearing Impairment</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="autismSpectrumDisorder" name="specifyDisability[]" value="Autism Spectrum Disorder" <?php if (in_array('Autism Spectrum Disorder', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="autismSpectrumDisorder" class="custom-control-label">Autism Spectrum Disorder</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="speechLangDisorder" name="specifyDisability[]" value="Speech / Language Disorder" <?php if (in_array('Speech / Language Disorder', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="speechLangDisorder" class="custom-control-label">Speech / Language Disorder</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-3">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="learningDisability" name="specifyDisability[]" value="Learning Disability" <?php if (in_array('Learning Disability', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="learningDisability" class="custom-control-label">Learning Disability</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="emotionlBehaveDisorder" name="specifyDisability[]" value="Emotional / Behavioral Disorder" <?php if (in_array('Emotional / Behavioral Disorder', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="emotionlBehaveDisorder" class="custom-control-label">Emotional / Behavioral Disorder</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="celebralPalsy" name="specifyDisability[]" value="Celebral Palsy" <?php if (in_array('Celebral Palsy', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="celebralPalsy" class="custom-control-label">Celebral Palsy</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-3">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="intellectualDisability" name="specifyDisability[]" value="Learning Disability" <?php if (in_array('Learning Disability', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="intellectualDisability" class="custom-control-label">Intellectual Disability</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="physicalHandicap" name="specifyDisability[]" value="Orthopedic / Physical Handicap" <?php if (in_array('Orthopedic / Physical Handicap', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="physicalHandicap" class="custom-control-label">Orthopedic / Physical Handicap</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox mb-2">
                                                            <input type="checkbox" class="custom-control-input" id="chronicDisease" name="specifyDisability[]" value="Special Health Problem / Chronic Disease" <?php if (in_array('Special Health Problem / Chronic Disease', $array_disabilities)) echo 'checked'; ?>/>
                                                            <label for="chronicDisease" class="custom-control-label">Special Health Problem / Chronic Disease</label>
                                                        </div>
                                                        <div class="form-group ml-4" id="withChronicDisease" <?php if (in_array('Special Health Problem / Chronic Disease', $array_disabilities)) echo false; else echo 'hidden'; ?>>
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input" id="cancer" name="specifyDisability[]" value="Cancer" <?php if (in_array('Cancer', $array_disabilities)) echo 'checked'; ?>/>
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
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['curr_house_no'] ?>" id="curr_house_no" name="curr_house_no" placeholder="House No."/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group">
                                            <label>Sitio / Street Name</label>
                                            <label class="text-sm text-danger error" for="curr_sitio_street"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['curr_sitio_street'] ?>" id="curr_sitio_street" name="curr_sitio_street" placeholder="Sitio / Street Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-5">
                                        <div class="form-group">
                                            <label>Barangay</label>
                                            <label class="text-sm text-danger error" for="curr_barangay"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['curr_barangay'] ?>" id="curr_barangay" name="curr_barangay" placeholder="Barangay"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group">
                                            <label>Municipality</label>
                                            <label class="text-sm text-danger error" for="curr_municipality"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['curr_municipality'] ?>" id="curr_municipality" name="curr_municipality" placeholder="Municipality"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Province</label>
                                            <label class="text-sm text-danger error" for="curr_province"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['curr_province'] ?>" id="curr_province" name="curr_province" placeholder="Province"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Country</label>
                                            <label class="text-sm text-danger error" for="curr_country"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['curr_province'] ?>" id="curr_country" name="curr_country" placeholder="Country"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-2">
                                        <div class="form-group">
                                            <label>Zip Code</label>
                                            <label class="text-sm text-danger error" for="curr_zip_code"></label>
                                            <input type="number" class="form-control" value="<?php echo $edit_enrollee['curr_zip_code'] ?>" id="curr_zip_code" name="curr_zip_code" placeholder="Zip Code"/>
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
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['perm_house_no'] ?>" id="perm_house_no" name="perm_house_no" placeholder="House No."/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group">
                                            <label>Street Name</label>
                                            <label class="text-sm text-danger error" for="perm_sitio_street"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['perm_sitio_street'] ?>" id="perm_sitio_street" name="perm_sitio_street" placeholder="Sitio / Street Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-5">
                                        <div class="form-group">
                                            <label>Barangay</label>
                                            <label class="text-sm text-danger error" for="perm_barangay"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['perm_barangay'] ?>" id="perm_barangay" name="perm_barangay" placeholder="Barangay"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group">
                                            <label>Municipality</label>
                                            <label class="text-sm text-danger error" for="perm_municipality"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['perm_municipality'] ?>" id="perm_municipality" name="perm_municipality" placeholder="Municipality"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Province</label>
                                            <label class="text-sm text-danger error" for="perm_province"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['perm_province'] ?>" id="perm_province" name="perm_province" placeholder="Province"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Country</label>
                                            <label class="text-sm text-danger error" for="perm_country"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['perm_country'] ?>" id="perm_country" name="perm_country" placeholder="Country"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-2">
                                        <div class="form-group">
                                            <label>Zip Code</label>
                                            <label class="text-sm text-danger error" for="perm_zip_code"></label>
                                            <input type="number" class="form-control" value="<?php echo $edit_enrollee['perm_zip_code'] ?>" id="perm_zip_code" name="perm_zip_code" placeholder="Zip Code"/>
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
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['father_lastname'] ?>" id="father_lastname" name="father_lastname" placeholder="Last Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>First Name</label>
                                            <label class="text-sm text-danger error" for="father_firstname"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['father_firstname'] ?>" id="father_firstname" name="father_firstname" placeholder="First Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Middle Name</label>
                                            <label class="text-sm text-danger error" for="father_middlename"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['father_middlename'] ?>" id="father_middlename" name="father_middlename" placeholder="Middle Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Contact No.</label>
                                            <label class="text-sm text-danger error" for="father_contact"></label>
                                            <input type="number" class="form-control" value="<?php echo $edit_enrollee['father_contact'] ?>" id="father_contact" name="father_contact" placeholder="Contact No."/>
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
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['mother_lastname'] ?>" id="mother_lastname" name="mother_lastname" placeholder="Last Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>First Name</label>
                                            <label class="text-sm text-danger error" for="mother_firstname"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['mother_firstname'] ?>" id="mother_firstname" name="mother_firstname" placeholder="First Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Middle Name</label>
                                            <label class="text-sm text-danger error" for="mother_middlename"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['mother_middlename'] ?>" id="mother_middlename" name="mother_middlename" placeholder="Middle Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Contact No.</label>
                                            <label class="text-sm text-danger error" for="mother_contact"></label>
                                            <input type="number" class="form-control" value="<?php echo $edit_enrollee['mother_contact'] ?>" id="mother_contact" name="mother_contact" placeholder="Contact No."/>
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
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['legal_guardian_lastname'] ?>" id="legal_guardian_lastname" name="legal_guardian_lastname" placeholder="Last Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>First Name</label>
                                            <label class="text-sm text-danger error" for="legal_guardian_firstname"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['legal_guardian_firstname'] ?>" id="legal_guardian_firstname" name="legal_guardian_firstname" placeholder="First Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Middle Name</label>
                                            <label class="text-sm text-danger error" for="legal_guardian_middlename"></label>
                                            <input type="text" class="form-control" value="<?php echo $edit_enrollee['legal_guardian_middlename'] ?>" id="legal_guardian_middlename" name="legal_guardian_middlename" placeholder="Middle Name"/>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-3">
                                        <div class="form-group">
                                            <label>Contact No.</label>
                                            <label class="text-sm text-danger error" for="legal_guardian_contact"></label>
                                            <input type="number" class="form-control" value="<?php echo $edit_enrollee['legal_guardian_contact'] ?>" id="legal_guardian_contact" name="legal_guardian_contact" placeholder="Contact No." maxlength="11"/>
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
                                                <input type="text" class="form-control" value="<?php echo $edit_enrollee['last_grade_completed'] ?>" id="last_grade_completed" name="last_grade_completed" placeholder="Last Grade Completed"/>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <div class="form-group">
                                                <label>Last School Year Completed</label>
                                                <label class="text-sm text-danger error" for="last_sy_completed"></label>
                                                <input type="text" class="form-control" value="<?php echo $edit_enrollee['last_sy_completed'] ?>" id="last_sy_completed" name="last_sy_completed" placeholder="Last School Year Completed"/>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <div class="form-group">
                                                <label>Last School Attended</label>
                                                <label class="text-sm text-danger error" for="last_school_attended"></label>
                                                <input type="text" class="form-control" value="<?php echo $edit_enrollee['last_school_attended'] ?>" id="last_school_attended" name="last_school_attended" placeholder="Last School Attended"/>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <div class="form-group">
                                                <label>School ID</label>
                                                <label class="text-sm text-danger error" for="school_id"></label>
                                                <input type="number" class="form-control" value="<?php echo $edit_enrollee['school_id'] ?>" id="school_id" name="school_id" placeholder="School ID"/>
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
                                <div id="if_senior_hs" <?php echo $edit_enrollee['if_senior_hs'] == "Yes" ? false : 'hidden' ?>>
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
                                                    <input type="radio" class="custom-control-input" id="firstSem" name="selectSemester" value="First Semester" checked/>
                                                    <label for="firstSem" class="custom-control-label">First Semester</label>
                                                </div>
                                                <div class="custom-control custom-radio ml-3">
                                                    <input type="radio" class="custom-control-input" id="secondSem" name="selectSemester" value="Second Semester"/>
                                                    <label for="secondSem" class="custom-control-label">Second Semester</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <div class="form-group">
                                                <label>Track</label>
                                                <label class="text-sm text-danger error" for="track"></label>
                                                <input type="text" class="form-control" value="<?php echo $edit_enrollee['track'] ?>" id="track" name="track" placeholder="Track"/>
                                            </div>
                                            <div class="form-group">
                                                <label>Strand</label>
                                                <label class="text-sm text-danger error" for="strand"></label>
                                                <input type="text" class="form-control" value="<?php echo $edit_enrollee['strand'] ?>" id="strand" name="strand" placeholder="Strand"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-2">
                                    <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                        <h6><b>If school will implement other distance learning modalities aside from face-to-face instruction, what would you prefer for your child?</b></h6>
                                    </div>
                                </div>
                                <?php
                                    $modality_lists = rtrim($edit_enrollee['mode_of_learning'], ',');
                                    $array_modalities = explode(', ', $modality_lists);
                                ?>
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
                                                            <input type="checkbox" class="custom-control-input" id="modular_print" name="modeOfLearning[]" value="Modular (Print)" <?php if (in_array('Modular (Print)', $array_modalities)) echo 'checked'; ?>/>
                                                            <label for="modular_print" class="custom-control-label">Modular (Print)</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox ml-4">
                                                            <input type="checkbox" class="custom-control-input" id="modular_digital" name="modeOfLearning[]" value="Modular (Digital)" <?php if (in_array('Modular (Digital)', $array_modalities)) echo 'checked'; ?>/>
                                                            <label for="modular_digital" class="custom-control-label">Modular (Digital)</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-3">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox ml-4">
                                                            <input type="checkbox" class="custom-control-input" id="online" name="modeOfLearning[]" value="Online" <?php if (in_array('Online', $array_modalities)) echo 'checked'; ?>/>
                                                            <label for="online" class="custom-control-label">Online</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox ml-4">
                                                            <input type="checkbox" class="custom-control-input" id="educational_tv" name="modeOfLearning[]" value="Educational Television" <?php if (in_array('Educational Television)', $array_modalities)) echo 'checked'; ?>/>
                                                            <label for="educational_tv" class="custom-control-label">Educational Television</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-3">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox ml-4">
                                                            <input type="checkbox" class="custom-control-input" id="radio_base_instruction" name="modeOfLearning[]" value="Radio-Base Instruction" <?php if (in_array('Radio-Base Instruction)', $array_modalities)) echo 'checked'; ?>/>
                                                            <label for="radio_base_instruction" class="custom-control-label">Radio-Base Instruction</label>
                                                        </div>
                                                        <div class="custom-control custom-checkbox ml-4">
                                                            <input type="checkbox" class="custom-control-input" id="home_schooling" name="modeOfLearning[]" value="Home Schooling" <?php if (in_array('Home Schooling)', $array_modalities)) echo 'checked'; ?>/>
                                                            <label for="home_schooling" class="custom-control-label">Home Schooling</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-3">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox ml-4">
                                                            <input type="checkbox" class="custom-control-input" id="blended" name="modeOfLearning[]" value="Blended" <?php if (in_array('Blended)', $array_modalities)) echo 'checked'; ?>/>
                                                            <label for="blended" class="custom-control-label">Blended</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row p-5">
                                    <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-3">
                                        <h6><b>I hereby certify that the above information given are true and correct of the best of my knowledge and I allow the Department of Education to use my child's details to create and/or update his/her learner profile in the Learning Information System. The information herein shall be treated as confidential in compliance with the Data Privacy Act of 2012.</b></h6>
                                    </div>
                                </div>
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
                            </div>
                            <div class="modal-footer float-right">
                                <?php
                                    if ($_SESSION['role'] == 0) {
                                        ?><button type="submit" class="btn btn-success float-right" id="save-enrollee"><i class="fas fa-check"></i> Update Enrollee</button><?php
                                    } else if ($_SESSION['role'] == 2) {
                                        ?><button type="submit" class="btn btn-success float-right" id="submit-enrollee"><i class="fas fa-check"></i> Submit Enrollment</button><?php
                                    }
                                ?>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                <!-- /.modal-dialog -->
            </form>
        <?php

    }

    public function select_subject_grade(){

        $get_student_id = $this->connection->prepare(

            "SELECT students.student_id AS student_id

            FROM students 
            
            LEFT JOIN enrollees
            
            ON students.enrollee_id = enrollees.enrollee_id
            
            LEFT JOIN users
            
            ON enrollees.user_id = users.user_id
            
            WHERE users.user_id = '" . $_SESSION['user_id'] . "'"                        
        );

        $get_student_id->execute();

        $student_subjects = $get_student_id->fetch(PDO::FETCH_ASSOC);  
        
        $lists_of_grades = $this->connection->prepare(

            "SELECT

                
                subjects.subject_code AS subject_code,
                subjects.subject_title AS subject_title,
                subjects.units AS units,
                subject_grades.subject_grade_id AS subject_grade_id,
                subject_grades.average AS average,
                subject_grades.semester AS semester,
                enrollees.grade_lvl AS grade_lvl,

                CONCAT(
                    classes.grade_level, ' - ',
                    classes.section, ' ',
                    classes.class_description, ' '
                ) AS class_sections
            
            FROM subjects

                LEFT JOIN subject_grades

                ON subjects.subject_id = subject_grades.subject_id
                
                LEFT JOIN schedules

                ON subjects.subject_id = schedules.subject_id
                    
                LEFT JOIN classes

                ON schedules.schedule_id = classes.schedule_id

                LEFT JOIN enrollees

                ON subject_grades.enrollee_id = enrollees.enrollee_id
            
            WHERE subjects.student_id = '".$student_subjects['student_id']."'
            
            "                        
        );

        $lists_of_grades->execute();

        $student_grades = $lists_of_grades->fetchAll(PDO::FETCH_ASSOC);

        foreach ($student_grades as $rows) {
            ?><option value="<?php echo $rows['subject_code'] . ' - ' . $rows['subject_title']?>"><?php echo $rows['subject_code'] . ' - ' . $rows['subject_title']?></option><?php
        } 

    }

}
 
$profile = new ProfileController()

?>