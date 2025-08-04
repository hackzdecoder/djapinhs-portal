<?php

class TeacherClassHandle extends Database  {
    
    public function class_handle() {

        $class_handle = $this->connection->prepare(
        
            "SELECT teachers.teacher_id AS teacher_id

            FROM teachers 
            
            LEFT JOIN users
            
            ON users.user_id = teachers.user_id
            
            WHERE users.user_id = '". $_SESSION['user_id'] ."'"

        );

        $class_handle->execute();

        $get_teacher_id = $class_handle->fetch(PDO::FETCH_ASSOC);

        $class_handle_lists = $this->connection->prepare(
        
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
            
            WHERE teachers.teacher_id = '". $get_teacher_id['teacher_id'] . "'
            
            GROUP BY sections.class_description"

        );

        $class_handle_lists->execute();

        $class_handle_group = $class_handle_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach($class_handle_group AS $class_group) {

            ?>
                <div class="col-md-3">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Grade <?php echo $class_group['grade_level'] . ' - ' . $class_group['section'] . ' - ' . $class_group['class_description']; ?></h3>
                        </div>
                        <div class="card-body">
                            Student Numbers : <?php echo $class_group['student_numbers'] ?>
                            <div class="row justify-content-end mr-2">
                                <a href="view-section?section_id=<?php echo $class_group['section_id'] ?>">
                                    <div class="arrow-icon ">
                                        <i class="fas fa-arrow-right text-lg"></i>
                                    </div>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            <?php

        }

    }
}

$class_handle = new TeacherClassHandle()

?>
