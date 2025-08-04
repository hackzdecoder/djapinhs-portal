<?php

class AlumniRequestsController extends Database  {
    
    public function alumni_requests_lists() {

        $alumni_requests = $this->connection->prepare(
        
            "SELECT 

                alumni_requests.request_id,
                alumni_requests.email_address AS email_address,
                alumni_requests.year_graduated AS year_graduated,
                alumni_requests.requests AS requests,
                alumni_requests.appointment_date AS appointment_date,
            
                CONCAT(
                    alumni_requests.last_name, ', ',
                    alumni_requests.first_name, ' ',
                    alumni_requests.middle_name, ' '
                ) AS full_name
            
            FROM alumni_requests
            
            ORDER BY alumni_requests.appointment_date DESC"

        );

        $alumni_requests->execute();

        $alumni_request_lists = $alumni_requests->fetchAll(PDO::FETCH_ASSOC);

        foreach ($alumni_request_lists as $rows) {

            ?>
                <tr>
                    <td class="text-sm align-middle"><?php echo $rows['full_name']?></td>
                    <td class="text-sm align-middle"><?php echo $rows['email_address']?></td>
                    <td class="text-sm align-middle"><?php echo date('F d, Y', strtotime($rows['appointment_date']))?></td>
                    <td class="text-sm align-middle"><a href="#" class="btn btn-info btn-sm view-alumni" id="<?php echo $rows['request_id']?>"><i class="fas fa-eye mr-2"></i> View Details</a></td>
                </tr>
            <?php

        }

    }
}

$alumni_requests = new AlumniRequestsController();


?>
