<?php

class StudentSubjectsController extends Database  {
    
    public function student_subject_lists() {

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

        $lists_of_subjects = $this->connection->prepare(

            "SELECT 

                subjects.id AS id,
                subjects.subject_title AS subject_title,
                schedules.time AS subject_time,
                schedules.days AS subject_days,
                classes.start_SY AS start_SY,
                classes.end_SY AS end_SY,

                CONCAT(
                    classes.grade_level, ' - ',
                    classes.section, ' ',
                    classes.class_description, ' '
                ) AS class_sections,
                
                CONCAT(
                    teachers.last_name, ', ',
                    teachers.first_name, ' ',
                    teachers.middle_name, '',
                    teachers.extension_name, ''
                ) AS adviser,

                CONCAT(
                    rooms.room_code, ' - ',
                    rooms.room_description, ' '
                ) AS class_room
            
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
                
                LEFT JOIN rooms

                ON schedules.schedule_id = rooms.schedule_id
            
            WHERE subjects.student_id = '" . $student_subjects['student_id'] . "'
            
            ORDER BY classes.grade_level DESC, classes.start_SY ASC"                        
        );

        $lists_of_subjects->execute();

        $student_subjects = $lists_of_subjects->fetchAll(PDO::FETCH_ASSOC);

        foreach ($student_subjects as $rows) {

            ?>

                <tr>
                    <td class="text-sm align-middle text-bold"><?php echo $rows['subject_title']; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows['subject_days']; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows['adviser']; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows['class_sections']; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows['class_room']; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows['start_SY'] . ' - ' . $rows['end_SY'] ?></td>
                </tr>

            <?php

        }

    }
}

$student_subjects = new StudentSubjectsController()

?>
