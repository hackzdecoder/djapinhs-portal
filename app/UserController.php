<?php

class UserController extends Database {

    public function get_all_users() {

        $users = $this->connection->prepare(

            "SELECT

                users.user_id AS user_id,
                users.role AS role, 
                users.email AS email,
                users.password AS password,
                users.status AS status,
                teachers.position AS teacher_position,

                CONCAT(administrators.last_name, ', ', administrators.first_name, ' ', administrators.middle_name) AS administrator_name,

                CONCAT(teachers.last_name, ', ', teachers.first_name, ' ', teachers.middle_name) AS teacher_name,

                CONCAT(personal_details.last_name, ', ', personal_details.first_name, ' ', personal_details.middle_name) AS student_name

            FROM users LEFT JOIN administrators 
            
            ON users.user_id = administrators.user_id

            LEFT JOIN teachers 
            
            ON users.user_id = teachers.user_id

            LEFT JOIN personal_details 
            
            ON users.user_id = personal_details.user_id
            
            GROUP BY users.user_id"

        );

        $users->execute();

        $users_lists = $users->fetchAll(PDO::FETCH_ASSOC);

        foreach ($users_lists as $rows) {

            $role_name = '';
            
            if ($rows['role'] == 0) {
                $role_name = 'Administrator';
            } else if ($rows['role'] == 1) {
                $role_name = 'Teacher';
            } else if ($rows['role'] == 2) {
                $role_name = 'Student';
            }


            ?>

                <tr>
                    <td><small class="align-middle"><b><?php echo  $role_name ?></b></small></td>
                    <td><small class="align-middle"><?php echo $rows['administrator_name'] . $rows['teacher_name'] . $rows['student_name']?></small></td>
                    <td><small class="align-middle"><?php echo $rows['email'] ?></small></td>
                    <td><small class="align-middle">
                        <?php

                            if ($rows['role'] == 0) {
                                echo $role_name = 'Administrator';
                            } else if ($rows['role'] == 1) {
                                echo $rows['teacher_position'];
                            } else if ($rows['role'] == 2) {
                                echo $role_name = 'Student';
                            }
                        
                        ?>
                    </td>
                    <td><small class="align-middle"></small><input type="checkbox" name="my-checkbox" class="status_switch" id="<?php echo $rows['user_id']; ?>" <?php echo $rows['status'] == 1 ? 'checked' : null ?> <?php echo $rows['user_id'] == $_SESSION['user_id'] || $rows['role'] == 2 ? 'disabled' : null ?>></td>
                    <td>
                        <?php 
                            if ($rows['role'] == 1 || $rows['role'] == 2) {

                                if ($rows['role'] == 2) {
                                    ?>
                                        <button type="button" class="btn btn-success btn-sm role-assign" disabled>
                                            <i class="fas fa-edit mr-1"></i> Role Assign
                                        </button>
                                    <?php
                                } else {

                                    ?>
                                        <a href="#" class="btn btn-success btn-sm role-assign" id="<?php echo $rows['user_id']; ?>">
                                            <i class="fas fa-edit mr-1"></i> Role Assign
                                        </a>
                                    <?php

                                }
                                
                            } else {

                                ?>
                                    <a href="#" class="btn btn-success btn-sm role-assign" id="<?php echo $rows['user_id']; ?>">
                                        <i class="fas fa-edit mr-1"></i> Role Assign
                                    </a>
                                <?php
                            }
                        ?>
                    </td>
                </tr>

            <?php

        }
        
    }

