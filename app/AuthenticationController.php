<?php

require('databases/config/db.config.php');

class AuthenticationController extends Database {

    protected function login_id($length = 6) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function authenticate(){

        if (isset($_REQUEST['login'])) {

            $auth = $this->connection->prepare(
        
                "SELECT

                    users.user_id AS user_id,
                    users.role AS role, 
                    users.profile_img AS profile_img, 
                    users.email AS email,
                    users.password AS password,
                    users.status AS status,
                    enrollees.enrollee_id AS enrollee_id,

                    CONCAT(administrators.last_name, ', ', administrators.first_name, ' ', administrators.middle_name) AS name,

                    CONCAT(teachers.last_name, ', ', teachers.first_name, ' ', teachers.middle_name) AS name,

                    CONCAT(personal_details.last_name, ', ', personal_details.first_name, ' ', personal_details.middle_name) AS name

                FROM users LEFT JOIN administrators 
                
                ON users.user_id = administrators.user_id

                LEFT JOIN teachers 
                
                ON users.user_id = teachers.user_id

                LEFT JOIN personal_details 
                
                ON users.user_id = personal_details.user_id

                LEFT JOIN enrollees 
                
                ON users.user_id = enrollees.user_id
                
                WHERE users.email = :email_address && users.password = :password"
                
            );
            
            $password = md5($_REQUEST['password']);
            
            $auth->bindParam(':email_address', $_REQUEST['email_address']);
            $auth->bindParam(':password', $password);
            $auth->execute();

            $get_auth = $auth->rowCount();

            // Validates users

            if ($get_auth > 0) {

                $validates = $auth->fetch(PDO::FETCH_ASSOC);
                $login_id = md5($this->login_id());
                $date_time_log = date("Y-m-d h:i:s a");

                if ($validates['status'] == 0 || $validates['status'] == 2) {

                    ?>
                        <div class="alert alert-warning alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h5><i class="icon fas fa-ban"></i> Can't access your account at this time</h5>
                            Your account is temporarily unavailable please contact your administrator
                        </div>
                    <?php

                } else {

                    $_SESSION['user_id'] = $validates['user_id'];
                    $_SESSION['role'] = $validates['role'];
                    $_SESSION['enrollee_id'] = $validates['enrollee_id'];
                    $_SESSION['email'] = $validates['email'];
                    $_SESSION['status'] = $validates['status'];
                    $_SESSION['name'] = $validates['name'];

                    $update_time_log = $this->connection->prepare(
                
                        "UPDATE users SET 
    
                        updated_at = :updated_at
    
                        WHERE email = :email_address"
                        
                    );
    
                    $update_time_log->bindParam(':updated_at', $date_time_log);
                    $update_time_log->bindParam(':email_address', $_REQUEST['email_address']);
                    $update_time_log->execute();

                    if ($validates['role'] == 2) {

                        ?><script>window.location.href="enrollee-profile?enrollee_id=<?php echo $validates['enrollee_id']?>&enrollee_user_id=<?php echo $validates['user_id']?>";</script><?php
                        
                    } else {
                        ?><script>window.location.href="index?login-id=<?php echo $login_id ?>";</script><?php
                    }

                }

            } else {

                ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h5><i class="icon fas fa-ban"></i> INVALID CREDENTIAL</h5>
                        Username / Email doesn't exists
                    </div>
                <?php
                
            }

        }

    }
    
}

$login = new AuthenticationController();

?>