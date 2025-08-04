<?php

class SubjectController extends Database  {

    public function subject_lists() {

        $subject_lists = $this->connection->prepare(

            "SELECT

                class_subjects.class_subject_id,
                class_subjects.subject_title AS subject_title,
                class_schedules.class_schedule_id AS class_schedule_id,
                class_schedules.time AS subject_days,
                class_schedules.days AS subject_time,
                
                CONCAT(
                    sections.grade_level, ' ',
                    sections.section, ' - ',
                    sections.class_description
                ) AS grade_section,
                CONCAT(
                    class_rooms.room_code, ' ',
                    class_rooms.room_description
                ) AS classroom,
                CONCAT(
                    teachers.last_name, ', ',
                    teachers.first_name, ' ',
                    teachers.middle_name, ' '
                ) AS adviser

            FROM sections

                INNER JOIN class_subjects ON sections.section_id = class_subjects.section_id
                LEFT JOIN class_schedules ON class_subjects.class_schedule_id = class_schedules.class_schedule_id
                LEFT JOIN class_rooms ON class_schedules.room_id = class_rooms.classroom_id
                LEFT JOIN teachers ON class_subjects.teacher_id = teachers.teacher_id
            
                ORDER BY sections.class_description ASC"

        );

        $subject_lists->execute();

        $subjects = $subject_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($subjects as $rows) {

            ?>

                <tr>
                    <td class="text-sm align-middle text-bold"><?php echo $rows['subject_title']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['adviser']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['grade_section']?></td>
                    <!-- <td class="text-sm align-middle"><?php echo $rows['subject_days']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['subject_time']?></td> -->
                    <td class="text-sm align-middle"><?php echo $rows['classroom']?></td>
                </tr>

            <?php

        }

    }
    
}

$subjects = new SubjectController()

?>
