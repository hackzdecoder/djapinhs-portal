<?php

class SchedulingController extends Database  {

    public function count_class_schedule_id() {

        $subject_id = $this->connection->prepare(
                            
            "SELECT class_schedule_id FROM class_schedules ORDER BY class_schedule_id DESC LIMIT 1"
            
        );

        $subject_id->execute();

        $schedule_section = $subject_id->fetch(PDO::FETCH_ASSOC);

        return $schedule_section['class_schedule_id'];

    }
    
    public function pending_enrollees() {

        $pending_enrollees = $this->connection->prepare(

            "SELECT enrollees.enrollee_id AS enrollee_id,
                    enrollees.user_id AS user_id,
                    enrollees.grade_lvl AS grade_lvl,
                    enrollees.lrn_no AS lrn_no,
                    enrollees.created_at AS created_at,
                    users.status AS status,

                    CONCAT(
                        personal_details.last_name, ', ',
                        personal_details.first_name, ' ',
                        personal_details.middle_name, ' ',
                        personal_details.extension_name, ' '
                    ) AS fullname,

                    CONCAT(
                        current_addresses.curr_house_no, ', ',
                        current_addresses.curr_sitio_street, ' ',
                        current_addresses.curr_barangay, ' ',
                        current_addresses.curr_municipality, ', ',
                        current_addresses.curr_province, ' ',
                        current_addresses.curr_zip_code, ' '
                    ) AS address

             FROM enrollees

             LEFT JOIN personal_details

             ON enrollees.enrollee_id = personal_details.enrollee_id

             LEFT JOIN current_addresses

             ON enrollees.enrollee_id = current_addresses.enrollee_id
             
             LEFT JOIN users

             ON enrollees.user_id = users.user_id
             
             WHERE users.status = 0
             
             ORDER BY enrollees.created_at DESC"

        );

        $pending_enrollees->execute();

        $pending_enrollees_lists = $pending_enrollees->fetchAll(PDO::FETCH_ASSOC);

        foreach ($pending_enrollees_lists as $rows) {

            ?>

                <tr>                 
                    <td class="text-sm align-middle text-bold"><?php echo $rows["lrn_no"]; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows["grade_lvl"]; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows["fullname"]; ?></td>
                    <td class="text-sm align-middle"><?php echo date("F d, Y", strtotime($rows['created_at'])) . ' ' . '('. date("h:i:s a", strtotime($rows['created_at'])) .')'; ?></td>
                    <td class="text-sm align-middle">
                        <?php
                            if ($rows["status"] == 0) {
                               ?><small class="badge badge-info"><i class="fas fa-clock"></i> Pending</small><?php
                            } else if ($rows["status"] == 1) {
                               ?><small class="badge badge-success"><i class="fas fa-check"></i> Enrolled</small><?php
                            }                        
                        ?>                        
                    </td>
                    <?php

                        if ($_SESSION['role'] == 0) {

                            ?>
                                <td>
                                    <a href="#" class="btn btn-primary btn-sm select-deploy" id="<?php echo $rows['enrollee_id']; ?>" data-toggle="modal" data-target="#deploy-selected-modal">
                                        <i class="fas fa-edit mr-1"></i> Deploy
                                    </a>
                                </td>
                            <?php
                        }
                    
                    ?>                     
                </tr>

            <?php

        }

    }

    public function select_sections() {

        $section_lists = $this->connection->prepare(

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
            
            GROUP BY sections.class_description"

        );

        $section_lists->execute();

        $sections = $section_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($sections as $rows) {

            // $validate_existing_section = $this->connection->prepare(
            
            //     "SELECT 

            //         classes.class_description 
                
            //     FROM classes
                
            //     WHERE
                    
            //         classes.section_id = '" . $rows['section_id'] . "' &&
            //         classes.class_description = '" . $rows['class_description'] . "'"
                
            // );

            // $validate_existing_section->execute();

            // $get_existing_section = $validate_existing_section->rowCount();

            // $get_existing_section > 0 ? print 'disabled' : '';

            ?><option value="<?php echo $rows['section_id']?>">Grade <?php echo $rows['grade_level'] . ' (' . $rows['section'] . ' - ' . $rows['class_description'] .') '?></option><?php

        }

    }