    public function profile_details(){

        $query_profile = $this->connection->prepare(

            "SELECT

                users.user_id AS user_id,
                users.role AS role, 
                users.email AS email,
                users.password AS password,
                users.status AS status,
                teachers.position AS position,
                
                COALESCE(administrators.last_name, teachers.last_name, personal_details.last_name) AS last_name,
                COALESCE(administrators.first_name, teachers.first_name, personal_details.first_name) AS first_name,
                COALESCE(administrators.middle_name, teachers.middle_name, personal_details.middle_name) AS middle_name,
                COALESCE(administrators.extension_name, teachers.extension_name, personal_details.extension_name) AS extension_name
            
            FROM users

            LEFT JOIN administrators ON users.user_id = administrators.user_id
            LEFT JOIN teachers ON users.user_id = teachers.user_id
            LEFT JOIN personal_details ON users.user_id = personal_details.user_id

            WHERE users.user_id = '".$_SESSION['user_id']."'"
            
        );

        $query_profile->execute();

        $profile_details = $query_profile->fetch(PDO::FETCH_ASSOC);

        ?>
            <form method="POST" id="updateProfileForm">
                <div class="row">
                    <div class="col-12 col-sm-12" hidden>
                        <div class="form-group">
                            <input type="text" class="form-control" value="1" id="update_profile_form" name="update_profile_form" />
                            <input type="text" class="form-control" value="<?php echo $profile_details['user_id'] ?>" id="user_id" name="user_id" />
                            <input type="text" class="form-control" value="<?php echo $profile_details['role'] ?>" id="user_id" name="user_role" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12">
                        <div class="form-group">
                            <label>First Name</label>
                            <label class="text-sm text-danger error" for="account_fname"></label>
                            <input type="text" class="form-control" value="<?php echo $profile_details['last_name'] ?>" id="account_fname" name="account_fname" placeholder="First Name" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12">
                        <div class="form-group">
                            <label>Middle Name</label>
                            <label class="text-sm text-danger error" for="account_mname"></label>
                            <input type="text" class="form-control" value="<?php echo $profile_details['first_name'] ?>" id="account_mname" name="account_mname" placeholder="Middle Name" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12">
                        <div class="form-group">
                            <label>Last Name</label>
                            <label class="text-sm text-danger error" for="account_lname"></label>
                            <input type="text" class="form-control" value="<?php echo $profile_details['middle_name'] ?>" id="account_lname" name="account_lname" placeholder="Last Name" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12">
                        <div class="form-group">
                            <label>Extension Name</label>
                            <label class="text-sm text-danger error" for="account_exname"></label>
                            <input type="text" class="form-control" value="<?php echo $profile_details['extension_name'] ?>" id="account_exname" name="account_exname" placeholder="Extension Name" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12">
                        <div class="form-group">
                            <label>Email Address</label>
                            <label class="text-sm text-danger error" for="account_email"></label>
                            <input type="text" class="form-control" value="<?php echo $profile_details['email'] ?>" id="account_email" name="account_email" placeholder="Email Address" />
                        </div>
                    </div>
                    <?php

                        if ($_SESSION['role'] == 1) {

                            ?>
                                <div class="col-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Position</label>
                                        <label class="text-sm text-danger error" for="account_position"></label>
                                        <input type="text" class="form-control" value="<?php echo $profile_details['position'] ?>" id="account_position" name="account_position" placeholder="Position" />
                                    </div>
                                </div>
                            <?php

                        }
                    
                    ?>
                    <div class="col-12 col-sm-12">
                        <div class="float-right">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save mr-2"></i> Save Profile</button>
                        </div>
                    </div>
                </div>
            </form>
        <?php

    }
    
    public function change_password_form() {

        ?>
            <form method="POST" id="changPasswordForm">
                <div class="modal fade" id="change-password-modal" data-keyboard="false" data-backdrop="static">
                    <div class="modal-dialog modal-md">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title"></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-12 col-sm-12" hidden>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="1" id="change_pass_form" name="change_pass_form" placeholder="New Password" />
                                            <input type="text" class="form-control" value="<?php echo $_SESSION['user_id']?>" id="user_id_password" name="user_id_password" placeholder="New Password" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label>New Password</label>
                                            <label class="text-sm text-danger error" for="account_new_password"></label>
                                            <input type="password" class="form-control" value="" id="account_new_password" name="account_new_password" placeholder="New Password" />
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Confirm Password</label>
                                            <label class="text-sm text-danger error" for="account_confirm_password"></label>
                                            <input type="password" class="form-control" value="" id="account_confirm_password" name="account_confirm_password" placeholder="Confirm Password" />
                                        </div>
                                    </div>
                                </div>
                            </div>                            
                            <div class="modal-footer float-right">
                                <button type="submit" class="btn btn-success" name="save_pass" id="save_pass"><i class="fas fa-save mr-2"></i> Save Password</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                    </div>
                </div>
            </form>
        <?php

    }

    public function profile_picture() {

        $query_profile_picture = $this->connection->prepare(

            "SELECT profile_img FROM users WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $query_profile_picture->execute();

        $profile_picture = $query_profile_picture->fetch(PDO::FETCH_ASSOC);

        if ($profile_picture['profile_img'] == null) {

            ?><img alt="image" src="public/dist/img/avatars/default_user.png" width="30%"/><?php

        } else {

            ?><img alt="image" src="public/dist/img/avatars/<?php echo $profile_picture['profile_img']; ?>" width="30%"/><?php

        }

    }
}

$users = new UserController();
