<?php

class StudentGradesController extends Database
{

    // SELECT teachers.teacher_id AS teacher_id

    //         FROM teachers

    //         LEFT JOIN users

    //         ON users.user_id = teachers.user_id

    //         WHERE users.user_id

    public function view_subjects_grades()
    {

        $student_grades = $this->connection->prepare(

            "SELECT subject_grades.subject_grade_id AS subject_grade_id,
                    subject_grades.subject_id AS subject_id, 
                    subject_grades.student_id AS student_id, 
                    subject_grades.enrollee_id AS enrollee_id, 
                    subject_grades.average AS average, 
                    subject_grades.semester AS semester

            FROM subject_grades 
            
            LEFT JOIN subjects
            
            ON subjects.subject_id = subject_grades.subject_id

            WHERE subjects.subject_id = '" . $_GET['subject_id'] . "'
            
            ORDER BY subject_grades.semester ASC"

        );

        $student_grades->execute();

        $grade_lists = $student_grades->fetchAll(PDO::FETCH_ASSOC);

        function formatNumberWithSuffix($number)
        {
            if (!is_numeric($number)) {
                return $number;
            }

            if ($number % 10 === 1 && $number % 100 !== 11) {
                return $number . 'st';
            } elseif ($number % 10 === 2 && $number % 100 !== 12) {
                return $number . 'nd';
            } elseif ($number % 10 === 3 && $number % 100 !== 13) {
                return $number . 'rd';
            } else {
                return $number . 'th';
            }
        }

        foreach ($grade_lists as $rows) {

            ?><small class="align-middle"> </small>

                <tr>
                    <td hidden><small class="align-middle"><?php echo $rows['subject_grade_id']; ?></small></td>
                    <td>
                        <small class="align-middle">
                            <?php


                            // Example usage:
                            echo formatNumberWithSuffix($rows['semester']);  // "1st"

                            ?>

                            Grading
                        </small>
                    </td>
                    <td><small class="align-middle"><?php echo $rows['average']; ?></small></td>
                    <?php

                    if ($_SESSION['role'] == 1) {

                    ?>
                        <td>
                            <a href="#" class="btn btn-info btn-sm edit-grade" id="<?php echo $rows['subject_grade_id']; ?>"><i class="fas fa-edit"></i> Edit</a>
                            <a href="#" class="btn btn-danger btn-sm delete-grade" id="<?php echo $rows['subject_grade_id']; ?>"><i class="fas fa-trash"></i> Delete</a>
                        </td>
                    <?php

                    }

                    ?>

                </tr>

            <?php

        }
    }

    public function total_average()
    {

        $get_total_avg = $this->connection->prepare(

            "SELECT SUM(subject_grades.average) / 4 AS average_total FROM subject_grades WHERE subject_grades.subject_id = '" . $_GET['subject_id'] . "'"
        );

        $get_total_avg->execute();

        $total_avg = $get_total_avg->fetch(PDO::FETCH_ASSOC);

        echo $total_avg['average_total'];
    }

    public function get_subject_title()
    {

        $get_total_avg = $this->connection->prepare(

            "SELECT subject_title AS subject_description FROM subjects WHERE subjects.subject_id = '" . $_GET['subject_id'] . "'"
        );

        $get_total_avg->execute();

        $total_avg = $get_total_avg->fetch(PDO::FETCH_ASSOC);

        echo $total_avg['subject_description'];
    }

    public function student_grade_lists()
    {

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

        $student_grades = $get_student_id->fetch(PDO::FETCH_ASSOC);

        $lists_of_grades = $this->connection->prepare(

            "SELECT 

                subjects.subject_id AS subject_id,
                subjects.subject_title AS subject_title,
                schedules.time AS subject_time,
                schedules.days AS subject_days,
                classes.start_SY AS start_SY,
                classes.end_SY AS end_SY,

                CONCAT(
                    classes.grade_level, ' ',
                    ' (', classes.section, ' - ',
                    classes.class_description, ') '
                ) AS class_sections,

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
                
                LEFT JOIN rooms

                ON schedules.schedule_id = rooms.schedule_id
            
            WHERE subjects.student_id = '" . $student_grades['student_id'] . "'
            
            ORDER BY classes.grade_level DESC, classes.start_SY ASC"
        );

        $lists_of_grades->execute();

        $student_grades = $lists_of_grades->fetchAll(PDO::FETCH_ASSOC);

        foreach ($student_grades as $rows) {

            ?>

                <tr>
                    <td class="text-sm align-middle text-bold"><?php echo $rows['subject_title']; ?></td>
                    <td class="text-sm align-middle">Grade - <?php echo $rows['class_sections']; ?></td>
                    <td class="text-sm align-middle"><?php echo $rows['start_SY'] . ' - ' . $rows['end_SY'] ?></td>
                    <td><a href="view-grades?subject_id=<?php echo $rows['subject_id'] ?>" class="btn btn-info btn-sm view-grades" id="<?php echo $rows['subject_id'] ?>"><i class="fas fa-eye mr-2"></i> View Grades</a></td>
                </tr>

            <?php

        }
    }

    public function generate_teacher_id()
    {

        $class_handle = $this->connection->prepare(

            "SELECT teachers.teacher_id AS teacher_id

            FROM teachers 
            
            LEFT JOIN users
            
            ON users.user_id = teachers.user_id
            
            WHERE users.user_id = '" . $_SESSION['user_id'] . "'"

        );

        $class_handle->execute();

        $get_teacher_id = $class_handle->fetch(PDO::FETCH_ASSOC);

        echo $get_teacher_id['teacher_id'];
    }
}

$student_grades = new StudentGradesController();

?>