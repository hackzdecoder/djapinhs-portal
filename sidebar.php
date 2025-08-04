<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

<?php

    $home_link = '';

    if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1) {

        $home_link = 'index';

    } else if ($_SESSION['role'] == 2) {

        $home_link = "enrollee-profile?enrollee_id=".$_SESSION['enrollee_id']."&enrollee_user_id=".$_SESSION['user_id']."";

    }

?>

    <!-- Brand Logo -->
    <a href="<?php echo $home_link?>" class="brand-link">
        <img src="public/dist/img/DJAPINHS_logo.png" alt="DJAPINHS Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light d-flex justify-content-center">DJAPINHS PORTAL</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar Menu -->
        <nav class="mt-2">

            <?php

                $current_url = basename($_SERVER['PHP_SELF']);

                $active = "active";

                if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1 || $_SESSION['role'] == 2) {

                    ?>
                        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                            <?php
                                if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1 || $_SESSION['role'] == 2) {

                                    ?>
                                        <?php

                                            if ($_SESSION['role'] == 2) {

                                                ?>
                                                    <li class="nav-item">
                                                        <a href="<?php echo $home_link?>" class="nav-link <?php echo $current_url == "enrollee-profile.php" ? $active : ''; ?>">
                                                            <i class="nav-icon fas fa-tachometer-alt"></i>
                                                            <p>DASHBOARD </p>
                                                        </a>
                                                    </li>
                                                <?php
                                                
                                            } else {

                                                ?>
                                                    <li class="nav-item">
                                                        <a href="index" class="nav-link <?php echo $current_url == "index.php" ? $active : ''; ?>">
                                                            <i class="nav-icon fas fa-tachometer-alt"></i>
                                                            <p>DASHBOARD </p>
                                                        </a>
                                                    </li>
                                                <?php

                                            }
                                        
                                        ?>
                                        
                                        <?php
                                            if ($_SESSION['role'] == 0) {
                                                ?>
                                                    <li class="nav-item">
                                                        <a href="enrollees" class="nav-link <?php echo $current_url == "enrollees.php" || $current_url == "view-section.php" || $current_url == "new-enrollee-form.php" || $current_url == "enrollee-profile.php" || $current_url == "edit-enrollee.php" || $current_url == "deploy-students.php" ? $active : ''; ?>">
                                                            <i class="nav-icon fas fa-users"></i>
                                                            <p>ENROLLEES <?php echo $overall_enrollees_lists->count_pending_enrollees() > 0 ? '<span class="right badge badge-danger">'.$overall_enrollees_lists->count_pending_enrollees().'</span>' : ''; ?></p>
                                                        </a>
                                                    </li>
                                                <?php
                                            } else if ($_SESSION['role'] == 1) {
                                                ?>
                                                    <li class="nav-item">
                                                        <a href="class-handle" class="nav-link <?php echo $current_url == "class-handle.php" || $current_url == "enrollee-profile.php" || $current_url == "view-section.php" || $current_url == "edit-grades.php" ? $active : ''; ?>">
                                                            <i class="nav-icon fas fa-users"></i>
                                                            <p>CLASS HANDLE </p>
                                                        </a>
                                                    </li>
                                                <?php
                                            }
                                        ?>

                                    <?php
                                }
                            ?>
                                <li class="nav-item">
                                    <a href="schedule" class="nav-link <?php echo $current_url == "schedule.php" || $current_url == "view-section-schedule.php" ? $active : ''; ?>">
                                        <i class="nav-icon fas fa-calendar"></i>
                                        <p>SCHEDULES </p>
                                    </a>
                                </li>
                            <?php
                            if ($_SESSION['role'] == 2) {
                                ?>
                                    <li class="nav-item">
                                        <a href="subjects" class="nav-link <?php echo $current_url == "subjects.php" || $current_url == "view-section.php" ? $active : ''; ?>">
                                            <i class="nav-icon fas fa-book"></i>
                                            <p>SUBJECTS </p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="grades" class="nav-link <?php echo $current_url == "grades.php" || $current_url == "view-grades.php" ? $active : ''; ?>">
                                            <i class="nav-icon fas fa-chart-bar "></i>
                                            <p>GRADES </p>
                                        </a>
                                    </li>
                                <?php
                            }
                            ?>
                                <li class="nav-item">
                                    <a href="advisories" class="nav-link <?php echo $current_url == "advisories.php" ? $active : ''; ?>">
                                        <i class="nav-icon fas fa-bullhorn"></i>
                                        <p>ADVISORIES </p>
                                    </a>
                                </li>
                            <?php
                                if ($_SESSION['role'] == 0) {
                                    ?>
                                        <li class="nav-item">
                                            <a href="alumni-requirements" class="nav-link <?php echo $current_url == "alumni-requirements.php" ? $active : ''; ?>">
                                                <i class="nav-icon fas fa-graduation-cap"></i>
                                                <p>ALUMNI REQUESTS</p>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="management" class="nav-link <?php echo $current_url == "management.php" || $current_url == "manage-schedule.php" || $current_url == "manage-section.php" || $current_url == "manage-users.php" || $current_url == "manage-subjects.php" || $current_url == "account-settings.php" || $current_url == "view-grades.php" ? $active : ''; ?>">
                                                <i class="nav-icon fas fa-cogs"></i>
                                                <p>MANAGEMENT</p>
                                            </a>
                                        </li>
                                    <?php
                                }
                            ?>

                        </ul>

                    <?php

                }

            ?>
            
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>