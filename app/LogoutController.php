<?php

require('../databases/config/db.config.php');

class LogoutController extends Database {

    public function logout() {

        session_start();

        session_destroy();

        header('location:../login');

        exit();
    }
}

$logout = new LogoutController();
$logout->logout();

?>