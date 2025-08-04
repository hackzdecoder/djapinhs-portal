<?php

require('../databases/config/db.config.php');

class UploadGradesController extends Database  {

    protected function count_subject_grades_id() {

        // $subject_id = $this->connection->prepare(
                            
        //     "SELECT subject_grade_id FROM subject_grades ORDER BY subject_grade_id DESC LIMIT 1"
            
        // );

        // $subject_id->execute();

        // $schedule_section = $subject_id->fetch(PDO::FETCH_ASSOC);

        // return empty($schedule_section['subject_grade_id']) ? 0 : $schedule_section['subject_grade_id'];

        $generate_subject_grade_id = $this->connection->prepare("SELECT COUNT(*) as count FROM subject_grades ORDER BY subject_grade_id");

        $generate_subject_grade_id->execute();

        $subject_grade_id = $generate_subject_grade_id->fetch();

        return $subject_grade_id['count'];

    }

    public function add_subject() {

        if (isset($_REQUEST['add_subject'])) {

            $student_class_id = $this->connection->prepare(
                            
                "SELECT subject_title FROM subjects WHERE subject_id = '". $_REQUEST['subject_id'] ."'"
                
            );
    
            $student_class_id->execute();
    
            $student_id = $student_class_id->fetch(PDO::FETCH_ASSOC);

            echo json_encode($student_id);

        }

    }

    public function edit_grade(){

        if (isset($_REQUEST['edit_grade_form'])) {

            $edit_grade = $this->connection->prepare(

                "SELECT subject_grades.subject_grade_id,
                        subject_grades.average,
                        subject_grades.semester 
                
                FROM subject_grades 
                
                WHERE subject_grades.subject_grade_id = :subject_id"                        
            );

            $edit_grade->bindParam(':subject_id', $_REQUEST['subject_id'], PDO::PARAM_STR);
    
            $edit_grade->execute();
    
            $grade_details = $edit_grade->fetch(PDO::FETCH_ASSOC);

            if ($grade_details) {

                echo json_encode($grade_details);

                exit;

            } else {

                $response = array('status' => 0);

                echo json_encode($response);

            }

        }

    }

    public function save_grade() {

        if (isset($_REQUEST['grade_form'])) {

            $student_class_id = $this->connection->prepare(
                            
                "SELECT student_id FROM students WHERE enrollee_id = '". $_REQUEST['enrollee_id'] ."'"
                
            );
    
            $student_class_id->execute();
    
            $student_id = $student_class_id->fetch(PDO::FETCH_ASSOC);

            if ($_REQUEST['grade_form'] == 0) {

                $date_time_log = date("Y-m-d h:i:s a");

                $subject_grades_id = $this->count_subject_grades_id() + 1;

                $subject_grades = $this->connection->prepare(
            
                    "INSERT INTO subject_grades (subject_grade_id, subject_id, student_id, enrollee_id, teacher_id, average, semester, created_at, updated_at) 
                    
                    VALUES (:subject_grade_id, :subject_id, :student_id, :enrollee_id, :teacher_id, :average, :semester, :created_at, :updated_at)"

                );

                $subject_grades->bindParam(':subject_grade_id', $subject_grades_id);
                $subject_grades->bindParam(':subject_id', $_REQUEST['subject_id']);
                $subject_grades->bindParam(':student_id', $student_id['student_id']);
                $subject_grades->bindParam(':enrollee_id', $_REQUEST['enrollee_id']);
                $subject_grades->bindParam(':teacher_id', $_REQUEST['teacher_id']);
                $subject_grades->bindParam(':subject_grade_id', $subject_grades_id);
                $subject_grades->bindParam(':average', $_REQUEST['subject_grade']);
                $subject_grades->bindParam(':semester', $_REQUEST['grading_period']);
                $subject_grades->bindParam(':created_at', $date_time_log);
                $subject_grades->bindParam(':updated_at', $date_time_log);
                $subject_grades->execute();

                $response = array(
                    'icon' => 'success',
                    'title' => 'Successfully Saved',
                    'text' => 'Grade has been added to the database',
                );
    
                echo json_encode($response);

            }

        }

    }

    public function update_grade(){

        if (isset($_REQUEST['update_grade_form'])) {

            $date_time_log = date("Y-m-d h:i:s a");

            $update_grade = $this->connection->prepare(
                
                "UPDATE subject_grades SET 
                
                    average = :average,
                    semester = :semester,
                    updated_at = :updated_at

                WHERE subject_grade_id = :subject_grade_id"
                
            );
        

            $update_grade->bindParam(':subject_grade_id', $_REQUEST['subject_grade_id']);
            $update_grade->bindParam(':average', $_REQUEST['subject_grade']);
            $update_grade->bindParam(':semester', $_REQUEST['grading_period']);
            $update_grade->bindParam(':updated_at', $date_time_log);
            $update_grade->execute();

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Saved',
                'text' => 'Grade has been updated to the database',
            );

            echo json_encode($response);

        }

    }

    public function delete_grade() {

        if (isset($_REQUEST['delete_grade'])) {

            $delete_grade = $this->connection->prepare(

                "DELETE FROM subject_grades
                
                WHERE subject_grade_id = :delete_grade"

            );

            $delete_grade->bindParam(':delete_grade', $_REQUEST['delete_grade']);
            $delete_grade->execute();

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Deleted',
                'text' => 'Grade details has been deleted in the database',
            );

            echo json_encode($response);

        }

    }
}

$upload_grades = new UploadGradesController();
$upload_grades->add_subject();
$upload_grades->save_grade();
$upload_grades->edit_grade();
$upload_grades->update_grade();
$upload_grades->delete_grade();
?>
