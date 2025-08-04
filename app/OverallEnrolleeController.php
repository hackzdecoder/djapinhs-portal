<?php

class OverallEnrolleeController extends Database
{

    public function overall_enrollees()
    {

        $enrollees = $this->connection->prepare(

            "SELECT enrollees.enrollee_id AS enrollee_id,
                    enrollees.user_id AS user_id,
                    enrollees.lrn_no AS lrn_no,
                    enrollees.created_at AS created_at,
                    users.status AS status,

                    CONCAT(
                        personal_details.last_name, ', ',
                        personal_details.first_name, ' ',
                        personal_details.middle_name, ' ',
                        personal_details.extension_name, ' '
                    ) AS fullname,

                    CONCAT(
                        current_addresses.curr_house_no, ', ',
                        current_addresses.curr_sitio_street, ' ',
                        current_addresses.curr_barangay, ' ',
                        current_addresses.curr_municipality, ', ',
                        current_addresses.curr_province, ' ',
                        current_addresses.curr_zip_code, ' '
                    ) AS address

             FROM enrollees

             LEFT JOIN personal_details

             ON enrollees.enrollee_id = personal_details.enrollee_id

             LEFT JOIN current_addresses

             ON enrollees.enrollee_id = current_addresses.enrollee_id
             
             LEFT JOIN users

             ON enrollees.user_id = users.user_id"

        );

        $enrollees->execute();

        $overall_enrollee_lists = $enrollees->fetchAll(PDO::FETCH_ASSOC);

        foreach ($overall_enrollee_lists as $rows) {

?>
            <tr>
                <td class="text-sm align-middle text-bold"><?php echo $rows["lrn_no"]; ?></td>
                <td class="text-sm align-middle"><?php echo $rows["fullname"]; ?></td>
                <td class="text-sm align-middle"><?php echo $rows["address"]; ?></td>
                <td class="text-sm align-middle"><?php echo date("F d, Y", strtotime($rows['created_at'])) . ' ' . '(' . date("h:i:s a", strtotime($rows['created_at'])) . ')'; ?></td>
                <td>
                    <?php
                        if ($rows["status"] == 0) {
                            ?><small class="badge badge-info"><i class="fas fa-clock"></i> Pending</small><?php
                        } else if ($rows["status"] == 1) {
                            ?><small class="badge badge-success"><i class="fas fa-check"></i> Enrolled</small><?php
                        } else if ($rows["status"] == 2) {
                            ?><small class="badge badge-warning"><i class="fas fa-check"></i> Deactivated</small><?php
                        }
                    ?>
                </td>
                <td>
                    <a href="enrollee-profile?enrollee_id=<?php echo $rows['enrollee_id'] ?>&enrollee_user_id=<?php echo $rows['user_id'] ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-cogs"></i> <?php $_SESSION['role'] == 0 ? print 'Manage' : print 'View' ?>
                    </a>
                </td>
            </tr>
<?php

        }
    }

    public function count_pending_enrollees()
    {

        $pending_enrollees = $this->connection->prepare(

            "SELECT 
            
                COUNT(*) AS count

            FROM enrollees

            LEFT JOIN personal_details

            ON enrollees.enrollee_id = personal_details.enrollee_id

            LEFT JOIN current_addresses

            ON enrollees.enrollee_id = current_addresses.enrollee_id
            
            LEFT JOIN users

            ON enrollees.user_id = users.user_id
            
            WHERE users.status = 0"

        );

        $pending_enrollees->execute();

        $total_pending_enrollees = $pending_enrollees->fetch();

        return $total_pending_enrollees['count'];
    }
}

$overall_enrollees_lists = new OverallEnrolleeController()

?>