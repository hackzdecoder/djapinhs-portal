<?php

require('../databases/config/db.config.php');

class UserManagementController extends Database
{

    public function count_total_users()
    {

        $users = $this->connection->prepare(

            "SELECT role from users ORDER BY user_id ASC"

        );

        $users->execute();

        $generate_user_id = $users->rowCount();

        return $generate_user_id;
    }

    public function count_total_teachers()
    {

        $students = $this->connection->prepare(

            "SELECT teacher_id FROM teachers ORDER BY teacher_id"
        );

        $students->execute();

        $get_data_count = $students->rowCount();

        return $get_data_count;
    }

    public function edit_user()
    {

        if (isset($_REQUEST['role_assign'])) {

            try {

                $edit_user_details = $this->connection->prepare(

                    "SELECT * FROM users

                    WHERE user_id = :user_id"

                );

                $edit_user_details->bindParam(':user_id', $_REQUEST['role_assign']);
                $edit_user_details->execute();

                $user_details = $edit_user_details->fetch(PDO::FETCH_ASSOC);

                if ($user_details) {

                    echo json_encode($user_details);
                } else {

                    echo "No results found.";
                }
            } catch (PDOException $e) {

                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function save_user()
    {

        if (isset($_REQUEST['user_form'])) {

            if ($_REQUEST['user_form'] == 0) {

                // Check if the email already exists in the database
                $check_existing_email = $this->connection->prepare(
                    "SELECT COUNT(*) AS count from users WHERE email = :user_email"
                );
                $check_existing_email->bindParam(':user_email', $_REQUEST['user_email']);
                $check_existing_email->execute();
                $email_checker = $check_existing_email->fetch();

                if ($email_checker['count'] > 0) {

                    $response = array(
                        'status' => 'error',
                        'icon' => 'warning',
                        'title' => 'Invalid Email Address',
                        'text' => 'Email address already exists. Please use a different email.',
                    );

                    echo json_encode($response);
                } else {

                    $count_total_users = $this->count_total_users() + 1;
                    $user_id = 'USER_ID-' . str_pad($count_total_users, 3, '0', STR_PAD_LEFT);
                    $role = intval($_REQUEST['user_role']);
                    $password = md5($_REQUEST['user_password']);
                    $status = 1;
                    $date_time_log = date("Y-m-d h:i:s a");

                    $create_user = $this->connection->prepare(
                        "INSERT INTO users (user_id, role, email, password, status, created_at, updated_at)
                        VALUES (:user_id, :role, :email, :password, :status, :created_at, :updated_at)"
                    );

                    $create_user->bindParam(':user_id', $user_id);
                    $create_user->bindParam(':role', $role);
                    $create_user->bindParam(':email', $_REQUEST['user_email']);
                    $create_user->bindParam(':password', $password);
                    $create_user->bindParam(':status', $status);
                    $create_user->bindParam(':created_at', $date_time_log);
                    $create_user->bindParam(':updated_at', $date_time_log);
                    $create_user->execute();

                    if ($_REQUEST['user_role'] == 0) {

                        $create_admin = $this->connection->prepare(
                            "INSERT INTO administrators (user_id, last_name, first_name, middle_name, extension_name, created_at, updated_at) 
                            VALUES (:user_id, :last_name, :first_name, :middle_name, :extension_name, :created_at, :updated_at)"
                        );

                        $create_admin->bindParam(':user_id', $user_id);
                        $create_admin->bindParam(':last_name', $_REQUEST['user_lname']);
                        $create_admin->bindParam(':first_name', $_REQUEST['user_fname']);
                        $create_admin->bindParam(':middle_name', $_REQUEST['user_mname']);
                        $create_admin->bindParam(':extension_name', $_REQUEST['user_exname']);
                        $create_admin->bindParam(':created_at', $date_time_log);
                        $create_admin->bindParam(':updated_at', $date_time_log);
                        $create_admin->execute();
                    }

                    if ($_REQUEST['user_role'] == 1) {

                        $count_total_teachers = $this->count_total_teachers();
                        $teacher_id = 'TCHR-' . str_pad($count_total_teachers + 1, 3, '0', STR_PAD_LEFT);

                        $create_teacher = $this->connection->prepare(
                            "INSERT INTO teachers (teacher_id, user_id, last_name, first_name, middle_name, extension_name, position, created_at, updated_at) 
                            VALUES (:teacher_id, :user_id, :last_name, :first_name, :middle_name, :extension_name, :position, :created_at, :updated_at)"
                        );

                        $create_teacher->bindParam(':teacher_id', $teacher_id);
                        $create_teacher->bindParam(':user_id', $user_id);
                        $create_teacher->bindParam(':last_name', $_REQUEST['user_lname']);
                        $create_teacher->bindParam(':first_name', $_REQUEST['user_fname']);
                        $create_teacher->bindParam(':middle_name', $_REQUEST['user_mname']);
                        $create_teacher->bindParam(':extension_name', $_REQUEST['user_exname']);
                        $create_teacher->bindParam(':position', $_REQUEST['user_position']);
                        $create_teacher->bindParam(':created_at', $date_time_log);
                        $create_teacher->bindParam(':updated_at', $date_time_log);
                        $create_teacher->execute();
                    }

                    $response = array(
                        'icon' => 'success',
                        'title' => 'Successfully Saved',
                        'text' => 'User Info has been added to the database',
                    );

                    echo json_encode($response);
                }
            } else if ($_REQUEST['user_form'] == 1) {

                $user_id = $_POST['user_id'];
                $role = $_POST['user_role'];
                $setInactiveStatus = 0;
                $setActiveStatus = 1;
                $date_time_log = date("Y-m-d h:i:s a");

                if ($_REQUEST['user_role'] == 0) {

                    $update_user = $this->connection->prepare(

                        "UPDATE users SET 
                            role = :role,
                            status = :status,
                            updated_at = :updated_at
                        WHERE user_id = :user_id"

                    );

                    $update_user->bindParam(':user_id', $user_id);
                    $update_user->bindParam(':role', $role);
                    $update_user->bindParam(':status', $setInactiveStatus);
                    $update_user->bindParam(':updated_at', $date_time_log);
                    $update_user->execute();

                    $modify_teacher_account = $this->connection->prepare(

                        "SELECT teachers.teacher_id,
                                teachers.user_id,
                                teachers.last_name, 
                                teachers.first_name, 
                                teachers.middle_name, 
                                teachers.extension_name,
                                teachers.position
                                
                        FROM teachers 
                        
                        WHERE
                        
                        teachers.user_id = :user_id"

                    );

                    $modify_teacher_account->bindParam(':user_id', $user_id, PDO::PARAM_STR);
                    $modify_teacher_account->execute();

                    $verify_account = $modify_teacher_account->rowCount();

                    if ($verify_account > 0) {

                        $mustInactiveUser = $this->connection->prepare(

                            "SELECT users.status FROM users  
                            
                            WHERE users.status = 0
                            
                            && users.user_id = :user_id"
    
                        );

                        $mustInactiveUser->bindParam(':user_id', $user_id, PDO::PARAM_STR);
                        $mustInactiveUser->execute();

                        $inactiveUser = $mustInactiveUser->fetch(PDO::FETCH_ASSOC);

                        if ($inactiveUser > 0) {

                            $switch_role_admin = $modify_teacher_account->fetch(PDO::FETCH_ASSOC);

                            $switch_admin = $this->connection->prepare(
                                "INSERT INTO administrators (user_id, last_name, first_name, middle_name, extension_name, created_at, updated_at) 
                                VALUES (:user_id, :last_name, :first_name, :middle_name, :extension_name, :created_at, :updated_at)"
                            );

                            $switch_admin->bindParam(':user_id', $user_id);
                            $switch_admin->bindParam(':last_name', $switch_role_admin['last_name']);
                            $switch_admin->bindParam(':first_name', $switch_role_admin['first_name']);
                            $switch_admin->bindParam(':middle_name', $switch_role_admin['middle_name']);
                            $switch_admin->bindParam(':extension_name', $switch_role_admin['extension_name']);
                            $switch_admin->bindParam(':created_at', $date_time_log);
                            $switch_admin->bindParam(':updated_at', $date_time_log);
                            $switch_admin->execute();

                        }
                    }

                    $response = array(
                        'icon' => 'success',
                        'title' => 'Successfully Saved Admin',
                        'text' => 'User Info has been updated to the database',
                    );

                    echo json_encode($response);

                }

                if ($_REQUEST['user_role'] == 1) {

                    $modify_admin_account = $this->connection->prepare(

                        "SELECT administrators.user_id,
                                administrators.last_name, 
                                administrators.first_name, 
                                administrators.middle_name, 
                                administrators.extension_name
                                
                        FROM administrators 
                        
                        WHERE
                        
                        administrators.user_id = :user_id"

                    );

                    $modify_admin_account->bindParam(':user_id', $user_id, PDO::PARAM_STR);
                    $modify_admin_account->execute();

                    $verify_account = $modify_admin_account->rowCount();

                    if ($verify_account > 0) {

                        $switch_role_teacher = $modify_admin_account->fetch(PDO::FETCH_ASSOC);

                        $count_total_teachers = $this->count_total_teachers();
                        $teacher_id = 'TCHR-' . str_pad($count_total_teachers + 1, 3, '0', STR_PAD_LEFT);

                        // Prune Existing Teacher Account

                        $delete_existing_teacher = $this->connection->prepare(

                            "DELETE FROM teachers 
                            WHERE user_id = :user_id"

                        );

                        $delete_existing_teacher->bindParam(':user_id', $user_id);
                        $delete_existing_teacher->execute();

                        $switch_teacher = $this->connection->prepare(
                            "INSERT INTO teachers (teacher_id, user_id, last_name, first_name, middle_name, extension_name, created_at, updated_at) 
                            VALUES (:teacher_id, :user_id, :last_name, :first_name, :middle_name, :extension_name, :created_at, :updated_at)"
                        );

                        $switch_teacher->bindParam(':teacher_id', $teacher_id);
                        $switch_teacher->bindParam(':user_id', $switch_role_teacher['user_id']);
                        $switch_teacher->bindParam(':last_name', $switch_role_teacher['last_name']);
                        $switch_teacher->bindParam(':first_name', $switch_role_teacher['first_name']);
                        $switch_teacher->bindParam(':middle_name', $switch_role_teacher['middle_name']);
                        $switch_teacher->bindParam(':extension_name', $switch_role_teacher['extension_name']);
                        $switch_teacher->bindParam(':created_at', $date_time_log);
                        $switch_teacher->bindParam(':updated_at', $date_time_log);
                        $switch_teacher->execute();

                        $delete_id = $this->connection->prepare(

                            "DELETE FROM administrators 
                            WHERE user_id = :user_id"

                        );

                        $delete_id->bindParam(':user_id', $user_id);
                        $delete_id->execute();
                    }

                    $update_user = $this->connection->prepare(

                        "UPDATE users SET 
                            role = :role,
                            status = :status,
                            updated_at = :updated_at
                        WHERE user_id = :user_id"

                    );

                    $update_user->bindParam(':user_id', $user_id);
                    $update_user->bindParam(':role', $role);
                    $update_user->bindParam(':status', $setActiveStatus);
                    $update_user->bindParam(':updated_at', $date_time_log);
                    $update_user->execute();

                    $response = array(
                        'icon' => 'success',
                        'title' => 'Successfully Saved Teacher',
                        'text' => 'User Info has been updated to the database',
                    );

                    echo json_encode($response);
                }
            }
        }
    }

    public function set_status()
    {

        if (isset($_REQUEST['set_status'])) {

            $setStatus = $_REQUEST['is_active'];

            $update_user = $this->connection->prepare(

                "UPDATE users SET 
                    status = :status
                WHERE user_id = :user_id"

            );

            $update_user->bindParam(':user_id', $_REQUEST['set_status']);
            $update_user->bindParam(':status', $setStatus);

            $update_user->execute();

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Saved',
                'text' => 'User Info has been updated to the database',
            );

            echo json_encode($response);
        }
    }

    public function update_profile()
    {

        if (isset($_REQUEST['update_profile_form'])) {

            $date_time_log = date("Y-m-d h:i:s a");

            $profile_email = $this->connection->prepare(

                "UPDATE users SET 

                    email = :account_email,
                    updated_at = :updated_at

                WHERE user_id = :user_id"

            );

            $profile_email->bindParam(':user_id', $_REQUEST['user_id']);
            $profile_email->bindParam(':account_email', $_REQUEST['account_email']);
            $profile_email->bindParam(':updated_at', $date_time_log);
            $profile_email->execute();

            if ($_REQUEST['user_role'] == 0) {

                $admin_details = $this->connection->prepare(

                    "UPDATE administrators SET 
                        last_name = :last_name,
                        first_name = :first_name,
                        middle_name = :middle_name,
                        extension_name = :extension_name,
                        updated_at = :updated_at
    
                    WHERE user_id = :user_id"

                );

                $admin_details->bindParam(':user_id', $_REQUEST['user_id']);
                $admin_details->bindParam(':last_name', $_REQUEST['account_lname']);
                $admin_details->bindParam(':first_name', $_REQUEST['account_fname']);
                $admin_details->bindParam(':middle_name', $_REQUEST['account_mname']);
                $admin_details->bindParam(':extension_name', $_REQUEST['account_exname']);
                $admin_details->bindParam(':updated_at', $date_time_log);
                $admin_details->execute();
            }

            if ($_REQUEST['user_role'] == 1) {

                $admin_details = $this->connection->prepare(

                    "UPDATE teachers SET 
                        last_name = :last_name,
                        first_name = :first_name,
                        middle_name = :middle_name,
                        extension_name = :extension_name,
                        position = :position,
                        updated_at = :updated_at
    
                    WHERE user_id = :user_id"

                );

                $admin_details->bindParam(':user_id', $_REQUEST['user_id']);
                $admin_details->bindParam(':last_name', $_REQUEST['account_lname']);
                $admin_details->bindParam(':first_name', $_REQUEST['account_fname']);
                $admin_details->bindParam(':middle_name', $_REQUEST['account_mname']);
                $admin_details->bindParam(':extension_name', $_REQUEST['account_exname']);
                $admin_details->bindParam(':position', $_REQUEST['account_position']);
                $admin_details->bindParam(':updated_at', $date_time_log);
                $admin_details->execute();
            }

            if ($_REQUEST['user_role'] == 2) {

                $admin_details = $this->connection->prepare(

                    "UPDATE personal_details SET 
                        last_name = :last_name,
                        first_name = :first_name,
                        middle_name = :middle_name,
                        extension_name = :extension_name,
                        updated_at = :updated_at
    
                    WHERE user_id = :user_id"

                );

                $admin_details->bindParam(':user_id', $_REQUEST['user_id']);
                $admin_details->bindParam(':last_name', $_REQUEST['account_lname']);
                $admin_details->bindParam(':first_name', $_REQUEST['account_fname']);
                $admin_details->bindParam(':middle_name', $_REQUEST['account_mname']);
                $admin_details->bindParam(':extension_name', $_REQUEST['account_exname']);
                $admin_details->bindParam(':updated_at', $date_time_log);
                $admin_details->execute();
            }

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Saved',
                'text' => 'Profile Info has been updated to the database',
            );

            echo json_encode($response);
        } else if (isset($_REQUEST['change_pass_form'])) {

            $date_time_log = date("Y-m-d h:i:s a");

            $new_password = md5($_REQUEST['account_confirm_password']);

            $admin_details = $this->connection->prepare(

                "UPDATE users SET 
                    password = :password,
                    updated_at = :updated_at

                WHERE user_id = :user_id"

            );

            $admin_details->bindParam(':user_id', $_REQUEST['user_id_password']);
            $admin_details->bindParam(':password', $new_password);
            $admin_details->bindParam(':updated_at', $date_time_log);
            $admin_details->execute();

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Saved',
                'text' => 'Password has been updated to the database',
            );

            echo json_encode($response);
        } else if (isset($_REQUEST['user_profile_form'])) {

            $date_time = date("Y-m-d h:i:s a");

            if (!empty($_FILES)) {

                $uploadDir = "../public/dist/img/avatars/";

                $fileName = basename($_FILES['file']['name']);

                $uploadFilePath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFilePath)) {

                    $query_upload_image = $this->connection->prepare(

                        "UPDATE users SET profile_img = :profile_picture, updated_at = :updated_at WHERE user_id = :user_id"

                    );

                    $query_upload_image->bindParam(':user_id', $_REQUEST['user_profile_img_id']);
                    $query_upload_image->bindParam(':profile_picture', $fileName);
                    $query_upload_image->bindParam(':updated_at', $date_time);
                    $query_upload_image->execute();
                }
            }

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Saved',
                'text' => 'Profile Image has been updated to the database',
            );

            echo json_encode($response);
        }
    }
}

$user_management = new UserManagementController();

$user_management->edit_user();
$user_management->save_user();
$user_management->set_status();
$user_management->update_profile();
