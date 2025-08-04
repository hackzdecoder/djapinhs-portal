<?php

class SubjectManagementController extends Database  {
    
    public function total_students() {

        $students = $this->connection->prepare(
        
            "SELECT role from users WHERE role = 1"

        );

        $students->execute();

        $get_data_count = $students->rowCount();

        echo $get_data_count;

    }
}

    $subject_management = new SubjectManagementController()

?>
