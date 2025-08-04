<?php

session_start();

require('app/AuthenticationController.php');

if (isset($_SESSION['user_id'])) {

    header("location:index");
}

include('header.php');
?>
<div class="login-box">
    <!-- /.login-logo -->
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <a href="../../index2.html" class="h1">
                <img src="public/dist/img/DJAPINHS_logo.png" alt="DJAPINHS Logo" class="brand-image img-circle elevation-3" style="opacity: .8" width="80" height="80">
            </a>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Sign in to start your session</p>
            <form method="POST" action="#">
                <div class="input-group mb-3">
                    <input type="email" class="form-control" name="email_address" placeholder="Email" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password" name="" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <?php $login->authenticate(); ?>
                <div class="row">
                    <div class="col-8">
                        <div class="flex-grow"></div>
                    </div>
                    <!-- /.col -->
                    <div class="col-4 col-md-12">
                        <button type="submit" class="btn btn-primary btn-block" name="login">Sign In</button>
                    </div>
                    <!-- /.col -->
                </div>
                <p class="text-muted text-center text-bold mt-4"><hr/></p>
                <div class="row mt-3">
                    <div class="col-12 col-md-6">
                        <a href="enrollee-registration">Student Registration</a>
                    </div>
                    <div class="col-12 col-md-6 text-right">
                        <a href="alumni-appointment">Alumni Request</a>
                    </div>
                </div>
            </form>
            <!-- <div class="social-auth-links text-center mt-4">
                <p class="text-muted text-bold">- OR -</p>
                <p class="mb-2 mt-4">
                    <a href="enrollee-registration">Student Registration</a>
                </p>
                <p class="mb-0">
                    <a href="alumni-appointment" class="text-center">Alumni Request</a>
                </p>
            </div> -->

            <!-- <div class="social-auth-links text-center mb-3">
                <p>- OR -</p>
                <a href="enrollee-registration" class="btn btn-block btn-danger">
                    <i class="fas fa-edit mr-2"></i> Registration
                </a>
                <a href="alumni-appointment" class="btn btn-block btn-primary">
                    <i class="fas fa-upload mr-2"></i> Alumni Request
                </a>
            </div> -->
            <!-- /.social-auth-links -->
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
<?php include('footer.php'); ?>