    public function select_teacher() {

        $section_lists = $this->connection->prepare(

            "SELECT 
            
                teachers.teacher_id AS teacher_id,
                CONCAT(
                    teachers.last_name, ', ',
                    teachers.first_name, ' ',
                    teachers.middle_name, ' ',
                    teachers.extension_name, ' '
                ) AS adviser
            
            FROM teachers
            
            GROUP BY teachers.teacher_id"

        );

        $section_lists->execute();

        $sections = $section_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($sections as $rows) {

            ?><option value="<?php echo $rows['teacher_id']?>"><?php echo $rows['adviser']?></option><?php

        }

    }

    public function schedule_management(){

        $lists_of_subjects_sched = $this->connection->prepare(

            "SELECT 

                class_subjects.class_subject_id,
                class_subjects.subject_title AS subject_title,
                class_schedules.class_schedule_id AS class_schedule_id,
                class_schedules.time AS subject_days,
                class_schedules.days AS subject_time,
                
                CONCAT(
                    sections.grade_level, ' ',
                    sections.section, ' - ',
                    sections.class_description, ' '
                ) AS grade_section,
                
                CONCAT(
                    class_rooms.room_code, ' ',
                    class_rooms.room_description, ' '
                ) AS classroom
            
            FROM sections

                INNER JOIN class_subjects

                ON sections.section_id = class_subjects.section_id

                LEFT JOIN class_schedules
                
                ON class_subjects.class_schedule_id = class_schedules.class_schedule_id
                
                LEFT JOIN class_rooms
                
                ON class_schedules.room_id = class_rooms.classroom_id
                
                ORDER BY sections.class_description ASC"

        );

        $lists_of_subjects_sched->execute();

        $subjects_sched = $lists_of_subjects_sched->fetchAll(PDO::FETCH_ASSOC);

        foreach ($subjects_sched as $rows) {

            ?>

                <tr>
                    <td class="text-sm align-middle text-bold"><?php echo $rows["subject_title"]; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows["subject_days"]; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows["subject_time"]; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows["classroom"]; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows["grade_section"]; ?></td>
                    <td>
                        <a href="#" class="btn btn-primary btn-sm edit-schedule" id="<?php echo $rows['class_schedule_id']; ?>" data-toggle="modal" data-target="#deploy-selected">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </td>
                </tr>

            <?php

        }

    }

    public function subject_management(){

        $manage_subjects = $this->connection->prepare(

            "SELECT 

                class_subjects.class_subject_id,
                class_subjects.subject_code AS subject_code,
                class_subjects.subject_title AS subject_title,
                class_subjects.units AS units,
                class_schedules.time AS subject_days,
                class_schedules.days AS subject_time,
                
                CONCAT(
                    class_rooms.room_code, ' ',
                    class_rooms.room_description, ' '
                ) AS classroom
            
            FROM sections

                INNER JOIN class_subjects

                ON sections.section_id = class_subjects.section_id

                LEFT JOIN class_schedules
                
                ON class_subjects.class_schedule_id = class_schedules.class_schedule_id
                
                LEFT JOIN class_rooms
                
                ON class_schedules.room_id = class_rooms.classroom_id
            
            GROUP BY class_subjects.class_subject_id"

        );

        $manage_subjects->execute();

        $subject_schedule = $manage_subjects->fetchAll(PDO::FETCH_ASSOC);

        foreach ($subject_schedule as $rows) {

            ?>

                <tr>
                    <td hidden></td>
                    <td><small class="align-middle"><?php echo $rows["subject_title"]; ?></b></small></td>
                    <td><small class="align-middle"><?php echo $rows["subject_days"]; ?></small></td>
                    <td><small class="align-middle"><?php echo $rows["subject_time"]; ?></small></td>
                    <td><small class="align-middle"><?php echo $rows["classroom"]; ?></small></td>
                    <td>
                        <a href="#" class="btn btn-primary btn-sm select-deploy" id="<?php echo $rows['class_subject_id']; ?>" data-toggle="modal" data-target="#deploy-selected">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </td>
                </tr>

            <?php

        }

    }

