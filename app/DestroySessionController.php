<?php

class DestroySessionController extends Database  {

    public function destroy_disabled_account() {

        $students = $this->connection->prepare("SELECT users.status from users WHERE users.user_id = '".$_SESSION['user_id']."' && status = 1");

        $students->execute();

        $destroy_user = $students->fetch();

        if ($destroy_user['status'] == 0 || $destroy_user['status'] == 2) {

            session_start();

            session_destroy();

            header('location:login');

            exit();

        }

    }
}

$destroy_session = new DestroySessionController()

?>
