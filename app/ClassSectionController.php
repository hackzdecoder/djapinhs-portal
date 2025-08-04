<?php

require('../databases/config/db.config.php');

class ClassSectionController extends Database
{

    protected function count_student_id($length = 13)
    {

        // $characters = '0123456789';
        // $charactersLength = strlen($characters);
        // $randomID = '';

        // for ($i = 0; $i < $length; $i++) {
        //     $randomID .= $characters[rand(0, $charactersLength - 1)];
        // }

        // return $randomID;

        $generate_subject_id = $this->connection->prepare("SELECT COUNT(*) as count FROM students ORDER BY student_id");

        $generate_subject_id->execute();

        $subject_id = $generate_subject_id->fetch();

        return $subject_id['count'];
    }

    protected function count_subject_id()
    {

        $generate_subject_id = $this->connection->prepare("SELECT COUNT(*) as count FROM subjects ORDER BY subject_id");

        $generate_subject_id->execute();

        $subject_id = $generate_subject_id->fetch();

        return $subject_id['count'];
    }

    protected function count_schedule_id()
    {

        $generate_schedule_id = $this->connection->prepare("SELECT COUNT(*) as count FROM schedules ORDER BY schedule_id");

        $generate_schedule_id->execute();

        $schedule_id = $generate_schedule_id->fetch();

        return $schedule_id['count'];
    }

    protected function count_class_id()
    {

        $generate_class_id = $this->connection->prepare("SELECT COUNT(*) as count FROM classes ORDER BY class_id");

        $generate_class_id->execute();

        $class_id = $generate_class_id->fetch();

        return $class_id['count'];
    }

    protected function count_class_room_id()
    {

        $generate_class_room_id = $this->connection->prepare("SELECT COUNT(*) as count FROM class_rooms ORDER BY classroom_id");

        $generate_class_room_id->execute();

        $class_room_id = $generate_class_room_id->fetch();

        return $class_room_id['count'];
    }

    protected function count_section_id()
    {

        $generate_section_id = $this->connection->prepare("SELECT COUNT(*) as count FROM sections ORDER BY section_id");

        $generate_section_id->execute();

        $section_id = $generate_section_id->fetch();

        return $section_id['count'];
    }

    protected function count_subject_schedule_id()
    {

        $generate_section_schedule_id = $this->connection->prepare(

            "SELECT
             
                COUNT(*) as count

            FROM class_subjects

                LEFT JOIN class_schedules

                ON class_subjects.class_schedule_id = class_schedules.class_schedule_id

                LEFT JOIN class_rooms

                ON class_schedules.room_id = class_rooms.classroom_id"

        );

        $generate_section_schedule_id->execute();

        $section_schedule_id = $generate_section_schedule_id->fetch();

        return $section_schedule_id['count'];
    }

    public function sections_grade($gradeLevel = 'VII')
    {

        if (isset($_REQUEST['gradeLevel'])) {

            $grade_section = $this->connection->prepare(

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
                
                WHERE sections.grade_level = :gradeLevel
                
                GROUP BY sections.class_description"

            );

            $grade_section->bindParam(':gradeLevel', $_REQUEST['gradeLevel'], PDO::PARAM_STR);
            $grade_section->execute();

            $section_lists = $grade_section->fetchAll(PDO::FETCH_ASSOC);

            if ($section_lists) {

                echo json_encode($section_lists);

                exit;
            } else {

                $response = array('status' => 0);

                echo json_encode($response);
            }
        }
    }

    // SELECT DISTINCT CASE WHEN classes.grade_level = 'VII' THEN 'Value for VII' WHEN classes.grade_level = 'VIII' THEN 'Value for VIII' WHEN classes.grade_level = 'IX' THEN 'Value for IX' WHEN classes.grade_level = 'X' THEN 'Value for X' ELSE 'Default Value' END AS result FROM classes WHERE -- classes.student_id = 'STUDENT_ID-001' classes.grade_level IN ('VII', 'VIII', 'IX', 'X');

