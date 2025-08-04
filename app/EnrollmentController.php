<?php

require('../databases/config/db.config.php');

class EnrollmentController extends Database
{

    protected function generate_id($length = 6)
    {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;
    }

    public function count_total_users()
    {

        // $user_id = $this->connection->prepare(

        //     "SELECT role from users ORDER BY user_id ASC"

        // );

        // $user_id->execute();

        // $generate_user_id = $user_id->rowCount();

        // return $generate_user_id;


        $users = $this->connection->prepare("SELECT COUNT(*) as count FROM users ORDER BY user_id");

        $users->execute();

        $generate_user_id = $users->fetch();

        return $generate_user_id['count'];
    }

    public function enrollee_save()
    {

        if (isset($_REQUEST['enrollee_form_data'])) {

            // Users insert query users

            $get_student_id = $this->connection->prepare(

                "SELECT 
                
                    users.email AS email_address,
                    students.student_id AS student_id
    
                FROM students 
                
                    LEFT JOIN enrollees
                    
                    ON students.enrollee_id = enrollees.enrollee_id
                    
                    LEFT JOIN users
                    
                    ON enrollees.user_id = users.user_id
                
                WHERE users.email = '" . $_REQUEST['email_address'] . "'"
            );

            $get_student_id->execute();

            $get_student = $get_student_id->rowCount();

            if ($get_student > 0) {

                $validate_student = $get_student_id->fetch(PDO::FETCH_ASSOC);

                if (empty($validate_student['email_address'])) {

                    $response = array(
                        'status' => 'error',
                        'icon' => 'warning',
                        'title' => 'Invalid Email Address',
                        'text' => 'Please make sure that you have a valid email address or ask the administrator',
                    );

                    echo json_encode($response);
                    
                } else if (empty($validate_student['email_address']) || $validate_student['email_address'] != $_REQUEST['email_address']) {

                    $response = array(
                        'status' => 'error',
                        'icon' => 'warning',
                        'title' => 'Invalid Email Address',
                        'text' => 'Please make sure that you have a valid email address or ask the administrator',
                    );

                    echo json_encode($response);

                } else {

                    $enrollee_id = $_REQUEST['enrollee_id'];

                    $date_time_log = date("Y-m-d h:i:s a");

                    $get_student_id = $this->connection->prepare(

                        "SELECT 
                        
                            students.student_id AS student_id,
                            enrollees.user_id AS user_id
            
                        FROM students 
                        
                            LEFT JOIN enrollees
                            
                            ON students.enrollee_id = enrollees.enrollee_id
                            
                            LEFT JOIN users
                            
                            ON enrollees.user_id = users.user_id
                        
                        WHERE students.student_id = '" . $validate_student['student_id'] . "'"
                    );

                    $get_student_id->execute();

                    $get_student_userid = $get_student_id->fetch(PDO::FETCH_ASSOC);

                    // Enrollee Insert Query

                    $update_enrollee_data = $this->connection->prepare(
                        "UPDATE enrollees SET 
                            lrn_no = :lrn_no,
                            returning_student = :returning_student,
                            grade_lvl = :grade_lvl,
                            if_senior_hs = :if_senior_hs,
                            track = :track,
                            strand = :strand,
                            semester = :semester,
                            updated_at = :updated_at
                        WHERE enrollee_id = :enrollee_id"
                    );

                    $semester = empty($_REQUEST['track']) || empty($_REQUEST['strand']) ? null : $_REQUEST['selectSemester'];
                    $track = empty($_REQUEST['track']) ? null : $_REQUEST['track'];
                    $strand = empty($_REQUEST['strand']) ? null : $_REQUEST['strand'];

                    $update_enrollee_data->bindParam(':enrollee_id', $enrollee_id);
                    $update_enrollee_data->bindParam(':lrn_no', $_REQUEST['learner_ref_no']);
                    $update_enrollee_data->bindParam(':returning_student', $_REQUEST['returning']);
                    $update_enrollee_data->bindParam(':grade_lvl', $_REQUEST['grade_lvl']);
                    $update_enrollee_data->bindParam(':if_senior_hs', $_REQUEST['if_senior_hs']);
                    $update_enrollee_data->bindParam(':track', $track);
                    $update_enrollee_data->bindParam(':strand', $strand);
                    $update_enrollee_data->bindParam(':semester', $semester);
                    $update_enrollee_data->bindParam(':updated_at', $date_time_log);
                    $update_enrollee_data->execute();

                    // $update_grade_level = $this->connection->prepare(

                    //     "UPDATE enrollees SET 

                    //     grade_lvl = :grade_lvl,

                    //     updated_at = :updated_at

                    //     WHERE enrollee_id = :enrollee_id"

                    // );

                    // $update_grade_level->bindParam(':enrollee_id', $enrollee_id);
                    // $update_grade_level->bindParam(':grade_lvl', $_REQUEST['grade_lvl']);                
                    // $update_grade_level->bindParam(':updated_at', $date_time_log);
                    // $update_grade_level->execute();
                    
                    // if returning student

                    if ($_REQUEST['returning'] == "Yes") {

                        $existing_returning_student = $this->connection->prepare("SELECT * FROM returning_students WHERE enrollee_id = :enrollee_id");
                        $existing_returning_student->bindParam(':enrollee_id', $enrollee_id);
                        $existing_returning_student->execute();
                        $row_count = $existing_returning_student->rowCount();

                        if ($row_count > 0) {

                            $update_returning_student = $this->connection->prepare(
                                "UPDATE returning_students 
                                SET 
                                    last_grade_completed = :last_grade_completed,
                                    last_sy_completed = :last_sy_completed,
                                    last_school_attended = :last_school_attended,
                                    school_id = :school_id,
                                    updated_at = :updated_at
                                WHERE enrollee_id = :enrollee_id"
                            );

                            $update_returning_student->bindParam(':enrollee_id', $enrollee_id);
                            $update_returning_student->bindParam(':last_grade_completed', $_REQUEST['last_grade_completed']);
                            $update_returning_student->bindParam(':last_sy_completed', $_REQUEST['last_sy_completed']);
                            $update_returning_student->bindParam(':last_school_attended', $_REQUEST['last_school_attended']);
                            $update_returning_student->bindParam(':school_id', $_REQUEST['school_id']);
                            $update_returning_student->bindParam(':updated_at', $date_time_log);
                            $update_returning_student->execute();
                        } else {

                            $insert_returning_student = $this->connection->prepare(
                                "INSERT INTO returning_students (enrollee_id, last_grade_completed, last_sy_completed, last_school_attended, school_id, created_at, updated_at)
                                VALUES (:enrollee_id, :last_grade_completed, :last_sy_completed, :last_school_attended, :school_id, :created_at, :updated_at)"
                            );

                            $insert_returning_student->bindParam(':enrollee_id', $enrollee_id);
                            $insert_returning_student->bindParam(':last_grade_completed', $_REQUEST['last_grade_completed']);
                            $insert_returning_student->bindParam(':last_sy_completed', $_REQUEST['last_sy_completed']);
                            $insert_returning_student->bindParam(':last_school_attended', $_REQUEST['last_school_attended']);
                            $insert_returning_student->bindParam(':school_id', $_REQUEST['school_id']);
                            $insert_returning_student->bindParam(':created_at', $date_time_log);
                            $insert_returning_student->bindParam(':updated_at', $date_time_log);
                            $insert_returning_student->execute();
                        }
                    } else if ($_REQUEST['returning'] == "No") {

                        $delete_returning_student = $this->connection->prepare("DELETE FROM returning_students WHERE enrollee_id = :enrollee_id");

                        $delete_returning_student->bindParam(':enrollee_id', $enrollee_id);
                        $delete_returning_student->execute();
                    }


                    // if is with indigenous

                    if ($_REQUEST['isWithIB'] == "Yes") {

                        $existing_ip_record = $this->connection->prepare("SELECT * FROM indigenous_beneficiaries WHERE enrollee_id = :enrollee_id");
                        $existing_ip_record->bindParam(':enrollee_id', $enrollee_id);
                        $existing_ip_record->execute();
                        $row_count = $existing_ip_record->rowCount();

                        if ($row_count > 0) {

                            $update_ip = $this->connection->prepare(
                                "UPDATE indigenous_beneficiaries 
                                SET verify_ip = :verify_ip, 
                                    ip_other_specify = :ip_other_specify, 
                                    updated_at = :updated_at 
                                WHERE enrollee_id = :enrollee_id"
                            );

                            $update_ip->bindParam(':enrollee_id', $enrollee_id);
                            $update_ip->bindParam(':verify_ip', $_REQUEST['isWithIB']);
                            $update_ip->bindParam(':ip_other_specify', $_REQUEST['ip_other_specify']);
                            $update_ip->bindParam(':updated_at', $date_time_log);
                            $update_ip->execute();
                        } else {

                            $insert_ip = $this->connection->prepare(
                                "INSERT INTO indigenous_beneficiaries (enrollee_id, verify_ip, ip_other_specify, created_at, updated_at) 
                                VALUES (:enrollee_id, :verify_ip, :ip_other_specify, :created_at, :updated_at)"
                            );

                            $insert_ip->bindParam(':enrollee_id', $enrollee_id);
                            $insert_ip->bindParam(':verify_ip', $_REQUEST['isWithIB']);
                            $insert_ip->bindParam(':ip_other_specify', $_REQUEST['ip_other_specify']);
                            $insert_ip->bindParam(':created_at', $date_time_log);
                            $insert_ip->bindParam(':updated_at', $date_time_log);
                            $insert_ip->execute();
                        }
                    } else if ($_REQUEST['isWithIB'] == "No") {

                        $delete_returning_student = $this->connection->prepare("DELETE FROM indigenous_beneficiaries WHERE enrollee_id = :enrollee_id");

                        $delete_returning_student->bindParam(':enrollee_id', $enrollee_id);
                        $delete_returning_student->execute();
                    }


                    // if is with 4ps beneficiary                        

                    if ($_REQUEST['isFourPS'] == "Yes") {
                        
                        $existing_four_ps_record = $this->connection->prepare("SELECT * FROM four_ps_beneficiaries WHERE enrollee_id = :enrollee_id");
                        $existing_four_ps_record->bindParam(':enrollee_id', $enrollee_id);
                        $existing_four_ps_record->execute();
                        $row_count = $existing_four_ps_record->rowCount();

                        if ($row_count > 0) {
                            
                            $update_four_ps = $this->connection->prepare(
                                "UPDATE four_ps_beneficiaries 
                                SET verify_four_ps = :verify_four_ps, 
                                    household_id_no = :household_id_no, 
                                    updated_at = :updated_at 
                                WHERE enrollee_id = :enrollee_id"
                            );

                            $update_four_ps->bindParam(':enrollee_id', $enrollee_id);
                            $update_four_ps->bindParam(':verify_four_ps', $_REQUEST['isFourPS']);
                            $update_four_ps->bindParam(':household_id_no', $_REQUEST['household_id_no']);
                            $update_four_ps->bindParam(':updated_at', $date_time_log);
                            $update_four_ps->execute();
                            
                        } else {
                            // Insert new record
                            $insert_four_ps = $this->connection->prepare(
                                "INSERT INTO four_ps_beneficiaries (enrollee_id, verify_four_ps, household_id_no, created_at, updated_at) 
                                VALUES (:enrollee_id, :verify_four_ps, :household_id_no, :created_at, :updated_at)"
                            );

                            $insert_four_ps->bindParam(':enrollee_id', $enrollee_id);
                            $insert_four_ps->bindParam(':verify_four_ps', $_REQUEST['isFourPS']);
                            $insert_four_ps->bindParam(':household_id_no', $_REQUEST['household_id_no']);
                            $insert_four_ps->bindParam(':created_at', $date_time_log);
                            $insert_four_ps->bindParam(':updated_at', $date_time_log);
                            $insert_four_ps->execute();
                        }
                    } else if ($_REQUEST['isFourPS'] == "No") {

                        $delete_returning_student = $this->connection->prepare("DELETE FROM four_ps_beneficiaries WHERE enrollee_id = :enrollee_id");

                        $delete_returning_student->bindParam(':enrollee_id', $enrollee_id);
                        $delete_returning_student->execute();
                    }

                    // if is with Disabilities

                    if ($_REQUEST['isWithDisability'] == "Yes") {
                        
                        $existing_disability_record = $this->connection->prepare("SELECT * FROM student_with_disabilities WHERE enrollee_id = :enrollee_id");
                        $existing_disability_record->bindParam(':enrollee_id', $enrollee_id);
                        $existing_disability_record->execute();
                        $row_count = $existing_disability_record->rowCount();

                        if ($row_count > 0) {
                            
                            $update_disability = $this->connection->prepare(
                                "UPDATE student_with_disabilities 
                                SET verify_disabilities = :verify_disabilities, 
                                    disabilities = :disabilities, 
                                    updated_at = :updated_at 
                                WHERE enrollee_id = :enrollee_id"
                            );

                            $update_disability->bindParam(':enrollee_id', $enrollee_id);
                            $update_disability->bindParam(':verify_disabilities', $_REQUEST['isWithDisability']);
                            $update_disability->bindParam(':disabilities', $_REQUEST['disabilitiesCollected']);
                            $update_disability->bindParam(':updated_at', $date_time_log);
                            $update_disability->execute();
                        } else {
                            
                            $insert_disability = $this->connection->prepare(
                                "INSERT INTO student_with_disabilities (enrollee_id, verify_disabilities, disabilities, created_at, updated_at) 
                                VALUES (:enrollee_id, :verify_disabilities, :disabilities, :created_at, :updated_at)"
                            );

                            $insert_disability->bindParam(':enrollee_id', $enrollee_id);
                            $insert_disability->bindParam(':verify_disabilities', $_REQUEST['isWithDisability']);
                            $insert_disability->bindParam(':disabilities', $_REQUEST['disabilitiesCollected']);
                            $insert_disability->bindParam(':created_at', $date_time_log);
                            $insert_disability->bindParam(':updated_at', $date_time_log);
                            $insert_disability->execute();
                        }
                    } else if ($_REQUEST['isFourPS'] == "No") {

                        $delete_returning_student = $this->connection->prepare("DELETE FROM student_with_disabilities WHERE enrollee_id = :enrollee_id");

                        $delete_returning_student->bindParam(':enrollee_id', $enrollee_id);
                        $delete_returning_student->execute();
                    }

                    // Personality Details

                    $personal_details = $this->connection->prepare(
                        "UPDATE personal_details 
                        SET 
                            psa_no = :psa_no,
                            last_name = :last_name,
                            first_name = :first_name,
                            middle_name = :middle_name,
                            extension_name = :extension_name,
                            birthdate = :birthdate,
                            place_of_birth = :place_of_birth,
                            age = :age,
                            mother_tongue = :mother_tongue,
                            gender = :gender,
                            updated_at = :updated_at
                        WHERE enrollee_id = :enrollee_id"
                    );

                    $personal_details->bindParam(':enrollee_id', $enrollee_id);
                    $personal_details->bindParam(':psa_no', $_REQUEST['psa_no']);
                    $personal_details->bindParam(':last_name', $_REQUEST['last_name']);
                    $personal_details->bindParam(':first_name', $_REQUEST['first_name']);
                    $personal_details->bindParam(':middle_name', $_REQUEST['middle_name']);
                    $personal_details->bindParam(':extension_name', $_REQUEST['extension_name']);
                    $personal_details->bindParam(':birthdate', $_REQUEST['birthdate']);
                    $personal_details->bindParam(':place_of_birth', $_REQUEST['place_of_birth']);
                    $personal_details->bindParam(':age', $_REQUEST['age']);
                    $personal_details->bindParam(':mother_tongue', $_REQUEST['mother_tongue']);
                    $personal_details->bindParam(':gender', $_REQUEST['gender']);
                    $personal_details->bindParam(':updated_at', $date_time_log);

                    $personal_details->execute();


                    // Current Address update query

                    $current_address = $this->connection->prepare(
                        "UPDATE current_addresses SET 
                            curr_house_no = :curr_house_no,
                            curr_sitio_street = :curr_sitio_street,
                            curr_barangay = :curr_barangay,
                            curr_municipality = :curr_municipality,
                            curr_province = :curr_province,
                            curr_country = :curr_country,
                            curr_zip_code = :curr_zip_code,
                            updated_at = :updated_at
                        WHERE enrollee_id = :enrollee_id"
                    );

                    $current_address->bindParam(':enrollee_id', $enrollee_id);
                    $current_address->bindParam(':curr_house_no', $_REQUEST['curr_house_no']);
                    $current_address->bindParam(':curr_sitio_street', $_REQUEST['curr_sitio_street']);
                    $current_address->bindParam(':curr_barangay', $_REQUEST['curr_barangay']);
                    $current_address->bindParam(':curr_municipality', $_REQUEST['curr_municipality']);
                    $current_address->bindParam(':curr_province', $_REQUEST['curr_province']);
                    $current_address->bindParam(':curr_country', $_REQUEST['curr_country']);
                    $current_address->bindParam(':curr_zip_code', $_REQUEST['curr_zip_code']);
                    $current_address->bindParam(':updated_at', $date_time_log);
                    $current_address->execute();

                    // Permanent Address update query

                    $permanent_address = $this->connection->prepare(
                        "UPDATE permanent_addresses 
                        SET 
                            perm_house_no = :perm_house_no,
                            perm_sitio_street = :perm_sitio_street,
                            perm_barangay = :perm_barangay,
                            perm_municipality = :perm_municipality,
                            perm_province = :perm_province,
                            perm_country = :perm_country,
                            perm_zip_code = :perm_zip_code,
                            updated_at = :updated_at
                        WHERE enrollee_id = :enrollee_id"
                    );

                    $permanent_address->bindParam(':enrollee_id', $enrollee_id);
                    $permanent_address->bindParam(':perm_house_no', $_REQUEST['perm_house_no']);
                    $permanent_address->bindParam(':perm_sitio_street', $_REQUEST['perm_sitio_street']);
                    $permanent_address->bindParam(':perm_barangay', $_REQUEST['perm_barangay']);
                    $permanent_address->bindParam(':perm_municipality', $_REQUEST['perm_municipality']);
                    $permanent_address->bindParam(':perm_province', $_REQUEST['perm_province']);
                    $permanent_address->bindParam(':perm_country', $_REQUEST['perm_country']);
                    $permanent_address->bindParam(':perm_zip_code', $_REQUEST['perm_zip_code']);
                    $permanent_address->bindParam(':updated_at', $date_time_log);
                    $permanent_address->execute();

                    // Modalities update query
                    $modalities = $this->connection->prepare(
                        "UPDATE modalities 
                        SET 
                            mode_of_learning = :mode_of_learning,
                            updated_at = :updated_at
                        WHERE enrollee_id = :enrollee_id"
                    );

                    $modalities->bindParam(':enrollee_id', $enrollee_id);
                    $modalities->bindParam(':mode_of_learning', $_REQUEST['mode_of_learning']);
                    $modalities->bindParam(':updated_at', $date_time_log);
                    $modalities->execute();

                    $set_activate_account = $this->connection->prepare(

                        "UPDATE users SET 

                        status = :status,

                        updated_at = :updated_at

                        WHERE user_id = :user_id"

                    );

                    $setDeactivate = 0;

                    $set_activate_account->bindParam(':user_id', $get_student_userid['user_id']);
                    $set_activate_account->bindParam(':status', $setDeactivate);
                    $set_activate_account->bindParam(':updated_at', $date_time_log);
                    $set_activate_account->execute();

                    $response = array(
                        'icon' => 'success',
                        'title' => 'Successfully Submitted',
                        'text' => 'Registration has been successfully submitted',
                    );

                    echo json_encode($response);

                }

            } else {

                $user_id = 'USER_ID-' . str_pad($this->count_total_users() + 1, 3, '0', STR_PAD_LEFT);
                $enrollee_id = 'ENROLLEE_ID-' . str_pad($this->count_total_users() + 1, 3, '0', STR_PAD_LEFT);
                $set_img = NULL;
                $set_role = 2;
                $set_status = 0;
                $password = md5($_REQUEST['learner_ref_no']);
                $date_time_log = date("Y-m-d h:i:s a");

                 // Enrollee Insert Query

                 $enrollee_data = $this->connection->prepare(

                    "INSERT INTO enrollees (enrollee_id, user_id, lrn_no, returning_student, grade_lvl, if_senior_hs, track, strand, semester, created_at, updated_at)

                    VALUES (:enrollee_id, :user_id, :lrn_no, :returning_student, :grade_lvl, :if_senior_hs, :track, :strand, :semester, :created_at, :updated_at)"

                );

                $semester = empty($_REQUEST['track']) || empty($_REQUEST['strand']) ? null : $_REQUEST['selectSemester'];
                $track = empty($_REQUEST['track']) ? null : $_REQUEST['track'];
                $strand = empty($_REQUEST['strand']) ? null : $_REQUEST['strand'];

                $enrollee_data->bindParam(':enrollee_id', $enrollee_id);
                $enrollee_data->bindParam(':user_id', $user_id);
                $enrollee_data->bindParam(':lrn_no', $_REQUEST['learner_ref_no']);
                $enrollee_data->bindParam(':returning_student', $_REQUEST['returning']);
                $enrollee_data->bindParam(':grade_lvl', $_REQUEST['grade_lvl']);
                $enrollee_data->bindParam(':if_senior_hs', $_REQUEST['if_senior_hs']);
                $enrollee_data->bindParam(':track', $track);
                $enrollee_data->bindParam(':strand', $strand);
                $enrollee_data->bindParam(':semester', $semester);
                $enrollee_data->bindParam(':created_at', $date_time_log);
                $enrollee_data->bindParam(':updated_at', $date_time_log);
                $enrollee_data->execute();

                // if returning student

                if ($_REQUEST['returning'] == "Yes") {

                    $returning_student = $this->connection->prepare(

                        "INSERT INTO returning_students (enrollee_id, last_grade_completed, last_sy_completed, last_school_attended, school_id, created_at, updated_at)
        
                        VALUES (:enrollee_id, :last_grade_completed, :last_sy_completed, :last_school_attended, :school_id, :created_at, :updated_at)"

                    );

                    $returning_student->bindParam(':enrollee_id', $enrollee_id);
                    $returning_student->bindParam(':last_grade_completed', $_REQUEST['last_grade_completed']);
                    $returning_student->bindParam(':last_sy_completed', $_REQUEST['last_sy_completed']);
                    $returning_student->bindParam(':last_school_attended', $_REQUEST['last_school_attended']);
                    $returning_student->bindParam(':school_id', $_REQUEST['school_id']);
                    $returning_student->bindParam(':created_at', $date_time_log);
                    $returning_student->bindParam(':updated_at', $date_time_log);
                    $returning_student->execute();
                }

                // if is with indigenous

                if ($_REQUEST['isWithIB'] == "Yes") {

                    $with_ip = $this->connection->prepare(

                        "INSERT INTO indigenous_beneficiaries (enrollee_id, verify_ip, ip_other_specify, created_at, updated_at)
        
                        VALUES (:enrollee_id, :verify_ip, :ip_other_specify, :created_at, :updated_at)"

                    );

                    $with_ip->bindParam(':enrollee_id', $enrollee_id);
                    $with_ip->bindParam(':verify_ip', $_REQUEST['isWithIB']);
                    $with_ip->bindParam(':ip_other_specify', $_REQUEST['ip_other_specify']);
                    $with_ip->bindParam(':created_at', $date_time_log);
                    $with_ip->bindParam(':updated_at', $date_time_log);
                    $with_ip->execute();
                }

                // if is with 4ps beneficiary

                if ($_REQUEST['isFourPS'] == "Yes") {

                    $four_ps = $this->connection->prepare(

                        "INSERT INTO four_ps_beneficiaries (enrollee_id, verify_four_ps, household_id_no, created_at, updated_at)
        
                        VALUES (:enrollee_id, :verify_four_ps, :household_id_no, :created_at, :updated_at)"

                    );

                    $four_ps->bindParam(':enrollee_id', $enrollee_id);
                    $four_ps->bindParam(':verify_four_ps', $_REQUEST['isFourPS']);
                    $four_ps->bindParam(':household_id_no', $_REQUEST['household_id_no']);
                    $four_ps->bindParam(':created_at', $date_time_log);
                    $four_ps->bindParam(':updated_at', $date_time_log);
                    $four_ps->execute();
                }

                // if is with Disabilities

                if ($_REQUEST['isWithDisability'] == "Yes") {

                    $with_disability = $this->connection->prepare(

                        "INSERT INTO student_with_disabilities (enrollee_id, verify_disabilities, disabilities, created_at, updated_at)

                        VALUES (:enrollee_id, :verify_disabilities, :disabilities, :created_at, :updated_at)"

                    );

                    $with_disability->bindParam(':enrollee_id', $enrollee_id);
                    $with_disability->bindParam(':verify_disabilities', $_REQUEST['isWithDisability']);
                    $with_disability->bindParam(':disabilities', $_REQUEST['disabilitiesCollected']);
                    $with_disability->bindParam(':created_at', $date_time_log);
                    $with_disability->bindParam(':updated_at', $date_time_log);
                    $with_disability->execute();
                }

                // Personal Details insert query

                $personal_details = $this->connection->prepare(

                    "INSERT INTO personal_details (enrollee_id, user_id, psa_no, last_name, first_name, middle_name, extension_name, birthdate, place_of_birth, age, mother_tongue, gender, created_at, updated_at)

                    VALUES (:enrollee_id, :user_id, :psa_no, :last_name, :first_name, :middle_name, :extension_name, :birthdate, :place_of_birth, :age, :mother_tongue, :gender, :created_at, :updated_at)"

                );

                $personal_details->bindParam(':enrollee_id', $enrollee_id);
                $personal_details->bindParam(':user_id', $user_id);
                $personal_details->bindParam(':psa_no', $_REQUEST['psa_no']);
                $personal_details->bindParam(':last_name', $_REQUEST['last_name']);
                $personal_details->bindParam(':first_name', $_REQUEST['first_name']);
                $personal_details->bindParam(':middle_name', $_REQUEST['middle_name']);
                $personal_details->bindParam(':extension_name', $_REQUEST['extension_name']);
                $personal_details->bindParam(':birthdate', $_REQUEST['birthdate']);
                $personal_details->bindParam(':place_of_birth', $_REQUEST['place_of_birth']);
                $personal_details->bindParam(':age', $_REQUEST['age']);
                $personal_details->bindParam(':mother_tongue', $_REQUEST['mother_tongue']);
                $personal_details->bindParam(':gender', $_REQUEST['gender']);
                $personal_details->bindParam(':created_at', $date_time_log);
                $personal_details->bindParam(':updated_at', $date_time_log);
                $personal_details->execute();

                // Current Address insert query

                $current_address = $this->connection->prepare(

                    "INSERT INTO current_addresses (enrollee_id, curr_house_no, curr_sitio_street, curr_barangay, curr_municipality, curr_province, curr_country, curr_zip_code, created_at, updated_at) 
                    
                    VALUES (:enrollee_id, :curr_house_no, :curr_sitio_street, :curr_barangay, :curr_municipality, :curr_province, :curr_country, :curr_zip_code, :created_at, :updated_at)"

                );

                $current_address->bindParam(':enrollee_id', $enrollee_id);
                $current_address->bindParam(':curr_house_no', $_REQUEST['curr_house_no']);
                $current_address->bindParam(':curr_sitio_street', $_REQUEST['curr_sitio_street']);
                $current_address->bindParam(':curr_barangay', $_REQUEST['curr_barangay']);
                $current_address->bindParam(':curr_municipality', $_REQUEST['curr_municipality']);
                $current_address->bindParam(':curr_province', $_REQUEST['curr_province']);
                $current_address->bindParam(':curr_country', $_REQUEST['curr_country']);
                $current_address->bindParam(':curr_zip_code', $_REQUEST['curr_zip_code']);
                $current_address->bindParam(':created_at', $date_time_log);
                $current_address->bindParam(':updated_at', $date_time_log);
                $current_address->execute();

                // Permanent Address insert query

                $permanent_address = $this->connection->prepare(

                    "INSERT INTO permanent_addresses (enrollee_id, perm_house_no, perm_sitio_street, perm_barangay, perm_municipality, perm_province, perm_country, perm_zip_code, created_at, updated_at) 
                    
                    VALUES (:enrollee_id, :perm_house_no, :perm_sitio_street, :perm_barangay, :perm_municipality, :perm_province, :perm_country, :perm_zip_code, :created_at, :updated_at)"

                );

                $permanent_address->bindParam(':enrollee_id', $enrollee_id);
                $permanent_address->bindParam(':perm_house_no', $_REQUEST['perm_house_no']);
                $permanent_address->bindParam(':perm_sitio_street', $_REQUEST['perm_sitio_street']);
                $permanent_address->bindParam(':perm_barangay', $_REQUEST['perm_barangay']);
                $permanent_address->bindParam(':perm_municipality', $_REQUEST['perm_municipality']);
                $permanent_address->bindParam(':perm_province', $_REQUEST['perm_province']);
                $permanent_address->bindParam(':perm_country', $_REQUEST['perm_country']);
                $permanent_address->bindParam(':perm_zip_code', $_REQUEST['perm_zip_code']);
                $permanent_address->bindParam(':created_at', $date_time_log);
                $permanent_address->bindParam(':updated_at', $date_time_log);
                $permanent_address->execute();

                // Parents Info insert query

                $parents_details = $this->connection->prepare(

                    "INSERT INTO parental_details (enrollee_id, father_lastname, father_firstname, father_middlename, father_contact, mother_lastname, mother_firstname, mother_middlename, mother_contact, legal_guardian_lastname, legal_guardian_firstname, legal_guardian_middlename, legal_guardian_contact, created_at, updated_at) 
                    
                    VALUES (:enrollee_id, :father_lastname, :father_firstname, :father_middlename, :father_contact, :mother_lastname, :mother_firstname, :mother_middlename, :mother_contact, :legal_guardian_lastname, :legal_guardian_firstname, :legal_guardian_middlename, :legal_guardian_contact, :created_at, :updated_at)"

                );

                $parents_details->bindParam(':enrollee_id', $enrollee_id);
                $parents_details->bindParam(':father_lastname', $_REQUEST['father_lastname']);
                $parents_details->bindParam(':father_firstname', $_REQUEST['father_firstname']);
                $parents_details->bindParam(':father_middlename', $_REQUEST['father_middlename']);
                $parents_details->bindParam(':father_contact', $_REQUEST['father_contact']);
                $parents_details->bindParam(':mother_lastname', $_REQUEST['mother_lastname']);
                $parents_details->bindParam(':mother_firstname', $_REQUEST['mother_firstname']);
                $parents_details->bindParam(':mother_middlename', $_REQUEST['mother_middlename']);
                $parents_details->bindParam(':mother_contact', $_REQUEST['mother_contact']);
                $parents_details->bindParam(':legal_guardian_lastname', $_REQUEST['legal_guardian_lastname']);
                $parents_details->bindParam(':legal_guardian_firstname', $_REQUEST['legal_guardian_firstname']);
                $parents_details->bindParam(':legal_guardian_middlename', $_REQUEST['legal_guardian_middlename']);
                $parents_details->bindParam(':legal_guardian_contact', $_REQUEST['legal_guardian_contact']);
                $parents_details->bindParam(':created_at', $date_time_log);
                $parents_details->bindParam(':updated_at', $date_time_log);
                $parents_details->execute();

                // Modalities

                $modalities = $this->connection->prepare(

                    "INSERT INTO modalities (enrollee_id, mode_of_learning, created_at, updated_at) 
                    VALUES (:enrollee_id, :mode_of_learning, :created_at, :updated_at)"

                );

                $modalities->bindParam(':enrollee_id', $enrollee_id);
                $modalities->bindParam(':mode_of_learning', $_REQUEST['mode_of_learning']);
                $modalities->bindParam(':created_at', $date_time_log);
                $modalities->bindParam(':updated_at', $date_time_log);
                $modalities->execute();

                $user_data = $this->connection->prepare(

                    "INSERT INTO users (user_id, role, profile_img, email, password, status, created_at, updated_at)
    
                    VALUES (:user_id, :role, :profile_img, :email, :password, :status, :created_at, :updated_at)"

                );

                $user_data->bindParam(':user_id', $user_id);
                $user_data->bindParam(':role', $set_role);
                $user_data->bindParam(':profile_img', $set_img);
                $user_data->bindParam(':email', $_REQUEST['email_address']);
                $user_data->bindParam(':password', $password);
                $user_data->bindParam(':status', $set_status);
                $user_data->bindParam(':created_at', $date_time_log);
                $user_data->bindParam(':updated_at', $date_time_log);
                $user_data->execute();

                $response = array(
                    'icon' => 'success',
                    'title' => 'Successfully Saved',
                    'text' => 'Student information has been successfully submitted',
                );

                echo json_encode($response);

            }
        }
    }
}

$enrollment = new EnrollmentController();

$enrollment->enrollee_save();
