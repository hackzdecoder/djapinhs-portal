<?php

class SectionController extends Database  {
    
    public function section_lists() {

        $grade_section = $this->connection->prepare(
                            
            "SELECT 

                enrollees.user_id,
                enrollees.lrn_no,
                students.student_id,
                students.enrollee_id,
                
                CONCAT(
                    sections.grade_level, ' ',
                    sections.section, ' - ',
                    sections.class_description, ' '
                ) AS grade_section,
                
                CONCAT(
                    teachers.last_name, ', ',
                    teachers.first_name, ' ',
                    teachers.middle_name, '',
                    teachers.extension_name, ''
                ) AS adviser,
                
                CONCAT(
                    personal_details.last_name, ', ',
                    personal_details.first_name, ' ',
                    personal_details.middle_name, ' ',
                    personal_details.extension_name, ''
                ) AS fullname,
                
                CONCAT(
                    current_addresses.curr_house_no, ', ',
                    current_addresses.curr_sitio_street, ' ',
                    current_addresses.curr_barangay, ' ',
                    current_addresses.curr_municipality, ', ',
                    current_addresses.curr_province, ' '
                ) AS address
                
            FROM students 
                
                LEFT JOIN enrollees 
                
                ON students.enrollee_id = enrollees.enrollee_id
                
                LEFT JOIN personal_details 
                
                ON enrollees.enrollee_id = personal_details.enrollee_id
                
                LEFT JOIN current_addresses 
                
                ON enrollees.enrollee_id = current_addresses.enrollee_id
                
                LEFT JOIN permanent_addresses 
                
                ON enrollees.enrollee_id = permanent_addresses.enrollee_id
                
                LEFT JOIN sections 
                
                ON students.section_id = sections.section_id 
                
                LEFT JOIN advisers 
                
                ON sections.section_id = advisers.section_id 
                
                LEFT JOIN teachers 
                
                ON advisers.teacher_id = teachers.teacher_id 
                
                LEFT JOIN users 
                
                ON enrollees.user_id = users.user_id
                
            WHERE sections.section_id = '".$_GET['section_id']."' && users.status = 1"
            
        );

        $grade_section->execute();

        $section_lists = $grade_section->fetchAll(PDO::FETCH_ASSOC);        

        foreach ($section_lists as $rows) {

            ?>
                <tr>
                    <td hidden><small class="align-middle"><b><?php echo $rows["user_id"]; ?></b></small></td>
                    <td><small class="align-middle"><b><?php echo $rows["lrn_no"]; ?></b></small></td>
                    <td><small class="align-middle"><?php echo $rows["grade_section"]; ?></small></td>
                    <td><small class="align-middle"><?php echo $rows["fullname"]; ?></small></td>
                    <td><small class="align-middle"><?php echo $rows["address"]; ?></small></td>
                    <?php
                        if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1) {
                                $_SESSION['role'] == 0 ? print '<td><small class="align-middle">'.$rows["adviser"].'</small></td>' : null
                            ?>
                                <td>
                                    <a href="enrollee-profile?enrollee_id=<?php echo $rows['enrollee_id']?>&enrollee_user_id=<?php echo $rows['user_id']?>" class="btn <?php $_SESSION['role'] == 0 ? print 'btn-primary' : print 'btn-info'?> btn-sm">
                                        <?php $_SESSION['role'] == 0 ? print '<i class="fas fa-eye"></i>' : print '<i class="fas fa-edit"></i>'?> <?php $_SESSION['role'] == 0 ? print 'Manage' : print 'Manage Student'?>
                                    </a>
                                </td>
                            <?php
                        }
                        
                    ?>
                </tr>
            <?php

        }

    }

    public function section_schedule() {

        $class_student = $this->connection->prepare(
        
            "SELECT 
            
                students.student_id AS student_id

            FROM students 
            
                LEFT JOIN enrollees
                
                ON enrollees.enrollee_id = students.enrollee_id
                
                LEFT JOIN users
                
                ON users.user_id = enrollees.user_id
            
            WHERE users.user_id = '". $_SESSION['user_id'] ."'"

        );

        $class_student->execute();

        $get_student_id = $class_student->fetch(PDO::FETCH_ASSOC);

        $class_handle = $this->connection->prepare(
        
            "SELECT teachers.teacher_id AS teacher_id

            FROM teachers 
            
            LEFT JOIN users
            
            ON users.user_id = teachers.user_id
            
            WHERE users.user_id = '". $_SESSION['user_id'] ."'"

        );

        $class_handle->execute();

        $get_teacher_id = $class_handle->fetch(PDO::FETCH_ASSOC);

        if ($_SESSION['role'] == 0) {

            $class_schedule = $this->connection->prepare(
                            
                "SELECT

                    DISTINCT

                    classes.section_id AS section_id,
                    subjects.subject_title AS subject_title,
                    schedules.time AS subject_time,
                    schedules.days AS subject_days,
                    classes.start_SY AS start_SY,
                    classes.end_SY AS end_SY,

                    CONCAT(
                        rooms.room_code, ' - ',
                        rooms.room_description, ' '
                    ) AS class_room,

                    CONCAT(
                        classes.grade_level, ' - ',
                        classes.section, ' ',
                        classes.class_description, ' '
                    ) AS grade_section,

                    CONCAT(
                        teachers.last_name, ', ',
                        teachers.first_name, ' ',
                        teachers.middle_name, ' ',
                        teachers.extension_name, ' '
                    ) AS adviser

            FROM students

                LEFT JOIN enrollees
                
                ON students.enrollee_id = enrollees.enrollee_id

                LEFT JOIN subjects

                ON subjects.student_id = students.student_id

                LEFT JOIN schedules

                ON subjects.subject_id = schedules.subject_id

                LEFT JOIN classes

                ON schedules.schedule_id = classes.schedule_id

                LEFT JOIN teachers

                ON classes.teacher_id = teachers.teacher_id

                INNER JOIN rooms
                
                ON schedules.schedule_id = rooms.schedule_id
                
                ORDER BY classes.grade_level DESC, classes.start_SY ASC"
                
            );

        } else if ($_SESSION['role'] == 1) {

            $class_schedule = $this->connection->prepare(
                            
                "SELECT

                    DISTINCT

                    classes.section_id AS section_id,
                    subjects.subject_title AS subject_title,
                    schedules.time AS subject_time,
                    schedules.days AS subject_days,
                    classes.start_SY AS start_SY,
                    classes.end_SY AS end_SY,

                    CONCAT(
                        rooms.room_code, ' - ',
                        rooms.room_description, ' '
                    ) AS class_room,

                    CONCAT(
                        classes.grade_level, ' - ',
                        classes.section, ' ',
                        classes.class_description, ' '
                    ) AS grade_section,

                    CONCAT(
                        teachers.last_name, ', ',
                        teachers.first_name, ' ',
                        teachers.middle_name, ' ',
                        teachers.extension_name, ' '
                    ) AS adviser

            FROM students

                LEFT JOIN enrollees
                
                ON students.enrollee_id = enrollees.enrollee_id

                LEFT JOIN subjects

                ON subjects.student_id = students.student_id

                LEFT JOIN schedules

                ON subjects.subject_id = schedules.subject_id

                LEFT JOIN classes

                ON schedules.schedule_id = classes.schedule_id

                LEFT JOIN teachers

                ON classes.teacher_id = teachers.teacher_id

                INNER JOIN rooms
                
                ON schedules.schedule_id = rooms.schedule_id

                WHERE teachers.teacher_id = '".$get_teacher_id['teacher_id']."'
                
                ORDER BY classes.grade_level DESC, classes.start_SY ASC"
                
            );

        } else if ($_SESSION['role'] == 2) {

            $class_schedule = $this->connection->prepare(
                            
                "SELECT

                    DISTINCT

                    classes.section_id AS section_id,
                    subjects.subject_title AS subject_title,
                    schedules.time AS subject_time,
                    schedules.days AS subject_days,
                    classes.start_SY AS start_SY,
                    classes.end_SY AS end_SY,

                    CONCAT(
                        rooms.room_code, ' - ',
                        rooms.room_description, ' '
                    ) AS class_room,

                    CONCAT(
                        classes.grade_level, ' - ',
                        classes.section, ' ',
                        classes.class_description, ' '
                    ) AS grade_section,

                    CONCAT(
                        teachers.last_name, ', ',
                        teachers.first_name, ' ',
                        teachers.middle_name, ' ',
                        teachers.extension_name, ' '
                    ) AS adviser

            FROM students

                LEFT JOIN enrollees
                
                ON students.enrollee_id = enrollees.enrollee_id

                LEFT JOIN subjects

                ON subjects.student_id = students.student_id

                LEFT JOIN schedules

                ON subjects.subject_id = schedules.subject_id

                LEFT JOIN classes

                ON schedules.schedule_id = classes.schedule_id

                LEFT JOIN teachers

                ON classes.teacher_id = teachers.teacher_id

                INNER JOIN rooms
                
                ON schedules.schedule_id = rooms.schedule_id

                WHERE students.student_id = '".$get_student_id['student_id']."'
                
                ORDER BY classes.grade_level DESC, classes.start_SY ASC"
                
            );

        }

        $class_schedule->execute();

        $class_schedule_lists = $class_schedule->fetchAll(PDO::FETCH_ASSOC);

        foreach ($class_schedule_lists as $rows) {

            ?>

                <tr>
                    <td class="text-sm align-middle text-bold"><?php echo $rows['subject_title']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['subject_days']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['subject_time']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['class_room']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['grade_section']?></td>
                    <?php
                        if ($_SESSION['role'] == 0) {
                            ?>
                                <td class="text-sm align-middle"><?php echo $rows['adviser']?></td>
                                <!-- <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown">
                                            <i class="fas fa-cogs mr-2"></i> Manage
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" role="menu">
                                            <a href="view-section?section_id=<?php echo $rows['section_id'] ?>" class="dropdown-item view-section-schedule"><i class="fas fa-eye mr-2"></i> Section</a>
                                            <a href="view-section-schedule?section_id=<?php echo $rows['section_id'] ?>" class="dropdown-item"><i class="fas fa-clock mr-2"></i> Schedules</a>
                                        </div>
                                    </div>
                                </td> -->
                            <?php
                        }
                    ?>
                    <td class="text-sm align-middle"><?php echo $rows['start_SY'] . '  -  ' . $rows['end_SY']  ?></td> 
                </tr>
            
            <?php

        }

    }

    public function class_monitoring() {

        $class_monitoring = $this->connection->prepare(
                            
            "SELECT
                
                sections.section_id AS section_id,
                sections.grade_level AS grade_level,
                sections.section AS section,
                sections.class_description AS class_description,
                sections.student_numbers AS student_numbers,

                CONCAT(
                    teachers.last_name, ', ',
                    teachers.first_name, ' ',
                    teachers.middle_name, '',
                    teachers.extension_name, ''
                ) AS adviser

            FROM sections

            INNER JOIN advisers

            ON sections.section_id = advisers.section_id
            
            INNER JOIN teachers

            ON advisers.teacher_id = teachers.teacher_id
            
            ORDER BY sections.class_description ASC"
            
        );

        $class_monitoring->execute();

        $class_monitoring_lists = $class_monitoring->fetchAll(PDO::FETCH_ASSOC);

        foreach ($class_monitoring_lists as $rows) {

            ?>

                <tr>
                    <td class="text-sm align-middle text-bold"><?php echo $rows['grade_level']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['section']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['class_description']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['adviser']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['student_numbers'] == "" ? 0 : $rows['student_numbers'] ?></td>
                </tr>
            
            <?php

        }

    }

    public function subject_lists() {

        $subject_lists = $this->connection->prepare(

            "SELECT 

                class_subjects.class_subject_id AS class_subject_id,
                class_subjects.subject_code AS subject_code,
                class_subjects.subject_title AS subject_title,
                class_subjects.units AS units,
                class_schedules.time AS subject_time,
                class_schedules.days AS subject_days
            
            FROM class_subjects

                LEFT JOIN class_schedules
                
                ON class_subjects.class_schedule_id = class_schedules.class_schedule_id
            
            GROUP BY class_subjects.class_subject_id"

        );

        $subject_lists->execute();

        $subjects = $subject_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($subjects as $rows) {

            ?>

                <tr>
                    <td hidden><?php echo $rows["class_subject_id"]; ?></td>
                    <td><small class="align-middle"><b><?php echo $rows["subject_code"]; ?></b></small></td>
                    <td><small class="align-middle"><?php echo $rows["subject_title"]; ?></b></small></td>
                    <td><small class="align-middle"><?php echo $rows["units"]; ?></b></small></td>
                    <td><small class="align-middle"><?php echo $rows["subject_time"]; ?></small></td>
                    <td><small class="align-middle"><?php echo $rows["days"]; ?></small></td>
                </tr>

            <?php

        }

    }

    public function manage_sections() {

        $section_manage = $this->connection->prepare(
                            
            "SELECT
            
                sections.section_id AS section_id,
                sections.grade_level AS grade_level,
                sections.section AS section,
                sections.class_description AS class_description,

                CONCAT(
                    teachers.last_name, ', ',
                    teachers.first_name, ' ',
                    teachers.middle_name, '',
                    teachers.extension_name, ''
                ) AS adviser

            FROM sections

            LEFT JOIN advisers

            ON sections.section_id = advisers.section_id
            
            LEFT JOIN teachers

            ON advisers.teacher_id = teachers.teacher_id
            
            ORDER BY sections.grade_level ASC, sections.class_description ASC"
            
        );

        $section_manage->execute();

        $section_lists = $section_manage->fetchAll(PDO::FETCH_ASSOC);

        foreach ($section_lists as $rows) {
            
            ?>

                <tr>
                    <td><small class="align-middle"><?php echo $rows["grade_level"]; ?></b></small></td>
                    <td><small class="align-middle"><?php echo $rows["section"]; ?></b></small></td>
                    <td><small class="align-middle"><?php echo $rows["class_description"]; ?></small></td>
                    <td><small class="align-middle"><?php echo $rows["adviser"]; ?></small></td>
                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-edit mr-2"></i> View / Edit
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" role="menu">
                                <a href="#" id="<?php echo $rows['section_id']; ?>" class="dropdown-item edit-schedule"><i class="fas fa-edit mr-2"></i> Edit Details</a>
                                <a href="view-section-schedule?section_id=<?php echo $rows['section_id'] ?>" class="dropdown-item"><i class="fas fa-clock mr-2"></i> View Schedules</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php

        }

    }

    public function select_teacher() {

        $section_lists = $this->connection->prepare(

            "SELECT 
            
                teachers.teacher_id AS teacher_id,
                teachers.position AS position,
                CONCAT(
                    teachers.last_name, ', ',
                    teachers.first_name, ' ',
                    teachers.middle_name, ' ',
                    teachers.extension_name, ' '
                ) AS adviser
            
            FROM teachers

            ORDER BY teachers.last_name"

        );

        $section_lists->execute();

        $sections = $section_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($sections as $rows) {

            ?><option value="<?php echo $rows['teacher_id']?>"><?php echo $rows['adviser'] . ' - ' . $rows['position']?></option><?php

        }

    }
    
}

$student_section = new SectionController()

?>