    public function deploy_student()
    {

        if (isset($_REQUEST['selected_section'])) {

            $scheduling_section = $this->connection->prepare(

                "SELECT
                
                    sections.section AS section,
                    sections.class_description AS class_description,
                    class_subjects.class_subject_id AS class_subject_id,
                    class_subjects.section_id AS section_id,
                    class_subjects.teacher_id AS teacher_id,
                    class_subjects.subject_title AS subject_title,
                    class_schedules.time AS subject_days,
                    class_schedules.days AS subject_time,
                    class_rooms.classroom_id AS classroom_id,
                    teachers.position AS position,

                    CONCAT(
                        class_rooms.room_code, ', ',
                        class_rooms.room_description, ' '
                    ) AS room,

                    CONCAT(
                        teachers.last_name, ', ',
                        teachers.first_name, ' ',
                        teachers.middle_name, '',
                        teachers.extension_name, ''
                    ) AS adviser
                
                FROM sections

                    LEFT JOIN class_subjects

                    ON sections.section_id = class_subjects.section_id
                    
                    LEFT JOIN teachers
                    
                    ON class_subjects.teacher_id = teachers.teacher_id

                    LEFT JOIN class_schedules
                    
                    ON class_subjects.class_schedule_id = class_schedules.class_schedule_id
                    
                    LEFT JOIN class_rooms
                    
                    ON class_schedules.room_id = class_rooms.classroom_id
                    
                    WHERE class_schedules.section_id = :selected_section"

            );

            $scheduling_section->bindParam(':selected_section', $_REQUEST['selected_section'], PDO::PARAM_STR);

            $scheduling_section->execute();

            $schedule_section = $scheduling_section->fetchAll(PDO::FETCH_ASSOC);

            if ($schedule_section) {

                echo json_encode($schedule_section);

                exit;
            } else {

                $response = array('status' => 0);

                echo json_encode($response);
            }
        } else if (isset($_REQUEST['section_selected'])) {

            // Subject Query

            $scheduling_section = $this->connection->prepare(

                "SELECT

                    class_subjects.teacher_id AS teacher_id,
                    class_subjects.subject_title AS subject_title,
                    class_schedules.days AS subject_days,
                    class_schedules.time AS subject_time,
                    class_rooms.classroom_id AS classroom_id,
                    class_rooms.room_code AS room_code,
                    class_rooms.room_description AS room_description,
                    sections.grade_level AS grade_level,
                    sections.section_id AS section_id,
                    sections.section AS section,
                    sections.class_description AS class_description
                
                FROM sections

                    INNER JOIN class_subjects

                    ON sections.section_id = class_subjects.section_id

                    LEFT JOIN class_schedules
                    
                    ON class_subjects.class_schedule_id = class_schedules.class_schedule_id

                    LEFT JOIN class_rooms
                    
                    ON class_schedules.room_id = class_rooms.classroom_id
                    
                WHERE class_schedules.section_id = :selected_section
                
                GROUP BY class_subjects.class_subject_id"

            );

            $scheduling_section->bindParam(':selected_section', $_REQUEST['section_selected'], PDO::PARAM_STR);

            $scheduling_section->execute();

            $schedule_section = $scheduling_section->fetchAll(PDO::FETCH_ASSOC);

            if ($schedule_section) {

                $date_time_log = date("Y-m-d h:i:s a");

                $student_id = 'STUDENT_ID-' . str_pad($this->count_student_id() + 1, 3, '0', STR_PAD_LEFT);

                $last_subject_id = $this->count_subject_id();

                $last_schedule_id = $this->count_schedule_id();

                $last_class_id = $this->count_class_id();

                $last_room_id = $this->count_class_room_id();

                $modified_subject_id = [];

                // Student Query

                $get_student_id = $this->connection->prepare(

                    "SELECT 
                    
                        students.student_id AS student_id,
                        enrollees.enrollee_id AS enrollee_id
        
                    FROM students 
                    
                        LEFT JOIN enrollees
                        
                        ON students.enrollee_id = enrollees.enrollee_id
                        
                        LEFT JOIN users
                        
                        ON enrollees.user_id = users.user_id
                    
                    WHERE users.user_id = '" . $_REQUEST['user_id'] . "'"
                );

                $get_student_id->execute();

                $get_existing_student_id = $get_student_id->fetch(PDO::FETCH_ASSOC);

                $get_student = $get_student_id->rowCount();

                if ($get_student > 0) {

                    $validate_existing_section = $this->connection->prepare(

                        "SELECT 
        
                            COUNT(*) AS count,

                            classes.grade_level AS grade_level
                        
                        FROM classes
                        
                        WHERE
                        
                        classes.section_id = :section_id &&
                        classes.student_id = :student_id"

                    );

                    $validate_existing_section->bindParam(':section_id', $_REQUEST['section_selected'], PDO::PARAM_STR);
                    $validate_existing_section->bindParam(':student_id', $get_existing_student_id['student_id'], PDO::PARAM_STR);

                    $validate_existing_section->execute();

                    $get_existing_section = $validate_existing_section->fetch(PDO::FETCH_ASSOC);

                    if ($get_existing_section['count'] > 0) {

                        $response = array(
                            'status' => 0,
                            'icon' => 'warning',
                            'title' => 'Grade Level is not valid',
                            'text' => 'You cannot select previous Grade Level or Section, please select other options',
                        );

                        echo json_encode($response);

                    } else {

                        // Validate Existing Grade Level

                        // $validate_existing_grade_level = $this->connection->prepare(

                        //     "SELECT DISTINCT 

                        //         CASE 
                        //             WHEN classes.grade_level = 'VII' THEN 'VII' 
                        //             WHEN classes.grade_level = 'VIII' THEN 'VIII' 
                        //             WHEN classes.grade_level = 'IX' THEN 'IX' 
                        //             WHEN classes.grade_level = 'X' THEN 'X' 

                        //         ELSE 'Invalid Grade Level' 

                        //         END AS grade_level,

                        //     FROM classes 

                        //     WHERE

                        //         classes.student_id = :student_id                                
                        //         AND classes.section_id = :section_id
                        //         AND classes.grade_level IN ('VII', 'VIII', 'IX', 'X')"

                        // );

                        // $get_existing_grade_level = $validate_existing_grade_level->fetch(PDO::FETCH_ASSOC);

                        $validate_section = $this->connection->prepare(

                            "SELECT grade_level, student_numbers FROM sections WHERE sections.section_id = :section_id"

                        );

                        $validate_section->bindParam(':section_id', $_REQUEST['section_selected'], PDO::PARAM_STR);
                        $validate_section->execute();

                        $get_section = $validate_section->fetch(PDO::FETCH_ASSOC);

                        $validate_existing_grade_level = $this->connection->prepare(

                            "SELECT DISTINCT

                                classes.grade_level
    
                            FROM classes 

                            WHERE classes.student_id = :student_id
                            
                            AND classes.grade_level = :grade_level"

                        );

                        $validate_existing_grade_level->bindParam(':student_id', $get_existing_student_id['student_id'], PDO::PARAM_STR);
                        $validate_existing_grade_level->bindParam(':grade_level', $get_section['grade_level'], PDO::PARAM_STR);
                        $validate_existing_grade_level->execute();

                        $get_existing_grade_level = $validate_existing_grade_level->fetch(PDO::FETCH_ASSOC);

                        if ($get_section['student_numbers'] == 45) {

                            $response = array(
                                'status' => 0,
                                'icon' => 'warning',
                                'title' => 'This section has reached maximum 45 students',
                                'text' => 'Proceed to other sections available',
                            );

                            echo json_encode($response);

                        } else {

                            switch (!empty($get_existing_grade_level['grade_level'])) {

                                case 'VII':
    
                                    $response = array(
                                        'status' => 0,
                                        'icon' => 'warning',
                                        'title' => 'Grade VII Level is not valid',
                                        'text' => 'You cannot select previous Grade Level or Section, please select other options',
                                    );
    
                                    echo json_encode($response);
    
                                    break;
    
                                case 'VIII':
    
                                    $response = array(
                                        'status' => 0,
                                        'icon' => 'warning',
                                        'title' => 'Grade VIII Level is not valid',
                                        'text' => 'You cannot select previous Grade Level or Section, please select other options',
                                    );
    
                                    echo json_encode($response);
    
                                    break;
    
                                case 'IX':
    
                                    $response = array(
                                        'status' => 0,
                                        'icon' => 'warning',
                                        'title' => 'Grade IX Level is not valid',
                                        'text' => 'You cannot select previous Grade Level or Section, please select other options',
                                    );
    
                                    echo json_encode($response);
    
                                    break;
    
                                case 'X':
    
                                    $response = array(
                                        'status' => 0,
                                        'icon' => 'warning',
                                        'title' => 'Grade X Level is not valid',
                                        'text' => 'You cannot select previous Grade Level or Section, please select other options',
                                    );
    
                                    echo json_encode($response);
    
                                    break;
    
                                default:
    
                                    $set_grade_level = 'G - ' . $get_section['grade_level'];
    
                                    $update_grade_level = $this->connection->prepare(
    
                                        "UPDATE enrollees SET 
    
                                        grade_lvl = :grade_lvl,
                                        updated_at = :updated_at
    
                                        WHERE enrollee_id = :enrollee_id"
    
                                    );
    
                                    $update_grade_level->bindParam(':enrollee_id', $get_existing_student_id['enrollee_id'], PDO::PARAM_STR);
                                    $update_grade_level->bindParam(':grade_lvl', $set_grade_level);
                                    $update_grade_level->bindParam(':updated_at', $date_time_log);
                                    $update_grade_level->execute();
    
                                    $student_update_grade_level = $this->connection->prepare(
    
                                        "UPDATE students SET 
    
                                        section_id = :current_grade_section_id,
                                        current_grade_section_id = :current_grade_section_id,
                                        updated_at = :updated_at
    
                                        WHERE student_id = :student_id"
    
                                    );
    
                                    $student_update_grade_level->bindParam(':student_id', $get_existing_student_id['student_id']);
                                    $student_update_grade_level->bindParam(':current_grade_section_id', $_REQUEST['section_selected']);
                                    $student_update_grade_level->bindParam(':updated_at', $date_time_log);
                                    $student_update_grade_level->execute();
    
                                    $set_activate_account = $this->connection->prepare(
    
                                        "UPDATE users SET 
    
                                        status = :status,
    
                                        updated_at = :updated_at
    
                                        WHERE user_id = :user_id"
    
                                    );
    
                                    $setActivate = 1;
    
                                    $set_activate_account->bindParam(':user_id', $_REQUEST['user_id']);
                                    $set_activate_account->bindParam(':status', $setActivate);
                                    $set_activate_account->bindParam(':updated_at', $date_time_log);
                                    $set_activate_account->execute();
    
                                    // // Count Student
    
                                    $existing_section_count_student = $this->connection->prepare(
    
                                        "SELECT DISTINCT
            
                                            classes.section_id AS section_id
                
                                        FROM classes 
            
                                        WHERE classes.student_id = :student_id"
    
                                    );
    
                                    $existing_section_count_student->bindParam(':student_id', $get_existing_student_id['student_id'], PDO::PARAM_STR);
                                    $existing_section_count_student->execute();
    
                                    $count_remove_student_section = $existing_section_count_student->fetch(PDO::FETCH_ASSOC);
    
                                    // Remove existing student_number
    
                                    $update_remove_count_student_section = $this->connection->prepare(
    
                                        "SELECT sections.student_numbers AS student_numbers FROM sections WHERE sections.section_id = :section_selected"
    
                                    );
    
                                    $update_remove_count_student_section->bindParam(':section_selected', $count_remove_student_section['section_id'], PDO::PARAM_STR);
                                    $update_remove_count_student_section->execute();
    
                                    $student_remove_student_count = $update_remove_count_student_section->fetch(PDO::FETCH_ASSOC);
    
                                    $remove_count_student = max(0, $student_remove_student_count['student_numbers'] - 1);
    
                                    $set_remove_student_no = $this->connection->prepare(
    
                                        "UPDATE sections SET 
    
                                        student_numbers = :student_numbers,
    
                                        updated_at = :updated_at
    
                                        WHERE section_id = :section_id"
    
                                    );
    
                                    $set_remove_student_no->bindParam(':section_id', $count_remove_student_section['section_id']);
                                    $set_remove_student_no->bindParam(':student_numbers', $remove_count_student);
                                    $set_remove_student_no->bindParam(':updated_at', $date_time_log);
                                    $set_remove_student_no->execute();
    
                                    // Add Student Number
    
                                    $update_add_count_student_section = $this->connection->prepare(
    
                                        "SELECT sections.student_numbers AS student_numbers FROM sections WHERE sections.section_id = :section_selected"
    
                                    );
    
                                    $update_add_count_student_section->bindParam(':section_selected', $_REQUEST['section_selected'], PDO::PARAM_STR);
                                    $update_add_count_student_section->execute();
    
                                    $student_add_student_count = $update_add_count_student_section->fetch(PDO::FETCH_ASSOC);
    
                                    $add_student_count = intval($student_add_student_count['student_numbers'] + 1);
    
                                    $set_add_student_no = $this->connection->prepare(
    
                                        "UPDATE sections SET 
    
                                        student_numbers = :student_numbers,
    
                                        updated_at = :updated_at
    
                                        WHERE section_id = :section_id"
    
                                    );
    
                                    $set_add_student_no->bindParam(':section_id', $_REQUEST['section_selected']);
                                    $set_add_student_no->bindParam(':student_numbers', $add_student_count);
                                    $set_add_student_no->bindParam(':updated_at', $date_time_log);
                                    $set_add_student_no->execute();
    
                                    // Subject Query
    
                                    $insertSubjectsQuery = "INSERT INTO subjects (subject_id, student_id, subject_title, created_at, updated_at) VALUES ";
    
                                    $insertSubjectsValues = [];
    
                                    // Schedule Query
    
                                    $insertScheduleQuery = "INSERT INTO schedules (schedule_id, subject_id, student_id, room_id, time, days, created_at, updated_at) VALUES ";
    
                                    $insertScheduleValues = [];
    
                                    // Classes Query
    
                                    $insertClassesQuery = "INSERT INTO classes (class_id, teacher_id, section_id, schedule_id, student_id, grade_level, section, class_description, start_SY, end_SY, created_at, updated_at) VALUES ";
    
                                    $insertClassesValues = [];
    
                                    // Room Query
    
                                    $insertRoomQuery = "INSERT INTO rooms (room_id, schedule_id, room_code, room_description, created_at, updated_at) VALUES ";
    
                                    $insertRoomValues = [];
    
                                    foreach ($schedule_section as $rows) {
    
                                        $last_subject_id++;
    
                                        $modified_subject_id[] = $last_subject_id;
    
                                        $insertSubjectsValues[] = "(
                                            '" . 'SUBJECT_ID-' . str_pad($last_subject_id, 3, '0', STR_PAD_LEFT) . "',
                                            '" . $get_existing_student_id['student_id'] . "',
                                            '" . $rows['subject_title'] . "',
                                            '" . $date_time_log . "', 
                                            '" . $date_time_log . "')";
                                    }
    
                                    $insertSubjectsQuery .= implode(", ", $insertSubjectsValues);
    
                                    $this->connection->exec($insertSubjectsQuery);
    
                                    foreach ($modified_subject_id as $key => $modified_subject_row) {
    
                                        $schedule_rows = $schedule_section[$key];
    
                                        $last_schedule_id++;
    
                                        $modified_schedule_id[] = $last_schedule_id;
    
                                        $insertScheduleValues[] = "(
                                            '" . 'SCHED_ID-' . str_pad($last_schedule_id, 3, '0', STR_PAD_LEFT) . "',
                                            '" . 'SUBJECT_ID-' . str_pad($modified_subject_row, 3, '0', STR_PAD_LEFT) . "',
                                            '" . $get_existing_student_id['student_id'] . "',
                                            '" . $schedule_rows['classroom_id'] . "',  
                                            '" . $schedule_rows['subject_time'] . "',
                                            '" . $schedule_rows['subject_days'] . "',
                                            '" . $date_time_log . "', 
                                            '" . $date_time_log . "')";
                                    }
    
                                    $insertScheduleQuery .= implode(", ", $insertScheduleValues);
    
                                    $this->connection->exec($insertScheduleQuery);
    
                                    foreach ($modified_schedule_id as $key => $modified_classes_row) {
    
                                        $classes_row = $schedule_section[$key];
                                        $last_class_id++;
                                        $last_schedule_id++;
    
                                        $insertClassesValues[] = "(
                                            '" . 'CLASS_ID-' . str_pad($last_class_id, 3, '0', STR_PAD_LEFT) . "',
                                            '" . $classes_row['teacher_id'] . "', 
                                            '" . $_REQUEST['section_selected'] . "',
                                            '" . 'SCHED_ID-' . str_pad($modified_classes_row, 3, '0', STR_PAD_LEFT) . "',
                                            '" . $get_existing_student_id['student_id'] . "',
                                            '" . $classes_row['grade_level'] . "', 
                                            '" . $classes_row['section'] . "',
                                            '" . $classes_row['class_description'] . "',
                                            '" . date('Y') . "',
                                            '" . date('Y', strtotime(date('Y') . '+1 year')) . "',
                                            '" . $date_time_log . "', 
                                            '" . $date_time_log . "')";
                                    }
    
                                    $insertClassesQuery .= implode(", ", $insertClassesValues);
    
                                    $this->connection->exec($insertClassesQuery);
    
                                    foreach ($modified_schedule_id as $key => $modified_rooms_row) {
    
                                        $rooms_row = $schedule_section[$key];
                                        $last_room_id++;
                                        $last_schedule_id++;
    
                                        $insertRoomValues[] = "(
                                            '" . 'CLASSROOM_ID-' . str_pad($last_room_id, 3, '0', STR_PAD_LEFT) . "',
                                            '" . 'SCHED_ID-' . str_pad($modified_rooms_row, 3, '0', STR_PAD_LEFT) . "',
                                            '" . $rooms_row['room_code'] . "',
                                            '" . $rooms_row['room_description'] . "', 
                                            '" . $date_time_log . "', 
                                            '" . $date_time_log . "')";
                                    }
    
                                    $insertRoomQuery .= implode(", ", $insertRoomValues);
    
                                    $this->connection->exec($insertRoomQuery);
    
                                    $response = array(
                                        'icon' => 'success',
                                        'title' => 'Successfully Saved',
                                        'text' => 'Student schedule has been successfully set',
                                    );
    
                                    echo json_encode($response);
    
                                    exit;
    
                                    break;
                            }

                        }
                    }
                } else {

                    $validate_starting_grade = $this->connection->prepare(

                        "SELECT grade_level, student_numbers FROM sections WHERE sections.section_id = :section_id"

                    );

                    $validate_starting_grade->bindParam(':section_id', $_REQUEST['section_selected'], PDO::PARAM_STR);
                    $validate_starting_grade->execute();

                    $start_grade = $validate_starting_grade->fetch(PDO::FETCH_ASSOC);

                    if ($start_grade['student_numbers'] == 45) {

                        $response = array(
                            'status' => 0,
                            'icon' => 'warning',
                            'title' => 'This section has reached maximum 45 students',
                            'text' => 'Proceed to other sections available',
                        );

                        echo json_encode($response);

                    } else {

                        switch ($start_grade['grade_level']) {

                            case 'VIII':
    
                                $response = array(
                                    'status' => 0,
                                    'icon' => 'warning',
                                    'title' => 'Grade VIII Level is not valid',
                                    'text' => 'You cannot select Grade Level or Section, please select other options',
                                );
    
                                echo json_encode($response);
    
                                break;
    
                            case 'IX':
    
                                $response = array(
                                    'status' => 0,
                                    'icon' => 'warning',
                                    'title' => 'Grade IX Level is not valid',
                                    'text' => 'You cannot select previous Grade Level or Section, please select other options',
                                );
    
                                echo json_encode($response);
    
                                break;
    
                            case 'X':
    
                                $response = array(
                                    'status' => 0,
                                    'icon' => 'warning',
                                    'title' => 'Grade IX Level is not valid',
                                    'text' => 'You cannot select previous Grade Level or Section, please select other options',
                                );
    
                                echo json_encode($response);
    
                                break;
    
                            default:
    
                                $enrollee_details = $this->connection->prepare(
        
                                    "INSERT INTO students (student_id, enrollee_id, section_id, current_grade_section_id, created_at, updated_at) 
                                    
                                    VALUES (:student_id, :enrollee_id, :section_id, :current_grade_section_id, :created_at, :updated_at)"
        
                                );
        
                                $enrollee_details->bindParam(':student_id', $student_id);
                                $enrollee_details->bindParam(':enrollee_id', $_REQUEST['enrollee_id']);
                                $enrollee_details->bindParam(':section_id', $_REQUEST['section_selected']);
                                $enrollee_details->bindParam(':current_grade_section_id', $_REQUEST['section_selected']);
                                $enrollee_details->bindParam(':created_at', $date_time_log);
                                $enrollee_details->bindParam(':updated_at', $date_time_log);
                                $enrollee_details->execute();
        
                                $set_activate_account = $this->connection->prepare(
        
                                    "UPDATE users SET 
                
                                    status = :status,
                
                                    updated_at = :updated_at
                
                                    WHERE user_id = :user_id"
        
                                );
        
                                $setDeactivate = 1;
        
                                $set_activate_account->bindParam(':user_id', $_REQUEST['user_id']);
                                $set_activate_account->bindParam(':status', $setDeactivate);
                                $set_activate_account->bindParam(':updated_at', $date_time_log);
                                $set_activate_account->execute();
        
        
                                // Count Student
        
                                $student_count = $this->connection->prepare(
        
                                    "SELECT student_numbers FROM sections WHERE sections.section_id = '" . $_REQUEST['section_selected'] . "'"
        
                                );
        
                                $student_count->execute();
        
                                $count_student = $student_count->fetch(PDO::FETCH_ASSOC);
        
                                $add_student_count = $count_student['student_numbers'] + 1;
        
        
                                $set_add_student_no = $this->connection->prepare(
        
                                    "UPDATE sections SET 
        
                                    student_numbers = :student_numbers,
        
                                    updated_at = :updated_at
        
                                    WHERE section_id = :section_id"
        
                                );
        
                                $set_add_student_no->bindParam(':section_id', $_REQUEST['section_selected']);
                                $set_add_student_no->bindParam(':student_numbers', $add_student_count);
                                $set_add_student_no->bindParam(':updated_at', $date_time_log);
                                $set_add_student_no->execute();
        
        
                                // Subject Query
        
                                $insertSubjectsQuery = "INSERT INTO subjects (subject_id, student_id, subject_title, created_at, updated_at) VALUES ";
        
                                $insertSubjectsValues = [];
        
                                // Schedule Query
        
                                $insertScheduleQuery = "INSERT INTO schedules (schedule_id, subject_id, student_id, room_id, time, days, created_at, updated_at) VALUES ";
        
                                $insertScheduleValues = [];
        
                                // Classes Query
        
                                $insertClassesQuery = "INSERT INTO classes (class_id, teacher_id, section_id, schedule_id, student_id, grade_level, section, class_description, start_SY, end_SY, created_at, updated_at) VALUES ";
        
                                $insertClassesValues = [];
        
                                // Room Query
        
                                $insertRoomQuery = "INSERT INTO rooms (room_id, schedule_id, room_code, room_description, created_at, updated_at) VALUES ";
        
                                $insertRoomValues = [];
        
                                foreach ($schedule_section as $rows) {
        
                                    $last_subject_id++;
        
                                    $modified_subject_id[] = $last_subject_id;
        
                                    $insertSubjectsValues[] = "(
                                        '" . 'SUBJECT_ID-' . str_pad($last_subject_id, 3, '0', STR_PAD_LEFT) . "',
                                        '" . $student_id . "',
                                        '" . $rows['subject_title'] . "',
                                        '" . $date_time_log . "', 
                                        '" . $date_time_log . "')";
                                }
        
                                $insertSubjectsQuery .= implode(", ", $insertSubjectsValues);
        
                                $this->connection->exec($insertSubjectsQuery);
        
                                foreach ($modified_subject_id as $key => $modified_subject_row) {
        
                                    $schedule_rows = $schedule_section[$key];
        
                                    $last_schedule_id++;
        
                                    $modified_schedule_id[] = $last_schedule_id;
        
                                    $insertScheduleValues[] = "(
                                        '" . 'SCHED_ID-' . str_pad($last_schedule_id, 3, '0', STR_PAD_LEFT) . "',
                                        '" . 'SUBJECT_ID-' . str_pad($modified_subject_row, 3, '0', STR_PAD_LEFT) . "',
                                        '" . $student_id . "',
                                        '" . $schedule_rows['classroom_id'] . "',  
                                        '" . $schedule_rows['subject_time'] . "',
                                        '" . $schedule_rows['subject_days'] . "',
                                        '" . $date_time_log . "', 
                                        '" . $date_time_log . "')";
                                }
        
                                $insertScheduleQuery .= implode(", ", $insertScheduleValues);
        
                                $this->connection->exec($insertScheduleQuery);
        
                                foreach ($modified_schedule_id as $key => $modified_classes_row) {
        
                                    $classes_row = $schedule_section[$key];
                                    $last_class_id++;
                                    $last_schedule_id++;
        
                                    $insertClassesValues[] = "(
                                        '" . 'CLASS_ID-' . str_pad($last_class_id, 3, '0', STR_PAD_LEFT) . "',
                                        '" . $classes_row['teacher_id'] . "', 
                                        '" . $_REQUEST['section_selected'] . "',
                                        '" . 'SCHED_ID-' . str_pad($modified_classes_row, 3, '0', STR_PAD_LEFT) . "',
                                        '" . $student_id . "',
                                        '" . $classes_row['grade_level'] . "', 
                                        '" . $classes_row['section'] . "',
                                        '" . $classes_row['class_description'] . "',
                                        '" . date('Y') . "',
                                        '" . date('Y', strtotime(date('Y') . '+1 year')) . "',
                                        '" . $date_time_log . "', 
                                        '" . $date_time_log . "')";
                                }
        
                                $insertClassesQuery .= implode(", ", $insertClassesValues);
        
                                $this->connection->exec($insertClassesQuery);
        
                                foreach ($modified_schedule_id as $key => $modified_rooms_row) {
        
                                    $rooms_row = $schedule_section[$key];
                                    $last_room_id++;
                                    $last_schedule_id++;
        
                                    $insertRoomValues[] = "(
                                        '" . 'CLASSROOM_ID-' . str_pad($last_room_id, 3, '0', STR_PAD_LEFT) . "',
                                        '" . 'SCHED_ID-' . str_pad($modified_rooms_row, 3, '0', STR_PAD_LEFT) . "',
                                        '" . $rooms_row['room_code'] . "',
                                        '" . $rooms_row['room_description'] . "', 
                                        '" . $date_time_log . "', 
                                        '" . $date_time_log . "')";
                                }
        
                                $insertRoomQuery .= implode(", ", $insertRoomValues);
        
                                $this->connection->exec($insertRoomQuery);
        
                                $response = array(
                                    'icon' => 'success',
                                    'title' => 'Successfully Saved',
                                    'text' => 'Student schedule has been successfully set',
                                );
        
                                echo json_encode($response);
    
                            break;

                        }

                    }
                    
                }

            } else {

                $response = array('status' => 0);

                echo json_encode($response);
            }
        }
    }

    public function selected_enrollee()
    {

        if (isset($_REQUEST['selectedStudent'])) {

            $enrollee_details = $this->connection->prepare(

                "SELECT 
                    
                    enrollees.enrollee_id AS enrollee_id,
                    enrollees.user_id AS user_id,
                    enrollees.lrn_no AS lrn_no,
                    enrollees.created_at AS created_at,
                    personal_details.last_name AS last_name,
                    personal_details.first_name AS first_name,
                    personal_details.middle_name AS middle_name,
                    personal_details.extension_name AS extension_name,
                    users.status AS status

                FROM enrollees

                LEFT JOIN personal_details

                ON enrollees.enrollee_id = personal_details.enrollee_id
                
                LEFT JOIN users

                ON enrollees.user_id = users.user_id
                
                WHERE enrollees.enrollee_id = :selected_enrollee"

            );

            $enrollee_details->bindParam(':selected_enrollee', $_REQUEST['selectedStudent'], PDO::PARAM_STR);

            $enrollee_details->execute();

            $enrollee_info = $enrollee_details->fetchAll(PDO::FETCH_ASSOC);

            if ($enrollee_info) {

                echo json_encode($enrollee_info);
            } else {

                $response = array('status' => 0);

                echo json_encode($response);
            }
        }
    }

    public function selected_enrollee_id()
    {

        if (isset($_REQUEST['enrolleeIds'])) {

            $enrollee_details = $this->connection->prepare(

                "SELECT 
                    
                    enrollees.enrollee_id AS enrollee_id,
                    users.user_id AS user_id

                FROM enrollees

                LEFT JOIN personal_details

                ON enrollees.enrollee_id = personal_details.enrollee_id
                
                LEFT JOIN users

                ON enrollees.user_id = users.user_id
                
                WHERE enrollees.enrollee_id = :selected_enrollee"

            );

            $enrollee_details->bindParam(':selected_enrollee', $_REQUEST['enrolleeIds'], PDO::PARAM_STR);

            $enrollee_details->execute();

            $enrollee_info = $enrollee_details->fetch(PDO::FETCH_ASSOC);

            if ($enrollee_info) {

                echo json_encode($enrollee_info);
            } else {

                $response = array('status' => 0);

                echo json_encode($response);
            }
        }
    }

    public function edit_schedule()
    {

        if (isset($_REQUEST['edit_schedule'])) {

            try {

                $edit_schedule_details = $this->connection->prepare(

                    "SELECT
                    
                        class_subjects.class_subject_id AS class_subject_id,
                        class_subjects.subject_title AS subject_title,
                        class_subjects.teacher_id AS teacher_id,
                        class_schedules.class_schedule_id AS class_schedule_id,
                        class_schedules.section_id AS section_id,
                        class_schedules.time AS time,
                        class_schedules.days AS days,
                        class_rooms.classroom_id AS classroom_id,
                        class_rooms.room_code AS room_code,
                        class_rooms.room_description AS room_description

                    FROM class_subjects

                        LEFT JOIN class_schedules

                        ON class_subjects.class_schedule_id = class_schedules.class_schedule_id

                        LEFT JOIN class_rooms

                        ON class_schedules.room_id = class_rooms.classroom_id
                        
                    WHERE class_schedules.class_schedule_id = :class_schedule_id

                    GROUP BY class_subjects.class_subject_id"

                );

                $edit_schedule_details->bindParam(':class_schedule_id', $_REQUEST['edit_schedule']);
                $edit_schedule_details->execute();

                $schedule_details = $edit_schedule_details->fetch(PDO::FETCH_ASSOC);

                if ($schedule_details) {
                    echo json_encode($schedule_details);
                } else {
                    echo "No results found.";
                }
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function generate_room_code()
    {

        if (isset($_REQUEST['selected_room'])) {

            $generate_room_code = $this->connection->prepare("SELECT classroom_id, room_code FROM class_rooms WHERE classroom_id = '" . $_REQUEST['selected_room'] . "'");

            $generate_room_code->execute();

            $room_code = $generate_room_code->fetch(PDO::FETCH_ASSOC);

            echo json_encode($room_code);
        }
    }

    public function save_schedule()
    {

        if (isset($_REQUEST['schedule_form'])) {

            // $class_section_schedule_id = $this->count_subject_schedule_id() + 1;

            $class_schedule_id = 'SCHED_ID-' . str_pad($this->count_subject_schedule_id() + 1, 3, '0', STR_PAD_LEFT);
            $class_subject_id = 'SUBJECT_ID-' . str_pad($this->count_subject_schedule_id() + 1, 3, '0', STR_PAD_LEFT);

            $room_id = $_POST['room_description'];
            $section_id = $_POST['select_section'];
            $teacher_id = $_POST['select_teacher'];

            $subject_title = $_POST['subject_title'];
            $time = $_POST['time_schedule'];
            $days = $_POST['schedule_days'];
            $date_time_log = date("Y-m-d h:i:s a");

            if ($_REQUEST['schedule_form'] == 0) {

                try {

                    $max_subject = $this->connection->prepare(

                        "SELECT

                            COUNT(*) AS count

                        FROM class_subjects

                        LEFT JOIN class_schedules 
                            
                        ON class_subjects.class_subject_id = class_schedules.class_schedule_id

                        WHERE class_subjects.section_id = :section_id"

                    );

                    $max_subject->bindParam(':section_id', $section_id, PDO::PARAM_STR);
                    $max_subject->execute();

                    $max_subject->rowCount();

                    $max_subject_input = $max_subject->fetch(PDO::FETCH_ASSOC);

                    if ($max_subject_input['count'] == 8) {

                        $response = array(
                            'status' => 0,
                            'icon' => 'warning',
                            'title' => 'Max subject input is invalid',
                            'text' => 'The maximum number of subjects has been reached',
                        );

                        echo json_encode($response);
                    } else {

                        $prevent_from_duplication = $this->connection->prepare(

                            "SELECT
    
                                class_subjects.subject_title AS subject_title,
                                class_subjects.section_id AS section_id
    
                            FROM
    
                                class_subjects
    
                                LEFT JOIN class_schedules 
                                
                                ON class_subjects.class_subject_id = class_schedules.class_schedule_id
    
                            WHERE
    
                                class_subjects.subject_title = :subject_title &&
                                class_subjects.section_id = :section_id"

                        );

                        $prevent_from_duplication->bindParam(':subject_title', $subject_title, PDO::PARAM_STR);
                        $prevent_from_duplication->bindParam(':section_id', $section_id, PDO::PARAM_STR);
                        $prevent_from_duplication->execute();

                        $prevent_from_duplication->rowCount();

                        $prevent_subject_duplication = $prevent_from_duplication->fetch(PDO::FETCH_ASSOC);

                        if ($prevent_subject_duplication > 0) {

                            $response = array(
                                'status' => 0,
                                'icon' => 'warning',
                                'title' => 'Subject title invalid',
                                'text' => 'Subject title has already exists',
                            );

                            echo json_encode($response);
                        } else {

                            $class_schedules = $this->connection->prepare(

                                "INSERT INTO class_schedules (class_schedule_id, section_id, room_id, time, days, created_at, updated_at) 
                                
                                VALUES (:class_schedule_id, :section_id, :room_id, :time, :days, :created_at, :updated_at)"

                            );

                            $class_schedules->bindParam(':class_schedule_id', $class_schedule_id);
                            $class_schedules->bindParam(':section_id', $section_id);
                            $class_schedules->bindParam(':room_id', $room_id);
                            $class_schedules->bindParam(':time', $time);
                            $class_schedules->bindParam(':days', $days);
                            $class_schedules->bindParam(':created_at', $date_time_log);
                            $class_schedules->bindParam(':updated_at', $date_time_log);
                            $class_schedules->execute();

                            $class_subjects = $this->connection->prepare(

                                "INSERT INTO class_subjects (class_subject_id, class_schedule_id, section_id, teacher_id, subject_title, created_at, updated_at) 
                                
                                VALUES (:class_subject_id, :class_schedule_id, :section_id, :teacher_id, :subject_title, :created_at, :updated_at)"

                            );

                            $class_subjects->bindParam(':class_subject_id', $class_subject_id);
                            $class_subjects->bindParam(':class_schedule_id', $class_schedule_id);
                            $class_subjects->bindParam(':section_id', $section_id);
                            $class_subjects->bindParam(':teacher_id', $teacher_id);
                            $class_subjects->bindParam(':subject_title', $subject_title);
                            $class_subjects->bindParam(':created_at', $date_time_log);
                            $class_subjects->bindParam(':updated_at', $date_time_log);
                            $class_subjects->execute();

                            $response = array(
                                'icon' => 'success',
                                'title' => 'Successfully Saved',
                                'text' => 'Schedule has been inserted to the database',
                            );

                            echo json_encode($response);
                        }
                    }
                } catch (PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
            } else if ($_REQUEST['schedule_form'] == 1) {

                try {

                    $update_class_schedules = $this->connection->prepare(

                        "UPDATE class_schedules SET 

                            section_id = :section_id,
                            room_id = :room_id,
                            time = :time,
                            days = :days,
                            updated_at = :updated_at

                        WHERE class_schedule_id = :schedule_id"

                    );

                    $update_class_schedules->bindParam(':schedule_id', $_REQUEST['class_schedule_id']);
                    $update_class_schedules->bindParam(':section_id', $section_id);
                    $update_class_schedules->bindParam(':room_id', $room_id);
                    $update_class_schedules->bindParam(':time', $time);
                    $update_class_schedules->bindParam(':days', $days);
                    $update_class_schedules->bindParam(':updated_at', $date_time_log);
                    $update_class_schedules->execute();

                    $update_class_subjects = $this->connection->prepare(

                        "UPDATE class_subjects
                            
                        SET 
                            section_id = :section_id,
                            teacher_id = :teacher_id,
                            subject_title = :subject_title,
                            updated_at = :updated_at

                        WHERE class_subject_id = :class_subject_id"

                    );

                    $update_class_subjects->bindParam(':class_subject_id', $_REQUEST['class_subject_id']);
                    $update_class_subjects->bindParam(':section_id', $section_id);
                    $update_class_subjects->bindParam(':teacher_id', $teacher_id);
                    $update_class_subjects->bindParam(':subject_title', $subject_title);
                    $update_class_subjects->bindParam(':updated_at', $date_time_log);
                    $update_class_subjects->execute();

                    // $update_schedules = $this->connection->prepare(

                    //     "UPDATE schedules SET 

                    //         room_id = :room_id,
                    //         time = :time,
                    //         days = :days,
                    //         updated_at = :updated_at

                    //     WHERE schedule_id = :schedule_id"

                    // );                

                    // $update_schedules->bindParam(':schedule_id', $_REQUEST['class_schedule_id']);
                    // $update_schedules->bindParam(':room_id', $room_id);
                    // $update_schedules->bindParam(':time', $time);
                    // $update_schedules->bindParam(':days', $days);
                    // $update_schedules->bindParam(':updated_at', $date_time_log);
                    // $update_schedules->execute();                    

                    // $update_subjects = $this->connection->prepare(

                    //     "UPDATE subjects

                    //     SET 

                    //         subject_title = :subject_title,
                    //         updated_at = :updated_at

                    //     WHERE subject_id = :subject_id"

                    // );                

                    // $update_subjects->bindParam(':subject_id', $_REQUEST['class_subject_id']);
                    // $update_subjects->bindParam(':subject_title', $subject_title);
                    // $update_subjects->bindParam(':updated_at', $date_time_log);
                    // $update_subjects->execute();

                    $response = array(
                        'icon' => 'success',
                        'title' => 'Successfully Saved',
                        'text' => 'Schedule has been updated to the database',
                    );

                    echo json_encode($response);
                } catch (PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
            }
        }
    }

    public function edit_section()
    {

        if (isset($_REQUEST['edit_section'])) {

            try {

                $edit_section_details = $this->connection->prepare(

                    "SELECT

                        advisers.teacher_id AS teacher_id,
                        sections.section_id AS section_id,
                        sections.grade_level AS grade_level,
                        sections.section AS section,
                        sections.class_description AS class_description

                    FROM sections

                    INNER JOIN advisers

                    ON sections.section_id = advisers.section_id
                    
                    WHERE sections.section_id = :section_id
                    
                    GROUP BY sections.class_description"

                );

                $edit_section_details->bindParam(':section_id', $_REQUEST['edit_section']);
                $edit_section_details->execute();

                $section_details = $edit_section_details->fetch(PDO::FETCH_ASSOC);

                if ($section_details) {

                    echo json_encode($section_details);
                } else {

                    echo "No results found.";
                }
            } catch (PDOException $e) {

                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function save_section()
    {

        if (isset($_REQUEST['section_form'])) {

            $class_section_id = 'SECTION_ID-' . str_pad($this->count_section_id() + 1, 3, '0', STR_PAD_LEFT);

            $set_student_no = 0;
            $date_time_log = date("Y-m-d h:i:s a");

            if ($_REQUEST['section_form'] == 0) {

                $validate_section = $this->connection->prepare(

                    "SELECT sections.grade_level, 
                            sections.section, 
                            advisers.teacher_id FROM sections
                    
                    LEFT JOIN advisers
                    
                    ON sections.section_id = advisers.section_id
                    
                    WHERE 
                    
                    advisers.teacher_id = '" . $_REQUEST['select_teacher'] . "' &&
                    sections.grade_level = '" . $_REQUEST['grade_level'] . "' &&
                    sections.section = '" . $_REQUEST['grade_section'] . "' &&
                    sections.class_description = '" . $_REQUEST['class_description'] . "'"

                );

                $validate_section->execute();

                $get_section_validate = $validate_section->rowCount();

                if ($get_section_validate > 0) {

                    $response = array(
                        'status' => 0,
                        'icon' => 'warning',
                        'title' => 'Invalid Section',
                        'text' => 'Please select other section',
                    );

                    echo json_encode($response);
                } else {

                    $prevent_from_duplication = $this->connection->prepare(

                        "SELECT 

                            COUNT(*) AS count
                                
                        FROM sections
                        
                        LEFT JOIN advisers
                        
                        ON sections.section_id = advisers.section_id
                        
                        WHERE 
                        
                        sections.class_description = :class_description &&
                        sections.section = :section"

                    );

                    $prevent_from_duplication->bindParam(':section', $_REQUEST['grade_section'], PDO::PARAM_STR);
                    $prevent_from_duplication->bindParam(':class_description', $_REQUEST['class_description'], PDO::PARAM_STR);
                    $prevent_from_duplication->execute();

                    $prevent_section_duplication = $prevent_from_duplication->fetch(PDO::FETCH_ASSOC);

                    if ($prevent_section_duplication['count'] > 0) {

                        $response = array(
                            'status' => 0,
                            'icon' => 'warning',
                            'title' => 'Section invalid',
                            'text' => 'Section has already exists',
                        );

                        echo json_encode($response);
                    } else {

                        $class_section = $this->connection->prepare(

                            "INSERT INTO sections (section_id, grade_level, section, class_description, student_numbers, created_at, updated_at)
    
                            VALUES (:section_id, :grade_level, :section, :class_description, :student_numbers, :created_at, :updated_at)"

                        );

                        $class_section->bindParam(':section_id', $class_section_id);
                        $class_section->bindParam(':grade_level', $_REQUEST['grade_level']);
                        $class_section->bindParam(':section', $_REQUEST['grade_section']);
                        $class_section->bindParam(':class_description', $_REQUEST['class_description']);
                        $class_section->bindParam(':student_numbers', $set_student_no);
                        $class_section->bindParam(':created_at', $date_time_log);
                        $class_section->bindParam(':updated_at', $date_time_log);
                        $class_section->execute();

                        $class_adviser = $this->connection->prepare(

                            "INSERT INTO advisers (section_id, teacher_id, created_at, updated_at) 
                            
                            VALUES (:section_id, :teacher_id, :created_at, :updated_at)"

                        );

                        $class_adviser->bindParam(':section_id', $class_section_id);
                        $class_adviser->bindParam(':teacher_id', $_REQUEST['select_teacher']);
                        $class_adviser->bindParam(':created_at', $date_time_log);
                        $class_adviser->bindParam(':updated_at', $date_time_log);
                        $class_adviser->execute();

                        $response = array(
                            'status' => 1,
                            'icon' => 'success',
                            'title' => 'Successfully Saved',
                            'text' => 'Section has been inserted to the database',
                        );

                        echo json_encode($response);
                    }
                }
            } else if ($_REQUEST['section_form'] == 1) {

                $update_class_section = $this->connection->prepare(

                    "UPDATE sections SET 
                    
                        grade_level = :grade_level,
                        section = :section,
                        class_description = :class_description,
                        updated_at = :updated_at

                    WHERE section_id = :section_id"

                );

                $update_class_section->bindParam(':section_id', $_REQUEST['section_form_id']);
                $update_class_section->bindParam(':grade_level', $_REQUEST['grade_level']);
                $update_class_section->bindParam(':section', $_REQUEST['grade_section']);
                $update_class_section->bindParam(':class_description', $_REQUEST['class_description']);
                $update_class_section->bindParam(':updated_at', $date_time_log);
                $update_class_section->execute();


                $update_class_adviser = $this->connection->prepare(

                    "UPDATE advisers SET 
                    
                        section_id = :section_id,
                        teacher_id = :teacher_id,
                        updated_at = :updated_at

                    WHERE section_id = :section_id"

                );

                $update_class_adviser->bindParam(':section_id', $_REQUEST['section_form_id']);
                $update_class_adviser->bindParam(':teacher_id', $_REQUEST['select_teacher']);
                $update_class_adviser->bindParam(':updated_at', $date_time_log);
                $update_class_adviser->execute();

                $response = array(
                    'icon' => 'success',
                    'title' => 'Successfully Saved',
                    'text' => 'Section has been updated to the database',
                );

                echo json_encode($response);
            }
        }
    }

    public function edit_room() {

        if (isset($_REQUEST['edit_room'])) {

            $edit_room_details = $this->connection->prepare(

                "SELECT classroom_id,
                        room_code,
                        room_description
                
                FROM class_rooms
                
                WHERE classroom_id = :classroom_id"
            );

            $edit_room_details->bindParam(':classroom_id', $_REQUEST['edit_room_id'], PDO::PARAM_STR);
            $edit_room_details->execute();

            $room_details = $edit_room_details->fetch(PDO::FETCH_ASSOC);

            echo json_encode($room_details);

        }

    }

    public function save_room()
    {

        if (isset($_REQUEST['room_form'])) {

            $generate_id = 'ROOM_ID-' . str_pad($this->count_class_room_id() + 1, 3, '0', STR_PAD_LEFT);

            $date_time_log = date("Y-m-d h:i:s a");

            if ($_REQUEST['room_form'] == 0) {

                $class_adviser = $this->connection->prepare(

                    "INSERT INTO class_rooms (classroom_id, room_code, room_description, created_at, updated_at) 
                    
                    VALUES (:classroom_id, :room_code, :room_description, :created_at, :updated_at)"

                );

                $class_adviser->bindParam(':classroom_id', $generate_id);
                $class_adviser->bindParam(':room_code', $_REQUEST['class_room_code']);
                $class_adviser->bindParam(':room_description', $_REQUEST['class_room_description']);
                $class_adviser->bindParam(':created_at', $date_time_log);
                $class_adviser->bindParam(':updated_at', $date_time_log);
                $class_adviser->execute();

                $response = array(
                    'icon' => 'success',
                    'title' => 'Successfully Saved',
                    'text' => 'Room has been inserted to the database',
                );

                echo json_encode($response);

            } else if ($_REQUEST['room_form'] == 1) {
                
                $update_classroom = $this->connection->prepare(
                    "UPDATE class_rooms  SET 
                        room_code = :room_code,
                        room_description = :room_description,
                        updated_at = :updated_at
                    WHERE classroom_id = :classroom_id"
                );
            
                $update_classroom->bindParam(':classroom_id', $_REQUEST['classroom_id']);
                $update_classroom->bindParam(':room_code', $_REQUEST['class_room_code']);
                $update_classroom->bindParam(':room_description', $_REQUEST['class_room_description']);
                $update_classroom->bindParam(':updated_at', $date_time_log);
                $update_classroom->execute();

                $response = array(
                    'icon' => 'success',
                    'title' => 'Successfully Saved',
                    'text' => 'Room has been inserted to the database',
                );

                echo json_encode($response);
                
            }
        }
    }

    public function delete_room() {

        if (isset($_REQUEST['delete_room_id'])) {

            $delete_classroom = $this->connection->prepare("DELETE FROM class_rooms WHERE classroom_id = :classroom_id");

            $delete_classroom->bindParam(':classroom_id', $_REQUEST['delete_room_id']);
            $delete_classroom->execute();

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Deleted',
                'text' => 'Room has been deleted from the database',
            );

            echo json_encode($response);

        }

    }
}

$sections = new ClassSectionController();

$sections->sections_grade();
$sections->selected_enrollee();
$sections->selected_enrollee_id();
$sections->generate_room_code();
$sections->deploy_student();
$sections->edit_schedule();
$sections->save_schedule();
$sections->edit_section();
$sections->save_section();
$sections->edit_room();
$sections->delete_room();
$sections->save_room();
