<?php

// Create / Update / Dito yung Fetching / Read

class AdvisoryPostsController extends Database
{

    public function get_all_announcements()
    {
        $get_announcement = $this->connection->prepare(
            "SELECT users_profile.profile_img, 
                    users.first_name, 
                    users.last_name,
                    announcements.announcement_id,
                    announcements.image_description,
                    announcements.created_at, 
                    announcements.announcement_description 
                    
            FROM announcements 
                
            LEFT JOIN users as users_profile ON users_profile.user_id = announcements.user_id 
            LEFT JOIN administrators as users ON users.user_id = announcements.user_id"
        );

        // $get_announcement->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
        $get_announcement->execute();

        $result = $get_announcement->fetchAll(PDO::FETCH_ASSOC);

        foreach ($result as $rows) {

            ?>
                <div class="post clearfix">
                    <div class="user-block">
                        <img class="img-circle img-bordered-sm" src="public/dist/img/avatars/<?php echo $rows['profile_img'] ?>" alt="User Image">
                        <span class="username">
                            <a href="#"><?php echo $rows['first_name'] . ' ' . $rows['last_name'] ?></a>
                        </span>
                        <span class="description">Announcement Posted - <?php echo $rows['created_at'] ?></span>
                    </div>
                    <!-- /.user-block -->
                    <img src="public/dist/img/uploads/<?php echo $rows['image_description'] ?>" width="50%" />
                    <p>
                        <?php echo $rows['announcement_description'] ?>
                    </p>
                    <?php
                    if ($_SESSION['role'] == 0) {
                    ?>
                        <p><a href="#" class="link-black text-sm text-danger float-right delete-announcement" id="<?php echo $rows['announcement_id']; ?>"><i class="fas fa-trash mr-2"></i> Delete</a></p>
                    <?php
                    }
                    ?>
                </div>

            <?php

        }
    }
}

$announcements = new AdvisoryPostsController();
