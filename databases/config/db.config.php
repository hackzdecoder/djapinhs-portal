<?php

date_default_timezone_set('Asia/Manila');

class Database {

    public $connection;

    public function __construct() {

        $servername = "localhost";

        /* -------------------------*/

        # Default Localhost

        $username = "root";
        $password = null;
        $database = "djapinhs_school_portal";

        /* -------------------------*/

        try {

            $this->connection = new PDO("mysql:host=$servername; dbname=$database", $username, $password);

            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return true;

        } catch(PDOException $e) {

            echo "Connection failed: " . $e->getMessage();

        }
        

    }

}

$database = new Database();

?>