<?php

require('../databases/config/db.config.php');

class SubmitAlumniRequestController extends Database  {

    protected function generate_id($length = 13) {

        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }
    
    public function submit_requests_alumni() {

        if (isset($_REQUEST['alumni_request_form'])) {

            $date_time_log = date("Y-m-d h:i:s a");
            $generate_request_id = $this->generate_id();

            $aluni_request = $this->connection->prepare(
            
                "INSERT INTO alumni_requests (request_id, last_name, first_name, middle_name, email_address, year_graduated, appointment_date, requests, specify_others, created_at, updated_at) 
                
                VALUES (:request_id, :last_name, :first_name, :middle_name, :email_address, :year_graduated, :appointment_date, :requests, :specify_others, :created_at, :updated_at)"

            );

            $aluni_request->bindParam(':request_id', $generate_request_id);
            $aluni_request->bindParam(':last_name', $_REQUEST['last_name']);
            $aluni_request->bindParam(':first_name', $_REQUEST['first_name']);
            $aluni_request->bindParam(':middle_name', $_REQUEST['middle_name']);
            $aluni_request->bindParam(':email_address', $_REQUEST['email_address']);
            $aluni_request->bindParam(':year_graduated', $_REQUEST['year_graduated']);
            $aluni_request->bindParam(':appointment_date', $_REQUEST['appointment_date']);
            $aluni_request->bindParam(':requests', $_REQUEST['requests_forms']);
            $aluni_request->bindParam(':specify_others', $_REQUEST['if_others_specify']);
            $aluni_request->bindParam(':created_at', $date_time_log);
            $aluni_request->bindParam(':updated_at', $date_time_log);
            $aluni_request->execute();

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Submitted',
                'text' => 'Your requests has been submitted',
            );

            echo json_encode($response);

        }

    }

    public function view_requests_details() {

        if (isset($_REQUEST['view_requests_form'])) {

            $alumni_requests = $this->connection->prepare(
        
                "SELECT 
    
                    alumni_requests.id,
                    alumni_requests.email_address AS email_address,
                    alumni_requests.year_graduated AS year_graduated,
                    alumni_requests.requests AS requests,
                    alumni_requests.appointment_date AS appointment_date,
                    alumni_requests.specify_others AS specify_others,
                
                    CONCAT(
                        alumni_requests.last_name, ', ',
                        alumni_requests.first_name, ' ',
                        alumni_requests.middle_name, ' '
                    ) AS full_name
                
                FROM alumni_requests
                
                WHERE alumni_requests.request_id = :selected_list"
    
            );

            $alumni_requests->bindParam(':selected_list', $_REQUEST['view_requests_form'], PDO::PARAM_STR);
    
            $alumni_requests->execute();
    
            $alumni_request_lists = $alumni_requests->fetch(PDO::FETCH_ASSOC);

            if ($alumni_request_lists) {

                echo json_encode($alumni_request_lists);

            }

        }

    }

}

$alumni_request = new SubmitAlumniRequestController();
$alumni_request->submit_requests_alumni();
$alumni_request->view_requests_details();

?>