    public function section_subjects(){

        $manage_section_subjects = $this->connection->prepare(

            "SELECT 

                class_subjects.class_subject_id,
                class_subjects.subject_title AS subject_title,
                class_schedules.time AS subject_days,
                class_schedules.days AS subject_time,
                
                CONCAT(
                    class_rooms.room_code, ' ',
                    class_rooms.room_description, ' '
                ) AS classroom
            
            FROM sections

                INNER JOIN class_subjects

                ON sections.section_id = class_subjects.section_id

                LEFT JOIN class_schedules
                
                ON class_subjects.class_schedule_id = class_schedules.class_schedule_id
                
                LEFT JOIN class_rooms
                
                ON class_schedules.room_id = class_rooms.classroom_id

            WHERE class_subjects.section_id = '" . $_GET['section_id'] .  "'
            
            GROUP BY class_subjects.class_subject_id"

        );

        $manage_section_subjects->execute();

        $section_subjects = $manage_section_subjects->fetchAll(PDO::FETCH_ASSOC);

        foreach ($section_subjects as $rows) {

            ?>

                <tr>
                    <td class="text-sm align-middle text-bold"><?php echo $rows["subject_title"]; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows["subject_time"]; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows["subject_days"]; ?></td>                    
                    <td class="text-sm align-middle"><?php echo $rows["classroom"]; ?></td>
                </tr>

            <?php

        }

    }

    public function select_room() {

        $room_lists = $this->connection->prepare(

            "SELECT class_rooms.classroom_id AS classroom_id, 
                    class_rooms.room_code AS room_code,
                    class_rooms.room_description AS room_description
            
            FROM class_rooms GROUP BY class_rooms.classroom_id"

        );

        $room_lists->execute();

        $rooms = $room_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rooms as $rows) {

            ?><option value="<?php echo $rows['classroom_id']?>"><?php echo '('. $rows['room_code'] . ')' . ' - ' . $rows['room_description'] ?></option><?php

        }

    }

    public function room_lists(){

        $room_lists = $this->connection->prepare(

            "SELECT class_rooms.classroom_id AS classroom_id, 
                    class_rooms.room_code AS room_code,
                    class_rooms.room_description AS room_description
            
            FROM class_rooms GROUP BY class_rooms.classroom_id
            
            ORDER BY class_rooms.created_at DESC"

        );

        $room_lists->execute();

        $rooms = $room_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rooms as $rows) {

            ?>

                <tr>
                    <td class="text-sm align-middle text-bold"><?php echo $rows["room_code"]; ?></td>                    
                    <td class="text-sm align-middle"><?php echo $rows["room_description"]; ?></td>
                    <td class="text-sm align-middle">
                        <div class="btn-group">
                            <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-cogs mr-2"></i> Manage
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" role="menu">
                                <a href="#" class="dropdown-item"><i class="fas fa-clock mr-2"></i> View Schedules</a>
                                <a href="#" class="dropdown-item edit-room" id="<?php echo $rows['classroom_id'] ?>"><i class="fas fa-edit mr-2"></i> Edit</a>
                                <a href="#" class="dropdown-item delete-room" id="<?php echo $rows['classroom_id'] ?>"><i class="fas fa-trash mr-2"></i> Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php

        }

    }

}

$scheduler = new SchedulingController();

?>
