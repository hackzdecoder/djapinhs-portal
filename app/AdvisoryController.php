<?php

require('../databases/config/db.config.php');

// Create / Update / Delete pag mag ssave ka always ganito setup -- 

class AdvisoryController extends Database
{

    protected function generate_id($length = 13)
    {

        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;
    }

    public function edit_announcement()
    {

        if (isset($_REQUEST['edit_announcement'])) {

            try {

                $edit_announcement_details = $this->connection->prepare(

                    "SELECT * FROM announcements

                    WHERE announcement_id = :announcement_id"

                );

                $edit_announcement_details->bindParam(':announcement_id', $_REQUEST['edit_announcement']);
                $edit_announcement_details->execute();

                $announcement_details = $edit_announcement_details->fetch(PDO::FETCH_ASSOC);

                if ($announcement_details) {

                    echo json_encode($announcement_details);
                } else {

                    echo "No results found.";
                }
            } catch (PDOException $e) {

                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function create_announcement()
    {
        if (isset($_REQUEST['add_announcement'])) {

            $announcement_id = $this->generate_id();

            $date_time_log = date("Y-m-d h:i:s a");

            if (!empty($_FILES)) {

                $uploadDir = "../public/dist/img/uploads/";

                $fileName = basename($_FILES['file']['name']);

                $uploadFilePath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFilePath)) {

                    $create_new_announcement = $this->connection->prepare(

                        "INSERT INTO announcements (announcement_id, user_id, image_description, announcement_description, created_at, updated_at) 
                        
                        VALUES (:announcement_id, :user_id, :image_description, :announcement_description, :created_at, :updated_at)"

                    );

                    $create_new_announcement->bindParam(':announcement_id', $announcement_id);
                    $create_new_announcement->bindParam(':user_id', $_REQUEST['user_id']);
                    $create_new_announcement->bindParam(':image_description', $fileName);
                    $create_new_announcement->bindParam(':announcement_description',  $_REQUEST['description']);
                    $create_new_announcement->bindParam(':created_at', $date_time_log);
                    $create_new_announcement->bindParam(':updated_at', $date_time_log);
                    $create_new_announcement->execute();
                }
            }


            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Created',
                'text' => 'New Announcement has been inserted to the database',
            );

            echo json_encode($response);
        }
    }

    public function save_announcement()
    {
        if (isset($_REQUEST['save-announcement-form'])) {


            $announcement_id = $_POST['announcement_id'];
            $announcement_description = $_POST['announcement_description'];

            $update_announcement = $this->connection->prepare(

                "UPDATE announcements SET 
                    announcement_description = :announcement_description
                WHERE announcement_id = :announcement_id"

            );

            $update_announcement->bindParam(':announcement_id', $announcement_id);
            $update_announcement->bindParam(':announcement_description', $announcement_description);
            $update_announcement->execute();

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Saved',
                'text' => 'User Info has been updated to the database',
            );

            echo json_encode($response);
        }
    }

    public function delete_announcement()
    {

        if (isset($_REQUEST['delete_announcement'])) {

            $update_announcement = $this->connection->prepare(

                "DELETE FROM announcements
                WHERE announcement_id = :announcement_id"

            );

            $update_announcement->bindParam(':announcement_id', $_REQUEST['delete_announcement']);
            $update_announcement->execute();

            $response = array(
                'icon' => 'success',
                'title' => 'Successfully Deleted',
                'text' => 'Posts feed has been deleted in the database',
            );

            echo json_encode($response);
        }
    }
}

$announcements = new AdvisoryController();

$announcements->create_announcement();
$announcements->edit_announcement();
$announcements->save_announcement();
$announcements->delete_announcement();
