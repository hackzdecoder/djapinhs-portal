<?php

class DashboardController extends Database  {

    public function total_teachers() {

        $students = $this->connection->prepare(
        
            "SELECT role from users WHERE role = 1 && status = 1"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }
    
    public function total_students() {

        $students = $this->connection->prepare(
        
            "SELECT 

            SUM(sections.student_numbers) AS total_students
            
            FROM advisers
            
            LEFT JOIN teachers
            
            ON advisers.teacher_id = teachers.teacher_id
            
            LEFT JOIN sections
            
            ON sections.section_id = advisers.section_id"

        );

        $students->execute();

        $get_data_count = $students->fetch();

        echo $get_data_count['total_students'];

    }

    public function handled_students() {

        $class_handle = $this->connection->prepare(
        
            "SELECT teachers.teacher_id AS teacher_id

            FROM teachers 
            
            LEFT JOIN users
            
            ON users.user_id = teachers.user_id
            
            WHERE users.user_id = '". $_SESSION['user_id'] ."'"

        );

        $class_handle->execute();

        $get_teacher_id = $class_handle->fetch(PDO::FETCH_ASSOC);

        $class_handle_count = $this->connection->prepare(
        
            "SELECT 

            sections.student_numbers AS student_numbers
            
            FROM advisers
            
            LEFT JOIN teachers
            
            ON advisers.teacher_id = teachers.teacher_id
            
            LEFT JOIN sections
            
            ON sections.section_id = advisers.section_id
            
            WHERE teachers.teacher_id = '".$get_teacher_id['teacher_id']."'"

        );

        $class_handle_count->execute();

        $get_data_count = $class_handle_count->fetch();

        echo $get_data_count['student_numbers'];

    }

    public function total_grade_seven_male() {

        $students = $this->connection->prepare(
        
            "SELECT enrollees.grade_lvl AS grade_lvl, 
                    personal_details.gender
            
            FROM enrollees 
            
            LEFT JOIN personal_details ON
            
            enrollees.enrollee_id = personal_details.enrollee_id
            
            WHERE personal_details.gender = 'Male'
            
            && enrollees.grade_lvl = 'G - VII'"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }

    public function total_grade_seven_female() {

        $students = $this->connection->prepare(
        
            "SELECT enrollees.grade_lvl AS grade_lvl, 
                    personal_details.gender 
            
            FROM enrollees 
            
            LEFT JOIN personal_details ON
            
            enrollees.enrollee_id = personal_details.enrollee_id
            
            WHERE personal_details.gender = 'Female'
            
            && enrollees.grade_lvl = 'G - VII'"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }

    public function total_grade_eight_male() {

        $students = $this->connection->prepare(
        
            "SELECT enrollees.grade_lvl AS grade_lvl, 
                    personal_details.gender 
            
            FROM enrollees 
            
            LEFT JOIN personal_details ON
            
            enrollees.enrollee_id = personal_details.enrollee_id
            
            WHERE personal_details.gender = 'Male'
            
            && enrollees.grade_lvl = 'G - VIII'"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }

    public function total_grade_eight_female() {

        $students = $this->connection->prepare(
        
            "SELECT enrollees.grade_lvl AS grade_lvl, 
                    personal_details.gender 
            
            FROM enrollees 
            
            LEFT JOIN personal_details ON
            
            enrollees.enrollee_id = personal_details.enrollee_id
            
            WHERE personal_details.gender = 'Female'
            
            && enrollees.grade_lvl = 'G - VIII'"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }

    public function total_grade_nine_male() {

        $students = $this->connection->prepare(
        
            "SELECT enrollees.grade_lvl AS grade_lvl, 
                    personal_details.gender 
            
            FROM enrollees 
            
            LEFT JOIN personal_details ON
            
            enrollees.enrollee_id = personal_details.enrollee_id
            
            WHERE personal_details.gender = 'Male'
            
            && enrollees.grade_lvl = 'G - IX'"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }

    public function total_grade_nine_female() {

        $students = $this->connection->prepare(
        
            "SELECT enrollees.grade_lvl AS grade_lvl, 
                    personal_details.gender 
            
            FROM enrollees 
            
            LEFT JOIN personal_details ON
            
            enrollees.enrollee_id = personal_details.enrollee_id
            
            WHERE personal_details.gender = 'Female'
            
            && enrollees.grade_lvl = 'G - IX'"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }

    public function total_grade_ten_male() {

        $students = $this->connection->prepare(
        
            "SELECT enrollees.grade_lvl AS grade_lvl, 
                    personal_details.gender 
            
            FROM enrollees 
            
            LEFT JOIN personal_details ON
            
            enrollees.enrollee_id = personal_details.enrollee_id
            
            WHERE personal_details.gender = 'Male'
            
            && enrollees.grade_lvl = 'G - X'"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }

    public function total_grade_ten_female() {

        $students = $this->connection->prepare(
        
            "SELECT enrollees.grade_lvl AS grade_lvl, 
                    personal_details.gender 
            
            FROM enrollees 
            
            LEFT JOIN personal_details ON
            
            enrollees.enrollee_id = personal_details.enrollee_id
            
            WHERE personal_details.gender = 'Female'
            
            && enrollees.grade_lvl = 'G - X'"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }

    public function student_no_males() {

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

            $student_male = $this->connection->prepare(
                
                "SELECT 

                    COUNT(*) AS count
                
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
                
                WHERE personal_details.gender = 'Male'"
            
            );

        } else if ($_SESSION['role'] == 1) {

            $student_male = $this->connection->prepare(
                
                "SELECT 

                    COUNT(*) AS count
                    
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
                    
                WHERE teachers.teacher_id = '".$get_teacher_id['teacher_id']."'
                
                AND personal_details.gender = 'Male'"
            
            );

        }

        $student_male->execute();

        $get_data_count = $student_male->fetch(PDO::FETCH_ASSOC);

        $total_count = $get_data_count['count'];

        echo $total_count;

    }

    public function student_no_females() {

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

            $student_female = $this->connection->prepare(
                
                "SELECT 

                    COUNT(*) AS count
                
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
                
                WHERE personal_details.gender = 'Female'");

        } else if ($_SESSION['role'] == 1) {

            $student_female = $this->connection->prepare(
                
                "SELECT 

                    COUNT(*) AS count
                    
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
                    
                WHERE teachers.teacher_id = '".$get_teacher_id['teacher_id']."'
                
                AND personal_details.gender = 'Female'"
            
            );

        }

        $student_female->execute();

        $get_data_count = $student_female->fetch(PDO::FETCH_ASSOC);

        $total_count = $get_data_count['count'];

        echo $total_count;
    }

    public function passing_grade_male(){

        $class_handle = $this->connection->prepare(
        
            "SELECT teachers.teacher_id AS teacher_id

            FROM teachers 
            
            LEFT JOIN users
            
            ON users.user_id = teachers.user_id
            
            WHERE users.user_id = '". $_SESSION['user_id'] ."'"

        );

        $class_handle->execute();

        $get_teacher_id = $class_handle->fetch(PDO::FETCH_ASSOC);

        $student_male = $this->connection->prepare(

            "SELECT 
            
                COUNT(DISTINCT CASE WHEN subject_grades.average >= 75 THEN students.student_id END) AS passed_count

            FROM students
                LEFT JOIN enrollees ON students.enrollee_id = enrollees.enrollee_id
                LEFT JOIN personal_details ON students.enrollee_id = personal_details.enrollee_id
                LEFT JOIN subject_grades ON students.student_id = subject_grades.student_id

            WHERE personal_details.gender = 'Male' 

            AND subject_grades.teacher_id = '".$get_teacher_id['teacher_id']."'"
            
        );

        $student_male->execute();

        $get_data_count = $student_male->fetch(PDO::FETCH_ASSOC);

        echo $get_data_count['passed_count'];
    }

    public function failed_grade_male(){

        $class_handle = $this->connection->prepare(
        
            "SELECT teachers.teacher_id AS teacher_id

            FROM teachers 
            
            LEFT JOIN users
            
            ON users.user_id = teachers.user_id
            
            WHERE users.user_id = '". $_SESSION['user_id'] ."'"

        );

        $class_handle->execute();

        $get_teacher_id = $class_handle->fetch(PDO::FETCH_ASSOC);

        $student_male = $this->connection->prepare(

            "SELECT 
            
                COUNT(DISTINCT CASE WHEN subject_grades.average < 75 THEN students.student_id END) AS failed_count

            FROM students
                LEFT JOIN enrollees ON students.enrollee_id = enrollees.enrollee_id
                LEFT JOIN personal_details ON students.enrollee_id = personal_details.enrollee_id
                LEFT JOIN subject_grades ON students.student_id = subject_grades.student_id

            WHERE personal_details.gender = 'Male' 

            AND subject_grades.teacher_id = '".$get_teacher_id['teacher_id']."'"
            
        );

        $student_male->execute();

        $get_data_count = $student_male->fetch(PDO::FETCH_ASSOC);

        echo $get_data_count['failed_count'];
    }

    public function passing_grade_female(){

        $class_handle = $this->connection->prepare(
        
            "SELECT teachers.teacher_id AS teacher_id

            FROM teachers 
            
            LEFT JOIN users
            
            ON users.user_id = teachers.user_id
            
            WHERE users.user_id = '". $_SESSION['user_id'] ."'"

        );

        $class_handle->execute();

        $get_teacher_id = $class_handle->fetch(PDO::FETCH_ASSOC);

        $student_female = $this->connection->prepare(

            "SELECT 
            
                COUNT(DISTINCT CASE WHEN subject_grades.average >= 75 THEN students.student_id END) AS passed_count

            FROM students
                LEFT JOIN enrollees ON students.enrollee_id = enrollees.enrollee_id
                LEFT JOIN personal_details ON students.enrollee_id = personal_details.enrollee_id
                LEFT JOIN subject_grades ON students.student_id = subject_grades.student_id

            WHERE personal_details.gender = 'Female' 

            AND subject_grades.teacher_id = '".$get_teacher_id['teacher_id']."'"

            );

        $student_female->execute();

        $get_data_count = $student_female->fetch(PDO::FETCH_ASSOC);

        echo $get_data_count['passed_count'];

    }

    public function failed_grade_female(){

        $class_handle = $this->connection->prepare(
        
            "SELECT teachers.teacher_id AS teacher_id

            FROM teachers 
            
            LEFT JOIN users
            
            ON users.user_id = teachers.user_id
            
            WHERE users.user_id = '". $_SESSION['user_id'] ."'"

        );

        $class_handle->execute();

        $get_teacher_id = $class_handle->fetch(PDO::FETCH_ASSOC);

        $student_female = $this->connection->prepare(

            "SELECT

                COUNT(DISTINCT CASE WHEN subject_grades.average < 75 THEN students.student_id END) AS failed_count

            FROM students
                LEFT JOIN enrollees ON students.enrollee_id = enrollees.enrollee_id
                LEFT JOIN personal_details ON students.enrollee_id = personal_details.enrollee_id
                LEFT JOIN subject_grades ON students.student_id = subject_grades.student_id

            WHERE personal_details.gender = 'Female' 

            AND subject_grades.teacher_id = '".$get_teacher_id['teacher_id']."'"

            );

        $student_female->execute();

        $get_data_count = $student_female->fetch(PDO::FETCH_ASSOC);

        echo $get_data_count['failed_count'];
        
    }
}

$dashboard = new DashboardController()

?>
